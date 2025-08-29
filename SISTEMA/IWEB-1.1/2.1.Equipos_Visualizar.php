<?php
session_start();
include 'conexion.php';

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['username'])) {
    header("Location: login.php"); // Redirige a la página de login si no está autenticado
    exit();
}

// OBTENER DATOS DEL USUARIO QUE REALIZA MODIFICACIONES
if (isset($_SESSION['username'])) {
    $username = $_SESSION['username']; // Obtener el valor de $username de la sesión
} else {
    echo "No se encontró ningún nombre de usuario en la sesión.";
    exit; // Detener la ejecución si no hay sesión
}

// Usar una consulta preparada para evitar inyección SQL
$stmt = $conn->prepare("SELECT planta, rol, nivel, nombre FROM usuarios_sistema WHERE correo = ?");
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


$id = isset($_GET['servicetag']) ? trim($_GET['servicetag']) : null;

// Validación básica de $id
if (empty($id)) {
    die("Error: El identificador 'servicetag' no está definido.");
}

// Primera consulta
$sql = "SELECT servicetag, planta FROM equipos WHERE servicetag = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

// Validar que $row contenga resultados
if (!$row) {
    die("Error: No se encontró un equipo con el ServiceTag especificado.");
}

$planta_dato = $row['planta'];
$servicetag_seguro = $row['servicetag'];

// Segunda consulta
$sql = "SELECT servicetag, nombre, modelo, tipo, dominio, ubicacion, activo_fijo,
        ini_garantia, fin_garantia, fecha_adquisicion,fecha_registro,duracion_garantia,fecha_renovacion,fecha_asignacion,años_uso, marca, so, procesador, version_office,
        no_office, rom, ram, mac_lan, mac_wlan, direccion_ip,  ip_wlan, ip_lan, teamviewer, anydesk,
        no_responsiva, status_equipo, planta, localidad, motivo_baja, usuario_asignado 
        FROM equipos 
        WHERE servicetag = ? AND planta = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $servicetag_seguro, $planta_dato);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

// Validar que $row contenga resultados
if (!$row) {
    die("Error: No se encontró información detallada para el equipo.");
}

// Extraer campos del equipo
$servicetag = $row['servicetag'];
$nombre = $row['nombre'];
$modelo = $row['modelo'];
$tipo = $row['tipo'];
$dominio = $row['dominio'];
$ubicacion = $row['ubicacion'];
$activo_fijo = $row['activo_fijo'];
$ini_garantia = $row['ini_garantia'];
$fin_garantia = $row['fin_garantia'];
$fecha_adquisicion = $row['fecha_adquisicion'];
$años_uso = $row['años_uso'];
$fecha_registro = $row['fecha_registro'];
$duracion_garantia = $row['duracion_garantia'];
$fecha_renovacion = $row['fecha_renovacion'];
$fecha_asignacion = $row['fecha_asignacion'];
$marca = $row['marca'];
$so = $row['so'];
$procesador = $row['procesador'];
$version_office = $row['version_office'];
$no_office = $row['no_office'];
$rom = $row['rom'];
$ram = $row['ram'];
$mac_lan = $row['mac_lan'];
$mac_wlan = $row['mac_wlan'];
$direccion_ip = $row['direccion_ip'];
$ip_wlan = $row['ip_wlan'];
$ip_lan = $row['ip_lan'];
$teamviewer = $row['teamviewer'];
$anydesk = $row['anydesk'];
$no_responsiva = $row['no_responsiva'];
$status_equipo = $row['status_equipo'];
$planta = $row['planta'];
$localidad = $row['localidad'];
$motivo_baja = $row['motivo_baja'];
$usuario_asignado = $row['usuario_asignado'];

// Consultas adicionales (uso de parámetros preparados)
$stmt = $conn->prepare("SELECT nomina, nombre FROM usuarios WHERE planta = ?");
$stmt->bind_param("s", $planta_dato);
$stmt->execute();
$usuarios = $stmt->get_result();

$stmt = $conn->prepare("SELECT nombre FROM tiposequipos");
$stmt->execute();
$tiposequipos = $stmt->get_result();

$stmt = $conn->prepare("SELECT nombre FROM versionoffice");
$stmt->execute();
$versionoffice = $stmt->get_result();

$stmt = $conn->prepare("SELECT nombre FROM sistemasop");
$stmt->execute();
$sistemasop = $stmt->get_result();

$stmt = $conn->prepare("SELECT nombre FROM procesadores");
$stmt->execute();
$procesadores = $stmt->get_result();

