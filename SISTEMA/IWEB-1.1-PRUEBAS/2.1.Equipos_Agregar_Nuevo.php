<?php
session_start();
include 'conexion.php';

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['username'])) {
    header("Location: login.php"); // Redirige a la página de login si no está autenticado
    exit();
}

// Verificar si hay una sesión activa
if (isset($_SESSION['username'])) {
    $username = $_SESSION['username']; // Obtener el valor de $username de la sesión
} else {
    echo "No se encontró ningún nombre de usuario en la sesión.";
    exit; // Detener la ejecución si no hay sesión
}

// Usar una consulta preparada para evitar inyección SQL
$stmt = $conn->prepare("SELECT planta, rol, nivel,nombre FROM usuarios_sistema WHERE correo = ?");
$stmt->bind_param("s", $username); // "s" indica que es un string
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Obtener la fila completa de resultados
    $row = $result->fetch_assoc();
    $planta_origen = $row['planta'];
    $rol_usuario = $row['rol'];
    $nivel_usuario = $row['nivel'];
    $nombre_usuario = $row['nombre'];
} else {
    echo "No se encontraron datos para el usuario especificado.";
    exit; // Detener la ejecución si no hay resultados
}

$stmt->close();


$usuarios = $conn->query("SELECT nomina, nombre FROM usuarios_iweb WHERE planta = '$planta_origen' and status1 != 'BAJA' ");
if (!$usuarios) {
    die("Error en la consulta: " . $conn->error);
}

$tiposequipos = $conn->query("SELECT nombre FROM tiposequipos");
$versionoffice = $conn->query("SELECT nombre FROM versionoffice");
$sistemasop = $conn->query("SELECT nombre FROM sistemasop");
$procesadores = $conn->query("SELECT nombre FROM procesadores");
$rams = $conn->query("SELECT nombre FROM rams");
$dominios = $conn->query("SELECT nombre FROM dominios");
$capacidad_memoria = $conn->query("SELECT nombre FROM memoria_interna");
$plantas_seleccionar = $conn->query("SELECT nombre FROM plantas");
$motivos_baja = $conn->query("SELECT nombre FROM motivo_baja");



?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>I-WEB</title>
    <!-- Agregar favicon -->
    <link rel="icon" type="image/gif" href="FONDOS_GRUPAK/configuraciones.png">
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet">
    <link href="css/styles.css" rel="stylesheet">
    <link href="css/colores.css" rel="stylesheet" />s
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

    <!-- Estilos adicionales -->
    <style>
        .table-container {
            overflow-x: auto;
            margin: 0 auto;
        }

        table {
            table-layout: auto;
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
            white-space: nowrap;
            /* Evita que el texto se junte demasiado */
        }

        th {
            background-color: #f2f2f2;
        }

        .btn-container {
            margin-top: 15px;
            display: flex;
            justify-content: space-between;
        }
    </style>


</head>

