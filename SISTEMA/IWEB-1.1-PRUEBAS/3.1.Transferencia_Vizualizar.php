<?php
session_start();
include 'conexion.php';

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['username'])) {
    header("Location: login.php"); // Redirige a la página de login si no está autenticado
    exit();
}

$ntranferencia = $_GET['ntranferencia'];

// Preparar la consulta
$sql = "SELECT usuario_responsable, nombre_usuario, planta_origen, localidad_origen, planta_enviar, localidad_enviar, fecha_tranferencia, fecha_llegada, equipo_enviar, comentarios, usuario_recibido,nombre_urecibido FROM tranferencias WHERE ntranferencia = ?";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Error al preparar la consulta: " . $conn->error);
}

// Enlazar y ejecutar la consulta
$stmt->bind_param("s", $ntranferencia);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

$equipo_enviar = $row['equipo_enviar'];
$usuario_responsable = $row['usuario_responsable'];
$nombre_usuario_transferencia = $row['nombre_usuario'];
$usuario_responsableR = $row['usuario_recibido'];
$nombre_usuario_transferenciaR = $row['nombre_urecibido'];
$planta_origen1 = $row['planta_origen'];
$localidad_origen = $row['localidad_origen'];
$planta_enviar = $row['planta_enviar'];
$localidad_enviar = $row['localidad_enviar'];
$fecha_transferencia = $row['fecha_tranferencia'];
$fecha_llegada = $row['fecha_llegada'];
$comentarios = $row['comentarios'];


// Verificar si hay una sesión activa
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

$equipos = $conn->query("SELECT servicetag FROM equipos WHERE planta = '$planta_origen'");

$sql = "SELECT nomina, nombre FROM usuarios_sistema WHERE correo = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$nomina = $row['nomina'];
$nombre = $row['nombre'];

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


        .comentarios-container {
            margin: 20px 0;
        }

        .comentarios-container textarea {
            width: 100%;
            height: 150px;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 16px;
            resize: vertical;
            /* Permite que el usuario cambie el tamaño verticalmente */
        }

        .comentarios-container label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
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
        <a class="navbar-brand ps-3" href="1.PaginaInicio.php"><img src="img/Logo Grupak blanco.png" alt="Logo de la empresa"
                width="190" height="75"></a>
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
                        <div class="col-lg-7">
                            <div class="card shadow-lg border-0 rounded-lg mt-5">
                                <div class="card-header">
                                    <h3 class="text-center font-weight-light my-4"><strong>Transferencia Aceptada
                                        </strong><i class="fa-solid fa-check-to-slot"></i></h3>
                                </div>
                                <div class="card-body">
                                    <form action="3.1.Transferencia_Validacion_Actualizar.php" method="post">

                                        <h5 class="text-center p-2"
                                            style="background-color: #7FA644; color: white; border-radius: 10px;">
                                            <strong>Datos del Remitente </strong><i
                                                class="fa-solid fa-plane-departure"></i></h5>

                                        <div class="row mb-3">
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="ntranferencia" name="ntranferencia"
                                                        type="text" placeholder="Ingresa el numero de nomina."
                                                        value="<?php echo $ntranferencia; ?>" readonly>
                                                    <label for="ntranferencia">No.Transferencia</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="usuario_responsable"
                                                        name="usuario_responsable" type="text"
                                                        placeholder="Ingresa el numero de nomina."
                                                        value="<?php echo $usuario_responsable; ?>" readonly>
                                                    <label for="usuario_responsable">Nomina</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="nombre_usuario"
                                                        name="nombre_usuario" type="text"
                                                        placeholder="Ingresa el nombre."
                                                        value="<?php echo $nombre_usuario_transferencia; ?>" readonly>
                                                    <label for="nombre_usuario">Usuario Responsable</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="planta_origen" name="planta_origen"
                                                        type="text" placeholder="Ingresa el numero de nomina."
                                                        value="<?php echo $planta_origen1; ?>">
                                                    <label for="planta_origen">Planta de Origen</label>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="localidad_origen" name="localidad_origen"
                                                        type="text" placeholder="Ingresa el numero de nomina."
                                                        value="<?php echo $localidad_origen; ?>">
                                                    <label for="localidad_origen">Localidad de Origen</label>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" type="date" id="fecha_transferencia"
                                                        name="fecha_transferencia"
                                                        value="<?php echo date('Y-m-d', strtotime($fecha_transferencia)); ?>" readonly>
                                                    <label for="fecha_transferencia">Fecha de salida</label>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="equipo_enviar" name="equipo_enviar"
                                                        type="text" placeholder="Ingresa el numero de nomina."
                                                        value="<?php echo $equipo_enviar; ?>" readonly>
                                                    <label for="equipo_enviar">ServiceTag del equipo enviado</label>
                                                </div>
                                            </div>
                                        </div>

                                        <h5 class="text-center p-2"
                                            style="background-color: #7FA644; color: white; border-radius: 10px;">
                                            <strong>Datos del Destinatario </strong><i
                                                class="fa-solid fa-plane-circle-check"></i></h5>

                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="usuario_recibido"
                                                        name="usuario_recibido" type="text"
                                                        placeholder="Ingresa el numero de nomina."
                                                        value="<?php echo $usuario_responsableR; ?>" readonly>
                                                    <label for="usuario_recibido">Nomina</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="nombre_urecibido"
                                                        name="nombre_urecibido" type="text"
                                                        placeholder="Ingresa el nombre." value="<?php echo $nombre_usuario_transferenciaR; ?>"
                                                        readonly>
                                                    <label for="nombre_urecibido">Usuario Responsable</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="planta_enviar" name="planta_enviar"
                                                        type="text" placeholder="Ingresa el numero de nomina."
                                                        value="<?php echo $planta_enviar; ?>" readonly>
                                                    <label for="planta_enviar">Planta de llegada</label>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="localidad_enviar" name="localidad_enviar"
                                                        type="text" placeholder="Ingresa el numero de nomina."
                                                        value="<?php echo $localidad_enviar; ?>">
                                                    <label for="localidad_enviar">Localidad de llegada</label>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" type="date" id="fecha_transferencia"
                                                        name="fecha_transferencia"
                                                        value="<?php echo date('Y-m-d', strtotime($fecha_llegada)); ?>"
                                                        readonly>
                                                    <label for="fecha_transferencia">Fecha de llegada</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="comentarios-container">
                                            <label for="comentarios">Comentarios:</label>
                                            <textarea id="comentarios" name="comentarios"
                                                placeholder="Escribe tus comentarios aquí..."
                                                readonly><?php echo htmlspecialchars($comentarios); ?></textarea>
                                        </div>



                                        <div class="btn-container">
                                            <button type="button" class="btn btn-secondary"
                                                onclick="window.location.href='3.1.Transferencias.php'">Regresar</button>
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