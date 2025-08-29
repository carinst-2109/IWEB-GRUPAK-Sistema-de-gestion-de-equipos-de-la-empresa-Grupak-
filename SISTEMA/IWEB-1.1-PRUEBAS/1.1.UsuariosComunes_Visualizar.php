<?php
session_start();

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['username'])) {
    header("Location: login.php"); // Redirige a la página de login si no está autenticado
    exit();
}

include 'conexion.php';

// Verificar si hay una sesión activa
if (isset($_SESSION['username'])) {
    $username = $_SESSION['username']; // Obtener el valor de $username de la sesión
} else {
    echo "No se encontró ningún nombre de usuario en la sesión.";
    exit; // Detener la ejecución si no hay sesión
}

// Usar una consulta preparada para evitar inyección SQL
$stmt = $conn->prepare("SELECT planta, rol, nivel, nombre FROM usuarios_sistema  WHERE correo = ?");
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

$id = $_GET['nomina'];

$sql = "SELECT nomina, correo, contraseña, nombre,puesto,direccion,area,status1,planta,rol, nivel FROM usuarios_sistema WHERE nomina = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$nomina = $row['nomina'];
$correo = $row['correo'];
$contraseña = $row['contraseña'];
$nombre = $row['nombre'];
$puesto = $row['puesto'];
$direccion = $row['direccion'];
$area = $row['area'];
$status1 = $row['status1'];
$planta = $row['planta'];
$rol = $row['rol'];
$nivel = $row['nivel'];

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
        <a class="navbar-brand ps-3"  href="1.PaginaInicio.php"><img src="img/Logo Grupak blanco.png" alt="Logo de la empresa"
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
                        <div class="col-lg-11">

                            <div class="card shadow-lg border-0 rounded-lg mt-5">
                                <div class="card-header">
                                    <h3 class="text-center font-weight-light my-4"><strong>Datos del Usuario </strong><i
                                            class="fa-solid fa-user-pen"></i></h3>
                                </div>
                                <div class="card-body">
                                    <form action="1.1.UsuariosComunes_Actualizar.php" method="post">
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="nomina" name="nomina" type="text"
                                                        placeholder="Ingresa el numero de nomina."
                                                        value="<?php echo $nomina; ?>" readonly>
                                                    <label for="nomina">Nomina</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="nombre" name="nombre" type="text"
                                                        placeholder="Ingresa el nombre." value="<?php echo $nombre; ?>"
                                                        readonly>
                                                    <label for="nombre">Nombre</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-12">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="correo" name="correo" type="email"
                                                        placeholder="Ingresa el correo." value="<?php echo $correo; ?>"
                                                        readonly>
                                                    <label for="correo">Correo electronico</label>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="contraseña" name="contraseña"
                                                        type="password" placeholder="Crea una contraseña"
                                                        value="<?php echo $contraseña; ?>" readonly>
                                                    <label for="contraseña">Contraseña</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="puesto" name="puesto" type="text"
                                                        placeholder="Ingresa el puesto." value="<?php echo $puesto; ?>"
                                                        readonly>
                                                    <label for="puesto">Puesto</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="direccion" name="direccion"
                                                        type="text" placeholder="Ingresa la direccion."
                                                        value="<?php echo $direccion; ?>" readonly>
                                                    <label for="direccion">Dirección</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="area" name="area" type="text"
                                                        placeholder="Ingresa el area." value="<?php echo $area; ?>"
                                                        readonly>
                                                    <label for="area">Área</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="planta" name="planta" type="text"
                                                        placeholder="Ingresa la planta." value="<?php echo $planta; ?>"
                                                        readonly>
                                                    <label for="planta">Planta</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" id="status1" name="status1" disabled>
                                                        <option value="ACTIVO" <?php if ($status1 == "ACTIVO")
                                                            echo "selected"; ?>>ACTIVO</option>
                                                        <option value="BAJA" <?php if ($status1 == "BAJA")
                                                            echo "selected"; ?>>BAJA</option>
                                                    </select>
                                                    <label for="status1">Status</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" id="rol" name="rol" disabled>
                                                        <option value="1" <?php if ($rol == 1)
                                                            echo "selected"; ?>>Usuario
                                                            TIC</option>
                                                        <option value="2" <?php if ($rol == 2)
                                                            echo "selected"; ?>>Auditor
                                                        </option>
                                                        <option value="3" <?php if ($rol == 3)
                                                            echo "selected"; ?>>
                                                            Seguridad</option>
                                                    </select>
                                                    <label for="rol">Rol</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" id="nivel" name="nivel" disabled>
                                                        <option value="">Selecciona una opcion:</option>
                                                        <option value="NIVEL 1" <?php if ($nivel == "NIVEL 1")
                                                            echo "selected"; ?>>Nivel 1: Visualizar</option>
                                                        <option value="NIVEL 2" <?php if ($nivel == "NIVEL 2")
                                                            echo "selected"; ?>>Nivel 2: Visualizar y Modificar</option>
                                                        <option value="NIVEL 3" <?php if ($nivel == "NIVEL 3")
                                                            echo "selected"; ?>>Nivel 3: Visualizar, Modificar, Bajas y
                                                            Transferencias</option>
                                                        <option value="NIVEL 4" <?php if ($nivel == "NIVEL 4")
                                                            echo "selected"; ?>>Nivel 4: Datos Maestros, Recuperacion y
                                                            Restauracion de datos </option>
                                                    </select>
                                                    <label for="nivel">Nivel</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="btn-container">
                                            <button type="button" class="btn btn-secondary"
                                                onclick="window.location.href='1.1.UsuariosComunes.php'">Regresar</button>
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
                                            <i class="fa-solid fa-computer"></i>
                                            <strong> Equipos Asignados</strong>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-container">
                                                <table id="dataTable">
                                                    <thead>
                                                        <tr>
                                                            <th>SeviceTag</th>
                                                            <th>Nombre</th>
                                                            <th>Modelo</th>
                                                            <th>Tipo</th>
                                                            <th>Dominio</th>
                                                            <th>Ubicacion</th>
                                                            <th>Activo fijo</th>
                                                            <th>Inicio de garantia</th>
                                                            <th>Fin de garantia</th>
                                                            <th>Fecha de adquisicion</th>
                                                            <th>Marca</th>
                                                            <th>SO</th>
                                                            <th>Procesador</th>
                                                            <th>V. Office</th>
                                                            <th>NL. Office</th>
                                                            <th>ROM</th>
                                                            <th>RAM</th>
                                                            <th>MAC LAN</th>
                                                            <th>MAC WLAN</th>
                                                            <th>Direccion IP</th>
                                                            <th>TeamViewer</th>
                                                            <th>AnyDesk</th>
                                                            <th>No. Responsiva</th>
                                                            <th>Usuario Asignado</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $sql = "SELECT servicetag, nombre, modelo, tipo, dominio, ubicacion, activo_fijo,
                                                ini_garantia, fin_garantia, fecha_adquisicion, marca, so, procesador, version_office,
                                                no_office, rom, ram, mac_lan, mac_wlan, direccion_ip,teamviewer, anydesk,
                                                no_responsiva, usuario_asignado FROM equipos WHERE usuario_asignado = $nomina";
                                                        $result = $conn->query($sql);
                                                        if ($result->num_rows > 0) {
                                                            while ($row = $result->fetch_assoc()) {

                                                                echo "<tr>";
                                                                echo "<td>" . $row["servicetag"] . "</td>";
                                                                echo "<td>" . $row["nombre"] . "</td>";
                                                                echo "<td>" . $row["modelo"] . "</td>";
                                                                echo "<td>" . $row["tipo"] . "</td>";
                                                                echo "<td>" . $row["dominio"] . "</td>";
                                                                echo "<td>" . $row["ubicacion"] . "</td>";
                                                                echo "<td>" . $row["activo_fijo"] . "</td>";
                                                                echo "<td>" . $row["ini_garantia"] . "</td>";
                                                                echo "<td>" . $row["fin_garantia"] . "</td>";
                                                                echo "<td>" . $row["fecha_adquisicion"] . "</td>";
                                                                echo "<td>" . $row["marca"] . "</td>";
                                                                echo "<td>" . $row["so"] . "</td>";
                                                                echo "<td>" . $row["procesador"] . "</td>";
                                                                echo "<td>" . $row["version_office"] . "</td>";
                                                                echo "<td>" . $row["no_office"] . "</td>";
                                                                echo "<td>" . $row["rom"] . "</td>";
                                                                echo "<td>" . $row["ram"] . "</td>";
                                                                echo "<td>" . $row["mac_lan"] . "</td>";
                                                                echo "<td>" . $row["mac_wlan"] . "</td>";
                                                                echo "<td>" . $row["direccion_ip"] . "</td>";
                                                                echo "<td>" . $row["teamviewer"] . "</td>";
                                                                echo "<td>" . $row["anydesk"] . "</td>";
                                                                echo "<td>" . $row["no_responsiva"] . "</td>";
                                                                echo "<td>" . $row["usuario_asignado"] . "</td>";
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