<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <!-- Navbar Brand-->
        <a class="navbar-brand ps-3" href="1.PaginaInicio.php"><img src="img/Logo Grupak blanco.png"
                alt="Logo de la empresa" width="190" height="75"></a>
        <!-- Sidebar Toggle-->
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i
                class="fas fa-bars"></i></button>
        <!-- Navbar Search-->
        <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
            <div class="input-group">

            </div>
        </form>

        <!-- Navbar-->
        <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown"
                    aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="#!">Configuración</a></li>
                    <li><a class="dropdown-item" href="#!">Registro de Actividad</a></li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li><a class="dropdown-item" href="cerrar_sesion.php">Cerrar Sesión</a></li>
                </ul>
            </li>
        </ul>

    </nav>
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">

                        <div class="sb-sidenav-menu-heading">Equipos</div>
                        <?php
                        // Verifica si el usuario tiene permiso
                        $alta_equipo = ($rol_usuario == 'USUARIO TIC' && $nivel_usuario <> 'NIVEL 1');
                        ?>
                        <a class="nav-link" href="<?php echo $alta_equipo ? '2.1.Equipos_Agregar_Nuevo.php' : '#'; ?>"
                            onclick="<?php if (!$alta_equipo) {
                                echo "alert('No puedes acceder a este apartado del sistema, necesitas más nivel para acceder.'); return false;";
                            } ?>">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-database"></i></div> Dar de alta equipo
                        </a>
                        <a class="nav-link" href="2.1.Equipos.php">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-laptop"></i></i></div> Visualizar
                            equipos
                        </a>

                        <div class="sb-sidenav-menu-heading">Transferencias</div>
                        <a class="nav-link" href="3.1.Transferencias.php">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-arrow-right-arrow-left"></i></div>
                            Visualizar transferencias
                        </a>

                        <?php
                        // Verifica si el usuario tiene permiso
                        $acceso_Transferencia = ($rol_usuario == 'USUARIO TIC' && ($nivel_usuario == 'NIVEL 4' || $nivel_usuario == 'NIVEL 3'));
                        ?>

                        <a class="nav-link" href="<?php echo $acceso_Transferencia ? '3.1.Transferencia.php' : '#'; ?>"
                            onclick="<?php if (!$acceso_Transferencia) {
                                echo "alert('No puedes acceder a este apartado del sistema, necesitas más nivel para acceder.'); return false;";
                            } ?>">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-truck-arrow-right"></i></div> Realizar
                            transferencia
                        </a>

                        <div class="sb-sidenav-menu-heading">Usuarios</div>
                        <a class="nav-link" href="1.1.UsuariosComunes.php">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-user-gear"></i></div> Usuarios del
                            Sistema
                        </a>
                        <a class="nav-link" href="1.2.UsuariosSistema.php">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-users-rectangle"></i></div> Usuarios
                            Empleados
                        </a>

                        <div class="sb-sidenav-menu-heading">Datos maestros</div>
                        <?php
                        // Verifica si el usuario tiene permiso
                        $acceso_datosM = ($rol_usuario == 'USUARIO TIC' && $nivel_usuario == 'NIVEL 4');
                        ?>

                        <a class="nav-link" href="<?php echo $acceso_datosM ? '4.1.DatosMaestros.php' : '#'; ?>"
                            onclick="<?php if (!$acceso_datosM) {
                                echo "alert('No puedes acceder a este apartado del sistema, necesitas más nivel para acceder.'); return false;";
                            } ?>">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-database"></i></div> Edición de datos
                        </a>

                        <div class="sb-sidenav-menu-heading">Bitacora</div>
                        <a class="nav-link" href="5.Bitacoras.php">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-chart-line"></i></div> Bitacoras
                        </a>
                        <a class="nav-link" href="6.Inventario.php">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-truck-ramp-box"></i></div> Exportar
                            inventario
                        </a>

                    </div>
                </div>
                <div class="sb-sidenav-footer">
                    <div class="small">Iniciaste como:</div>
                    <p><strong><?php echo htmlspecialchars($nombre_usuario); ?></strong></p>
                </div>
            </nav>
        </div>
        <div id="layoutSidenav_content">
            <main>


                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-12">
                            <div class="card shadow-lg border-0 rounded-lg mt-5">
                                <div class="card-header">
                                    <h3 class="text-center font-weight-light my-4"><strong>Agregar Equipo</strong> <i
                                            class="fa-solid fa-laptop-medical"></i></h3>
                                </div>
                                <div class="card-body">
                                    <form action="2.1.Equipos_Registrar_Nuevo.php" method="post">

                                        <!-- Categoría: Datos del Equipo -->
                                        <h5 class="text-center p-2"
                                            style="background-color: #7FA644; color: white; border-radius: 10px;">Datos
                                            del Equipo</h5>

                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="servicetag" name="servicetag"
                                                        type="text" placeholder="Ingresa el ServiceTag." required>
                                                    <label for="servicetag">ServiceTag</label>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" id="tipo" name="tipo" required>
                                                        <option value="">Selecciona una opción:</option>
                                                        <?php while ($row = $tiposequipos->fetch_assoc()) { ?>
                                                            <option value="<?php echo $row['nombre']; ?>">
                                                                <?php echo $row['nombre']; ?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>
                                                    <label for="tipo">Tipo de equipo</label>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="marca" name="marca" type="text"
                                                        placeholder="Ingresa la Marca." required>
                                                    <label for="marca">Marca</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="nombre" name="nombre" type="text"
                                                        placeholder="Ingresa el nombre del sistema." required>
                                                    <label for="nombre">Nombre del sistema</label>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="modelo" name="modelo" type="text"
                                                        placeholder="Ingresa el modelo." required>
                                                    <label for="modelo">Modelo</label>
                                                </div>
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <label for="selector" class="form-label">Selecciona una opción para el
                                                    Activo:</label>
                                                <select class="form-select" id="selector" name="selector"
                                                    onchange="updateForm()">
                                                    <option value="">-- Selecciona una opción--</option>
                                                    <option value="Arrendado">Arrendado</option>
                                                    <option value="Activo fijo">Activo fijo</option>
                                                </select>
                                            </div>

                                            <div id="dynamic-form"></div>

                                        </div>

                                        <!-- Categoría: Información de Garantía y Adquisición -->
                                        <h5 class="text-center p-2"
                                            style="background-color: #7FA644; color: white; border-radius: 10px;">
                                            Garantía y Adquisición</h5>
                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" type="date" id="ini_garantia"
                                                        name="ini_garantia" required>
                                                    <label for="ini_garantia">Inicio de garantía</label>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" type="date" id="fin_garantia"
                                                        name="fin_garantia" required>
                                                    <label for="fin_garantia">Fin de garantía</label>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" type="date" id="fecha_adquisicion"
                                                        name="fecha_adquisicion" required>
                                                    <label for="fecha_adquisicion">Fecha de adquisición</label>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Categoría: Estado del Equipo -->
                                        <h5 class="text-center p-2"
                                            style="background-color: #7FA644; color: white; border-radius: 10px;">Estado
                                            del Equipo</h5>
                                        <div class="row mb-3">

                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="ubicacion" name="ubicacion"
                                                        type="text" placeholder="Ingresa la ubicacion del equipo."
                                                        required>
                                                    <label for="ubicacion">Ubicacion</label>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" id="status_equipo" name="status_equipo"
                                                        required>
                                                        <option value="">Selecciona una opción:</option>
                                                        <option value="EN USO">EN USO</option>
                                                        <option value="RESGUARDO BACKUP">RESGUARDO BACKUP</option>
                                                        <option value="RESGUARDO RECICLON">RESGUARDO RECICLON</option>
                                                    </select>
                                                    <label for="status_equipo">Status del equipo</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mb-3">


                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" id="localidad" name="localidad"
                                                        required>
                                                        <option value="">Selecciona una opción:</option>
                                                        <?php while ($row = $plantas_seleccionar->fetch_assoc()) { ?>
                                                            <option value="<?php echo $row['nombre']; ?>">
                                                                <?php echo $row['nombre']; ?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>
                                                    <label for="localidad">Selecciona la localidad</label>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" id="planta" name="planta" required>
                                                        <option value="">Selecciona una opcion:</option>
                                                        <option value="CUERNAVACA" <?php if ($planta_origen == "CUERNAVACA")
                                                            echo "selected"; ?>>
                                                            CUERNAVACA</option>
                                                        <option value="TOLUCA" <?php if ($planta_origen == "TOLUCA")
                                                            echo "selected"; ?>>TOLUCA</option>
                                                        <option value="CORPORATIVO" <?php if ($planta_origen == "CORPORATIVO")
                                                            echo "selected"; ?>>
                                                            CORPORATIVO</option>
                                                        <option value="HIDALGO" <?php if ($planta_origen == "HIDALGO")
                                                            echo "selected"; ?>>HIDALGO</option>

                                                        <option value="ABASTECIMIENTOS" <?php if ($planta_origen == "ABASTECIMIENTOS")
                                                            echo "selected"; ?>>ABASTECIMIENTOS</option>
                                                    </select>
                                                    <label for="planta">Planta</label>
                                                </div>
                                            </div>

                                        </div>

                                        <!-- Categoría: Hardware y Software -->
                                        <h5 class="text-center p-2"
                                            style="background-color: #7FA644; color: white; border-radius: 10px;">
                                            Hardware y Software</h5>
                                        <div class="row mb-3">
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" id="so" name="so" required>
                                                        <option value="">Selecciona una opción:</option>
                                                        <?php while ($row = $sistemasop->fetch_assoc()) { ?>
                                                            <option value="<?php echo $row['nombre']; ?>">
                                                                <?php echo $row['nombre']; ?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>
                                                    <label for="so">Sistema Operativo</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" id="procesador" name="procesador"
                                                        required>
                                                        <option value="">Selecciona una opción:</option>
                                                        <?php while ($row = $procesadores->fetch_assoc()) { ?>
                                                            <option value="<?php echo $row['nombre']; ?>">
                                                                <?php echo $row['nombre']; ?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>
                                                    <label for="procesador">Procesador</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" id="ram" name="ram" required>
                                                        <option value="">Selecciona una opción:</option>
                                                        <?php while ($row = $rams->fetch_assoc()) { ?>
                                                            <option value="<?php echo $row['nombre']; ?>">
                                                                <?php echo $row['nombre']; ?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>
                                                    <label for="ram">Capacidad de RAM</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" id="rom" name="rom" required>
                                                        <option value="">Selecciona una opción:</option>
                                                        <?php while ($row = $capacidad_memoria->fetch_assoc()) { ?>
                                                            <option value="<?php echo $row['nombre']; ?>">
                                                                <?php echo $row['nombre']; ?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>
                                                    <label for="rom">Capacidad del disco duro</label>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Categoría: Datos de Red -->
                                        <h5 class="text-center p-2"
                                            style="background-color: #7FA644; color: white; border-radius: 10px;">Datos
                                            de Red</h5>
                                        <div class="row mb-3">
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="mac_lan" name="mac_lan" type="text"
                                                        placeholder="MAC LAN" required
                                                        pattern="([0-9A-Fa-f]{2}:){5}[0-9A-Fa-f]{2}"
                                                        title="Formato MAC: XX:XX:XX:XX:XX:XX (donde X es un valor hexadecimal)">
                                                    <label for="mac_lan">MAC LAN</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="mac_wlan" name="mac_wlan"
                                                        type="text" placeholder="MAC WLAN" required
                                                        pattern="([0-9A-Fa-f]{2}:){5}[0-9A-Fa-f]{2}"
                                                        title="Formato MAC: XX:XX:XX:XX:XX:XX (donde X es un valor hexadecimal)">
                                                    <label for="mac_wlan">MAC WLAN</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="direccion_ip" name="direccion_ip"
                                                        type="text" placeholder="Dirección IP" required
                                                        pattern="^((25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.){3}(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)$"
                                                        title="Formato IP: XXX.XXX.XXX.XXX (donde X es un número entre 0 y 255)">
                                                    <label for="direccion_ip">Dirección IPV4</label>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" id="dominio" name="dominio" required>
                                                        <option value="">Selecciona una opción:</option>
                                                        <?php while ($row = $dominios->fetch_assoc()) { ?>
                                                            <option value="<?php echo $row['nombre']; ?>">
                                                                <?php echo $row['nombre']; ?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>
                                                    <label for="dominio">Dominio</label>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="row mb-3">

                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="ip_wlan" name="ip_wlan" type="text"
                                                        placeholder="Dirección IP WLAN"
                                                        pattern="^((25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.){3}(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)$"
                                                        title="Formato IP: XXX.XXX.XXX.XXX (donde X es un número entre 0 y 255)">
                                                    <label for="ip_wlan">Dirección IP WLAN</label>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="ip_lan" name="ip_lan" type="text"
                                                        placeholder="Dirección IP LAN"
                                                        pattern="^((25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.){3}(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)$"
                                                        title="Formato IP: XXX.XXX.XXX.XXX (donde X es un número entre 0 y 255)">
                                                    <label for="ip_lan">Dirección IP LAN</label>
                                                </div>
                                            </div>

                                        </div>


                                        <!-- Categoría: Licencias -->
                                        <h5 class="text-center p-2"
                                            style="background-color: #7FA644; color: white; border-radius: 10px;">
                                            Licencias</h5>
                                        <div class="row mb-3">
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" id="version_office"
                                                        name="version_office" required>
                                                        <option value="">Selecciona una opción:</option>
                                                        <?php while ($row = $versionoffice->fetch_assoc()) { ?>
                                                            <option value="<?php echo $row['nombre']; ?>">
                                                                <?php echo $row['nombre']; ?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>
                                                    <label for="version_office">Version de Office</label>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="no_office" name="no_office"
                                                        type="text" placeholder="Licencia de Office" required
                                                        pattern="([A-Z0-9]{5}-){4}[A-Z0-9]{5}|Office 365"
                                                        title="Ingresa una licencia en el formato XXXXX-XXXXX-XXXXX-XXXXX-XXXXX o escribe 'Office 365' si no cuentas con una licencia.">
                                                    <label for="no_office">Licencia de Office</label>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="teamviewer" name="teamviewer"
                                                        type="text" placeholder="TeamViewer" required
                                                        pattern="^[A-Za-z0-9]+$"
                                                        title="Formato de TeamViewer: Solo letras y números">
                                                    <label for="teamviewer">TeamViewer</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="anydesk" name="anydesk" type="text"
                                                        placeholder="AnyDesk" required pattern="^[A-Za-z0-9]+$"
                                                        title="Formato de AnyDesk: Solo letras y números">
                                                    <label for="anydesk">AnyDesk</label>
                                                </div>
                                            </div>

                                        </div>

                                        <!-- Categoría: Asignación -->
                                        <h5 class="text-center p-2"
                                            style="background-color: #7FA644; color: white; border-radius: 10px;">
                                            Asignación</h5>

                                        <div class="row mb-3">
                                            <div class="col-md-5">
                                                <div class="form-floating mb-3">
                                                    <input type="text" class="form-control" id="usuario_asignado"
                                                        name="usuario_asignado" placeholder="Escribe para buscar"
                                                        list="sugerencias_usuarios" autocomplete="off" required>
                                                    <label for="usuario_asignado">Selecciona una opción:</label>
                                                    <!-- Lista de sugerencias -->
                                                    <datalist id="sugerencias_usuarios">
                                                        <?php while ($row = $usuarios->fetch_assoc()) { ?>
                                                            <option value="<?php echo $row['nomina']; ?>">
                                                                <?php echo $row['nomina'] . ' : ' . $row['nombre']; ?>
                                                            </option>
                                                        <?php } ?>
                                                    </datalist>
                                                </div>
                                            </div>
                                        </div>

                                        <!--
                                        <div class="btn-container">
                                            <div class="d-grid"><input type="submit" class="btn btn-primary btn-block"
                                                    value="Agregar Equipo"></div>

                                            <button type="button" class="btn btn-secondary"
                                                onclick="window.location.href='1.PaginaInicio.php'">Regresar</button>
                                        </div>
                                        -->

                                        <div class="btn-container">
                                            <div class="d-grid"><input type="submit" class="btn btn-primary btn-block"
                                                    value="Agregar Equipo"></div>
                                            <button type="button" class="btn btn-secondary"
                                                onclick="history.back()">Regresar</button>
                                        </div>

                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>



            </main>
            <br>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
        crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script src="assets/demo/chart-area-demo.js"></script>
    <script src="assets/demo/chart-bar-demo.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"
        crossorigin="anonymous"></script>
    <script src="js/datatables-simple-demo.js"></script>

    <script>
        function updateForm() {
            const selector = document.getElementById('selector');
            const selectedValue = selector.value;
            const container = document.getElementById('dynamic-form');

            let newField = '';

            if (selectedValue === 'Arrendado') {
                newField = `
                    <div class="col-md-4"> 
                        <div class="form-floating mb-3">
                            <input class="form-control" id="activo_fijo" name="activo_fijo" type="text" placeholder="Ingresa el numero del activo." value="ARRENDADO" readonly>
                            <label for="activo_fijo">Numero de activo</label>
                        </div>
                    </div>`;
            } else if (selectedValue === 'Activo fijo') {
                newField = `
                    <div class="col-md-4">
                        <div class="form-floating mb-3">
                            <input class="form-control" id="activo_fijo" name="activo_fijo" type="text" placeholder="Ingresa el numero del activo." required>
                            <label for="activo_fijo">Numero de activo</label>
                        </div>
                    </div>`;
            }

            container.innerHTML = newField;
        }
    </script>

    <script>
        function mostrarDescripcion(value) {
            // Obtiene el datalist y sus opciones
            const datalist = document.getElementById('sugerencias_usuarios');
            const opciones = datalist.options;

            // Recorre las opciones para encontrar la descripción
            for (let i = 0; i < opciones.length; i++) {
                if (opciones[i].value === value) {
                    document.getElementById('usuario_asignado').value = opciones[i].getAttribute('data-descripcion');
                    return;
                }
            }
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            new simpleDatatables.DataTable("#dataTable");
            document.getElementById('searchInput').addEventListener('input', function () {
                const searchString = this.value.toLowerCase();
                const table = document.getElementById('dataTable');
                const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
                for (const row of rows) {
                    const cells = row.getElementsByTagName('td');
                    let found = false;
                    for (const cell of cells) {
                        if (cell.textContent.toLowerCase().includes(searchString)) {
                            found = true;
                            break;
                        }
                    }
                    if (found) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                }
            });
        });
    </script>
</body>

</html>