$stmt = $conn->prepare("SELECT nombre FROM rams");
$stmt->execute();
$rams = $stmt->get_result();


$usuarios = $conn->query("SELECT nomina, nombre FROM usuarios_iweb WHERE planta = '$planta_origen' and status1 != 'BAJA' ");
if (!$usuarios) {
    die("Error en la consulta: " . $conn->error);
}

$tiposequipos = $conn->query("SELECT nombre FROM tiposequipos");
$versionoffice = $conn->query("SELECT nombre FROM versionoffice");
$sistemasop = $conn->query("SELECT nombre FROM sistemasop");
$procesadores = $conn->query("SELECT nombre FROM procesadores");
$rams = $conn->query("SELECT nombre FROM rams");
$capacidad_memoria = $conn->query("SELECT nombre FROM memoria_interna");
$plantas_seleccionar = $conn->query("SELECT nombre FROM plantas");
$motivos_baja = $conn->query("SELECT nombre FROM motivo_baja");


?>

<!DOCTYPE html>
<html lang="en">
<base href="/IWEB-1.1/">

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
        <a class="navbar-brand ps-3" href="inicio"><img src="img/Logo Grupak blanco.png"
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
                        <a class="nav-link" href="<?php echo $alta_equipo ? 'equipos/nuevo' : '#'; ?>"
                            onclick="<?php if (!$alta_equipo) {
                                            echo "alert('No puedes acceder a este apartado del sistema, necesitas más nivel para acceder.'); return false;";
                                        } ?>">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-database"></i></div> Dar de alta equipo
                        </a>
                        <a class="nav-link" href="equipos/visualizar">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-laptop"></i></i></div> Visualizar equipos
                        </a>

                        <div class="sb-sidenav-menu-heading">Transferencias</div>
                        <a class="nav-link" href="transferencias/visualizar">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-arrow-right-arrow-left"></i></div> Visualizar transferencias
                        </a>

                        <?php
                        // Verifica si el usuario tiene permiso
                        $acceso_Transferencia = ($rol_usuario == 'USUARIO TIC' && ($nivel_usuario == 'NIVEL 4' || $nivel_usuario == 'NIVEL 3'));
                        ?>

                        <a class="nav-link" href="<?php echo $acceso_Transferencia ? 'transferencias/realizar' : '#'; ?>"
                            onclick="<?php if (!$acceso_Transferencia) {
                                            echo "alert('No puedes acceder a este apartado del sistema, necesitas más nivel para acceder.'); return false;";
                                        } ?>">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-truck-arrow-right"></i></div> Realizar transferencia
                        </a>

                        <div class="sb-sidenav-menu-heading">Usuarios</div>
                        <a class="nav-link" href="usuarios/comunes">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-user-gear"></i></div> Usuarios del Sistema
                        </a>
                        <a class="nav-link" href="usuarios/sistema">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-users-rectangle"></i></div> Usuarios Empleados
                        </a>

                        <div class="sb-sidenav-menu-heading">Datos maestros</div>
                        <?php
                        // Verifica si el usuario tiene permiso
                        $acceso_datosM = ($rol_usuario == 'USUARIO TIC' && $nivel_usuario == 'NIVEL 4');
                        ?>

                        <a class="nav-link" href="<?php echo $acceso_datosM ? 'datos-maestros' : '#'; ?>"
                            onclick="<?php if (!$acceso_datosM) {
                                            echo "alert('No puedes acceder a este apartado del sistema, necesitas más nivel para acceder.'); return false;";
                                        } ?>">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-database"></i></div> Edición de datos
                        </a>

                        <div class="sb-sidenav-menu-heading">Bitacora</div>
                        <a class="nav-link" href="bitacoras">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-chart-line"></i></div> Bitacoras
                        </a>
                        <a class="nav-link" href="inventario">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-truck-ramp-box"></i></div> Exportar inventario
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
                                    <h3 class="text-center font-weight-light my-4"><strong>Datos del Equipo </strong><i
                                            class="fa-solid fa-laptop"></i></h3>
                                </div>
                                <div class="card-body">
                                    <form action="2.1.Equipos_Actualizar.php" method="post">

                                        <!-- Categoría: Datos del Equipo -->
                                        <h5 class="text-center p-2"
                                            style="background-color: #7FA644; color: white; border-radius: 10px;">Datos
                                            del Equipo</h5>


                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="no_responsiva" name="no_responsiva"
                                                        type="text" placeholder="Ingresa numero de responsiva."
                                                        value="<?php echo $no_responsiva; ?>" readonly>
                                                    <label for="no_responsiva">Numero de responsiva</label>
                                                </div>
                                            </div>

                                        </div>


                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="servicetag" name="servicetag"
                                                        type="text" placeholder="Ingresa el ServiceTag."
                                                        value="<?php echo $servicetag; ?>" readonly>
                                                    <label for="servicetag">ServiceTag</label>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" id="tipo" name="tipo" disabled>
                                                        <option value="">Selecciona una opción:</option>
                                                        <?php while ($row = $tiposequipos->fetch_assoc()) { ?>
                                                            <option value="<?php echo $row['nombre']; ?>" <?php if ($tipo == $row['nombre']) echo "selected"; ?>><?php echo $row['nombre']; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                    <label for="tipo">Tipo de equipo</label>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="marca" name="marca" type="text"
                                                        placeholder="Ingresa la Marca." value="<?php echo $marca; ?>"
                                                        readonly>
                                                    <label for="marca">Marca</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="nombre" name="nombre" type="text"
                                                        placeholder="Ingresa el nombre del sistema."
                                                        value="<?php echo $nombre; ?>" readonly>
                                                    <label for="nombre">Nombre del sistema</label>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="modelo" name="modelo" type="text"
                                                        placeholder="Ingresa el modelo." value="<?php echo $modelo; ?>"
                                                        readonly>
                                                    <label for="modelo">Modelo</label>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="activo_fijo" name="activo_fijo"
                                                        type="text" placeholder="Ingresa el numero del activo."
                                                        value="<?php echo $activo_fijo; ?>" readonly>
                                                    <label for="activo_fijo">Numero de activo</label>
                                                </div>
                                            </div>

                                        </div>

                                        <!-- Categoría: Información de Garantía y Adquisición -->
                                        <h5 class="text-center p-2"
                                            style="background-color: #7FA644; color: white; border-radius: 10px;">
                                            Garantía y Adquisición</h5>
                                        <div class="row mb-3">
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" type="date" id="ini_garantia"
                                                        name="ini_garantia" value="<?php echo $ini_garantia; ?>"
                                                        readonly>
                                                    <label for="ini_garantia">Inicio de garantía</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" type="date" id="fin_garantia"
                                                        name="fin_garantia" value="<?php echo $fin_garantia; ?>"
                                                        readonly>
                                                    <label for="fin_garantia">Fin de garantía</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" type="date" id="fecha_adquisicion"
                                                        name="fecha_adquisicion"
                                                        value="<?php echo $fecha_adquisicion; ?>" readonly>
                                                    <label for="fecha_adquisicion">Fecha de adquisición</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" type="date" id="fecha_adquisicion"
                                                        name="fecha_adquisicion"
                                                        value="<?php echo date('Y-m-d', strtotime($fecha_registro)); ?>"
                                                        readonly>
                                                    <label for="fecha_adquisicion">Fecha de registro</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="no_responsiva" name="no_responsiva"
                                                        type="text" placeholder="Ingresa numero de responsiva."
                                                        value="<?php echo $duracion_garantia; ?>" readonly>
                                                    <label for="no_responsiva">Duracion de la garantía</label>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" type="date" id="fecha_adquisicion"
                                                        name="fecha_adquisicion"
                                                        value="<?php echo date('Y-m-d', strtotime($fecha_renovacion)); ?>"
                                                        readonly>
                                                    <label for="fecha_adquisicion">Fecha de fecha renovacion</label>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="años_uso" name="años_uso" type="text" placeholder="Ingresa los años de uso." value="<?php echo $años_uso; ?>" readonly>
                                                    <label for="años_uso">Años de uso</label>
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
                                                    <input class="form-control" id="ubicacion" name="ubicacion" type="text"
                                                        placeholder="Ingresa el modelo." value="<?php echo $ubicacion; ?>"
                                                        readonly>
                                                    <label for="modelo">Ubicacion</label>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" id="status_equipo" name="status_equipo" disabled>
                                                        <option value="">Selecciona una opción:</option>
                                                        <option value="EN USO" <?php if ($status_equipo == "EN USO") echo "selected"; ?>>EN USO</option>
                                                        <option value="RESGUARDO BACKUP" <?php if ($status_equipo == "RESGUARDO BACKUP") echo "selected"; ?>>RESGUARDO BACKUP</option>
                                                        <option value="RESGUARDO RECICLON" <?php if ($status_equipo == "RESGUARDO RECICLON") echo "selected"; ?>>RESGUARDO RECICLON</option>
                                                    </select>
                                                    <label for="status_equipo">Status del equipo</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mb-3">

                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" id="planta" name="planta" disabled>
                                                        <option value="">Selecciona una opcion:</option>
                                                        <option value="CUERNAVACA" <?php if ($planta == "CUERNAVACA")
                                                            echo "selected"; ?>>
                                                            CUERNAVACA</option>
                                                        <option value="TOLUCA" <?php if ($planta == "TOLUCA")
                                                            echo "selected"; ?>>TOLUCA</option>
                                                        <option value="CORPORATIVO" <?php if ($planta == "CORPORATIVO")
                                                            echo "selected"; ?>>
                                                            CORPORATIVO</option>
                                                        <option value="HIDALGO" <?php if ($planta == "HIDALGO")
                                                            echo "selected"; ?>>HIDALGO</option>

                                                        <option value="ABASTECIMIENTOS" <?php if ($planta == "ABASTECIMIENTOS")
                                                            echo "selected"; ?>>ABASTECIMIENTOS</option>
                                                    </select>
                                                    <label for="planta">Planta</label>
                                                </div>
                                            </div>

                                            
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" id="localidad" name="localidad" disabled>
                                                        <option value="">Selecciona una opción:</option>
                                                        <?php while ($row = $plantas_seleccionar->fetch_assoc()) { ?>
                                                            <option value="<?php echo $row['nombre']; ?>" <?php if ($localidad == $row['nombre'])
                                                                   echo "selected"; ?>>
                                                                <?php echo $row['nombre']; ?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>
                                                    <label for="localidad">Localidad</label>
                                                </div>
                                            </div>
                                        


                                            <?php
                                            if($status_equipo == 'BAJA'){                                            
                                            ?>
                                           <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="motivo_baja" name="motivo_baja"
                                                        type="text" placeholder="Motivo de baja."
                                                        value="<?php echo $motivo_baja; ?>" readonly>
                                                    <label for="motivo_baja">Motivo de Baja</label>
                                                </div>
                                            </div>
                                            <?php
                                             }
                                            ?>
                                        </div>

                                        <!-- Categoría: Hardware y Software -->
                                        <h5 class="text-center p-2"
                                            style="background-color: #7FA644; color: white; border-radius: 10px;">
                                            Hardware y Software</h5>
                                        <div class="row mb-3">
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="so" name="so" type="text"
                                                        placeholder="Ingresa el SO." value="<?php echo $so; ?>"
                                                        readonly>
                                                    <label for="so">Sistema Operativo</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="procesador" name="procesador"
                                                        type="text" placeholder="Ingresa el Procesador."
                                                        value="<?php echo $procesador; ?>" readonly>
                                                    <label for="procesador">Procesador</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="ram" name="ram" type="text"
                                                        placeholder="Ingresa la RAM." value="<?php echo $ram; ?>"
                                                        readonly>
                                                    <label for="ram">Capacidad de RAM</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="rom" name="rom" type="text"
                                                        placeholder="Ingresa la ROM." value="<?php echo $rom; ?>"
                                                        readonly>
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
                                                        placeholder="MAC LAN" value="<?php echo $mac_lan; ?>" readonly>
                                                    <label for="mac_lan">MAC LAN</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="mac_wlan" name="mac_wlan"
                                                        type="text" placeholder="MAC WLAN"
                                                        value="<?php echo $mac_wlan; ?>" readonly>
                                                    <label for="mac_wlan">MAC WLAN</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="direccion_ip" name="direccion_ip"
                                                        type="text" placeholder="Dirección IP"
                                                        value="<?php echo $direccion_ip; ?>" readonly>
                                                    <label for="direccion_ip">Dirección IP</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="dominio" name="dominio" type="text"
                                                        placeholder="Dominio" value="<?php echo $dominio; ?>" readonly>
                                                    <label for="dominio">Dominio</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mb-3">

                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="ip_wlan" name="ip_wlan" type="text" value="<?php echo $ip_wlan; ?>"
                                                        placeholder="Dirección IP WLAN"
                                                        pattern="^((25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.){3}(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)$"
                                                        title="Formato IP: XXX.XXX.XXX.XXX (donde X es un número entre 0 y 255)" readonly>
                                                    <label for="ip_wlan">Dirección IP WLAN</label>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="ip_lan" name="ip_lan" type="text" value="<?php echo $ip_lan; ?>"
                                                        placeholder="Dirección IP LAN"
                                                        pattern="^((25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.){3}(25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)$"
                                                        title="Formato IP: XXX.XXX.XXX.XXX (donde X es un número entre 0 y 255)" readonly>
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
                                                    <input class="form-control" id="version_office"
                                                        name="version_office" type="text" placeholder="Versión Office"
                                                        value="<?php echo $version_office; ?>" readonly>
                                                    <label for="version_office">Versión de Office</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="no_office" name="no_office"
                                                        type="text" placeholder="Licencia de Office"
                                                        value="<?php echo $no_office; ?>" readonly>
                                                    <label for="no_office">Licencia de Office</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="teamviewer" name="teamviewer"
                                                        type="text" placeholder="TeamViewer"
                                                        value="<?php echo $teamviewer; ?>" readonly>
                                                    <label for="teamviewer">TeamViewer</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="anydesk" name="anydesk" type="text"
                                                        placeholder="AnyDesk" value="<?php echo $anydesk; ?>" readonly>
                                                    <label for="anydesk">AnyDesk</label>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Categoría: Asignación -->
                                        <h5 class="text-center p-2"
                                            style="background-color: #7FA644; color: white; border-radius: 10px;">
                                            Asignación</h5>
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" id="usuario_asignado"
                                                        name="usuario_asignado" disabled value="<?php echo $usuario_asignado; ?>
                                                 <option value="">Selecciona una opcion:</option>
                                                 <option value="0" <?php if ($usuario_asignado == '0') echo "selected"; ?>>SIN ASIGNAR</option>
                                                 <?php while ($row = $usuarios->fetch_assoc()) { ?>
                                                 <option value=" <?php echo $row['nomina']; ?>" <?php if ($usuario_asignado == $row['nomina'])
                                                    echo "selected"; ?>><?php echo $row['nombre']; ?></option>
                                                    <?php } ?>
                                                    </select>
                                                    <label for="usuario_asignado">Usuario Asignado</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" type="date" id="fecha_adquisicion"
                                                        name="fecha_adquisicion"
                                                        value="<?php echo $fecha_asignacion; ?>" readonly>
                                                    <label for="fecha_adquisicion">Fecha de Asignación</label>
                                                </div>
                                            </div>
                                        </div>



                                        <div class="btn-container">
                                            <button type="button" class="btn btn-secondary"
                                                onclick="window.location.href='2.1.Equipos.php'">Regresar</button>
                                        </div>


                                    </form>
                                </div>

                            </div>
                        </div>


                        <div class="container-fluid px-4"><!--APARTADO DE LA TABLA-->

                            <main>
                                <div class="container-fluid px-4">
                                    <ol class="breadcrumb mb-4">
                                        <li class="breadcrumb-item active"></li>
                                    </ol>
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <i class="fa-solid fa-headphones"></i>
                                            <strong> Accesorios del equipo </strong>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-container">
                                                <table id="dataTable">
                                                    <thead>
                                                        <tr>
                                                            <th>Numero de serie</th>
                                                            <th>Tipo</th>
                                                            <th>Modelo</th>
                                                            <th>Marca</th>
                                                            <th>Estado</th>
                                                            <th>Comentarios</th>
                                                            <th>Status</th>
                                                            <th>Equipo Asignado</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $sql = "SELECT nserie, tipo, modelo, marca, estado, comentarios,status_accesorio, equipo_asignado FROM accesorios WHERE equipo_asignado = '$servicetag'";
                                                        $result = $conn->query($sql);
                                                        if ($result->num_rows > 0) {
                                                            while ($row = $result->fetch_assoc()) {

                                                                echo "<tr>";
                                                                echo "<td>" . $row["nserie"] . "</td>";
                                                                echo "<td>" . $row["tipo"] . "</td>";
                                                                echo "<td>" . $row["modelo"] . "</td>";
                                                                echo "<td>" . $row["marca"] . "</td>";
                                                                echo "<td>" . $row["estado"] . "</td>";
                                                                echo "<td>" . $row["comentarios"] . "</td>";
                                                                echo "<td>" . $row["status_accesorio"] . "</td>";
                                                                echo "<td>" . $row["equipo_asignado"] . "</td>";
                                                                echo "</tr>";
                                                            }
                                                        } else {
                                                            echo "<tr><td colspan='8'>0 resultados</td></tr>";
                                                        }
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </main>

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
        document.addEventListener('DOMContentLoaded', function() {
            new simpleDatatables.DataTable("#dataTable");
            document.getElementById('searchInput').addEventListener('input', function() {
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