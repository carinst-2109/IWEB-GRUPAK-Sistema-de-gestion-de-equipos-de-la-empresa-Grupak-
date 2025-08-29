<?php
session_start();
include 'conexion.php';

$usuarios = $conn->query("SELECT nomina, nombre FROM usuarios");

$id = $_GET['servicetag'];

$sql = "SELECT servicetag, nombre, modelo, tipo, dominio, estado, activo_fijo,
        ini_garantia, fin_garantia, fecha_adquisicion, marca, so, procesador, version_office,
        no_office, rom, ram, mac_lan, mac_wlan, direccion_ip,teamviewer, anydesk,
        no_responsiva, status_equipo, planta,  usuario_asignado FROM equipos WHERE servicetag = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$servicetag = $row['servicetag'];
$nombre = $row['nombre'];
$modelo = $row['modelo'];
$tipo = $row['tipo'];
$dominio = $row['dominio'];
$estado = $row['estado'];
$activo_fijo = $row['activo_fijo'];
$ini_garantia = $row['ini_garantia'];
$fin_garantia = $row['fin_garantia'];
$fecha_adquisicion = $row['fecha_adquisicion'];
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
$teamviewer = $row['teamviewer'];
$anydesk = $row['anydesk'];
$no_responsiva = $row['no_responsiva'];
$status_equipo = $row['status_equipo'];
$planta = $row['planta'];
$usuario_asignado = $row['usuario_asignado'];


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Menú Administradores</title>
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
    </style>


</head>

<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <!-- Navbar Brand-->
        <a class="navbar-brand ps-3" href="1.1.UsuariosComunes.php"><img src="img/Logo Grupak blanco.png" alt="Logo de la empresa" width="190" height="75"></a>
        <!-- Sidebar Toggle-->
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
        <!-- Navbar Search-->
        <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
            <div class="input-group">
                <input class="form-control" type="text" placeholder="Buscar..." aria-label="Buscar..." aria-describedby="btnNavbarSearch">
                <button class="btn btn-primary" id="btnNavbarSearch" type="button"><i class="fas fa-search"></i></button>
            </div>
        </form>

        <!-- Navbar-->
        <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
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
                        <div class="sb-sidenav-menu-heading">Usuarios</div>
                        <a class="nav-link" href="1.1.UsuariosComunes_Agregar.php">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-user"></i></div> Dar de alta usuario
                        </a>
                        <a class="nav-link" href="1.1.UsuariosComunes.php">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-users"></i></div> Visualizar usuarios
                        </a>


                        <div class="sb-sidenav-menu-heading">Equipos</div>
                        <a class="nav-link" href="2.1.Equipos_Agregar.php">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-computer"></i></div> Dar de alta equipo
                        </a>
                        <a class="nav-link" href="2.1.Equipos.php">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-laptop"></i></i></div> Visualizar equipos
                        </a>


                        <div class="sb-sidenav-menu-heading">Transferencias</div>
                        <a class="nav-link" href="3.1.Transferencias.php">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-arrow-right-arrow-left"></i></div> Visualizar transferencias
                        </a>
                        <a class="nav-link" href="3.1.Transferencia.php">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-truck-arrow-right"></i></div> Realizar transferencias
                        </a>

                        <div class="sb-sidenav-menu-heading">Datos maestros</div>
                        <a class="nav-link" href="index.html">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-database"></i></div> Edicion de datos
                        </a>
                    </div>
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
                                    <h3 class="text-center font-weight-light my-4"><strong>Agregar Equipo </strong><i class="fa-solid fa-laptop-medical"></i></h3>
                                </div>
                                <div class="card-body">
                                    <form action="2.1.Equipos_Actualizar.php" method="post">

                                        <div class="row mb-3">
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="servicetag" name="servicetag" type="text" placeholder="Ingresa el ServiceTag." value="<?php echo $servicetag; ?>">
                                                    <label for="servicetag">ServiceTag</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="nombre" name="nombre" type="text" placeholder="Ingresa el nombre." value="<?php echo $nombre; ?>">
                                                    <label for="nomina">Nombre</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="modelo" name="modelo" type="text" placeholder="Ingresa el modelo." value="<?php echo $modelo; ?>">
                                                    <label for="modelo">Modelo</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" id="tipo" name="tipo">
                                                        <option value="">Selecciona una opcion:</option>
                                                        <option value="LAPTOP" <?php if ($tipo == "LAPTOP") echo "selected"; ?>>Laptop</option>
                                                        <option value="PC" <?php if ($tipo == "PC") echo "selected"; ?>>Escritorio PC</option>
                                                    </select>
                                                    <label for="tipo">Tipo</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mb-3">

                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="marca" name="marca" type="text" placeholder="Ingresa la Marca." value="<?php echo $marca; ?>">
                                                    <label for="marca">Marca</label>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="dominio" name="dominio" type="text" placeholder="Ingresa el Dominio." value="<?php echo $dominio; ?>">
                                                    <label for="domino">Dominio</label>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="activo_fijo" name="activo_fijo" type="text" placeholder="Ingresa el Activo fijo." value="<?php echo $activo_fijo; ?>">
                                                    <label for="activo_fijo">Activo Fijo</label>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" id="estado" name="estado">
                                                        <option value="">Selecciona una opcion:</option>
                                                        <option value="EXCELENTE" <?php if ($estado == "EXCELENTE") echo "selected"; ?>>Excelente</option>
                                                        <option value="BUENO" <?php if ($estado == "BUENO") echo "selected"; ?>>Bueno</option>
                                                        <option value="REGULAR" <?php if ($estado == "REGULAR") echo "selected"; ?>>Regular</option>
                                                        <option value="DAÑADO" <?php if ($estado == "DAÑADO") echo "selected"; ?>>Dañado</option>
                                                        <option value="INSERVIBLE" <?php if ($estado == "INSERVIBLE") echo "selected"; ?>>Inservible</option>
                                                    </select>
                                                    <label for="estado">Estado del equipo</label>
                                                </div>
                                            </div>

                                        </div>


                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" type="date" id="ini_garantia" name="ini_garantia" placeholder="Selecciona una fecha." value="<?php echo $ini_garantia; ?>">
                                                    <label for="ini_fecha">Inicio de garantía</label>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" type="date" id="fin_garantia" name="fin_garantia" placeholder="Selecciona una fecha." value="<?php echo $fin_garantia; ?>">
                                                    <label for="fin_fecha">Fin de garantía</label>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" type="date" id="fecha_adquisicion" name="fecha_adquisicion" placeholder="Selecciona una fecha." value="<?php echo $fecha_adquisicion; ?>">
                                                    <label for="fecha_adquisicion">Fecha de adquisición</label>
                                                </div>
                                            </div>
                                        </div>




                                        <div class="row mb-3">

                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="so" name="so" type="text" placeholder="Ingresa la verion del SO." value="<?php echo $so; ?>
                                                    <label for=" so">Sistema Operativo</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="procesador" name="procesador" type="text" placeholder="Ingresa la version del Procesador." value="<?php echo $procesador; ?>
                                                    <label for=" procesador">Procesador</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="version_office" name="version_office" type="text" placeholder="Ingresa la version de Office." value="<?php echo $version_office; ?>
                                                    <label for=" version_office">Version de Office</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="no_office" name="no_office" type="text" placeholder="Ingresa el numero de licencia de Office." value="<?php echo $no_office; ?>
                                                    <label for=" no_office">Licencia de Office</label>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="row mb-3">

                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="rom" name="rom" type="text" placeholder="Ingresa la cantidad de memoria ROM." value="<?php echo $rom; ?>
                                                    <label for=" rom">Memoria ROM</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="ram" name="ram" type="text" placeholder="Ingresa la cantidad de memoria RAM." value="<?php echo $ram; ?>
                                                    <label for=" rom">Memoria RAM</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="mac_lan" name="mac_lan" type="text" placeholder="Ingresa la direccion LAN." value="<?php echo $mac_lan; ?>
                                                    <label for=" mac_lan">MAC LAN</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="mac_wlan" name="mac_wlan" type="text" placeholder="Ingresa la direccion WLAN." value="<?php echo $mac_wlan; ?>
                                                    <label for=" mac_wlan">MAC WLAN</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mb-3">

                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="direccion_ip" name="direccion_ip" type="text" placeholder="Ingresa la direccion IP." value="<?php echo $direccion_ip; ?>
                                                    <label for=" direccion_ip">Direccion IP</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="teamviewer" name="teamviewer" type="text" placeholder="Ingresa la direccion de Teamviewer." value="<?php echo $teamviewer; ?>
                                                    <label for=" teamviewer">Direccion de TeamViewer</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="anydesk" name="anydesk" type="text" placeholder="Ingresa la direccion de AnyDesk." value="<?php echo $anydesk; ?>
                                                    <label for=" anydesk">Direccion de AnyDesk</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="no_responsiva" name="no_responsiva" type="text" placeholder="Ingresa el numero de Responsiva" value="<?php echo $no_responsiva; ?>
                                                    <label for=" no_responsiva">Numero de responsiva</label>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="row mb-3">


                                            <div class="col-md-8">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" id="usuario_asignado" name="usuario_asignado" value="<?php echo $usuario_asignado; ?>
                                                        <option value="">Selecciona una opcion:</option>
                                                        <?php while ($row = $usuarios->fetch_assoc()) { ?>
                                                            <option value=" <?php echo $row['nomina']; ?>" <?php if ($usuario_asignado == $row['nomina']) echo "selected"; ?>><?php echo $row['nombre']; ?></option>
                                                    <?php } ?>
                                                    </select>
                                                    <label for="usuario_asignado">Asigna un usuario</label>
                                                </div>
                                            </div>

                                        </div>


                                        <div class="mt-3 mb-0">
                                            <div class="d-grid"><input type="submit" class="btn btn-primary btn-block" value="Actualizar datos del equipo"></div>
                                        </div>

                                        <br>

                                        <!-- 

                                        <div class="row mb-3">
                                            <div class="col-md-12 text-center">
                                                <a href="Admin_usuarios.php" class="btn btn-primary">Ir a la página de administración de usuarios</a>
                                            </div>
                                        </div>
                                        -->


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
                                            Accesorios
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
                                                            <th>Equipo Asignado</th>
                                                            <th>Acciones</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $sql = "SELECT nserie, tipo, modelo, marca, estado, comentarios, equipo_asignado FROM accesorios WHERE equipo_asignado = $servicetag";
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
                                                                echo "<td>" . $row["equipo_asignado"] . "</td>";
                                                                echo "<td>";
                                                                echo "<a href='2.2.Accesorios_Editar.php?nserie=" . $row["nserie"] . "' class='btn btn-sm btn-primary'><i class='fa-solid fa-user-pen'></i></a> ";
                                                                echo "<a href='2.2.Accesorios_Eliminar.php?nserie=" . $row["nserie"] . " 'class='btn btn-sm btn-danger' onclick=\"return confirm('¿Estás seguro de eliminar este equipo?');\"><i class='fa-solid fa-trash-can'></i></a>";
                                                                echo "</td>";
                                                                echo "</tr>";
                                                            }
                                                        } else {
                                                            echo "<tr><td colspan='8'>0 resultados</td></tr>";
                                                        }
                                                        ?>
                                                    </tbody>
                                                </table>
                                                <div class="mt-3">
                                                    <?php
                                                    echo "<a href='2.2.Accesorios_Agregar.php?equipo_asignado= " . $servicetag . "' class='btn btn-primary'><strong>Agregar Nuevo Accesorio </strong> <i class='fa-solid fa-headphones'></i></a>";
                                                    ?>
                                                </div>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script src="assets/demo/chart-area-demo.js"></script>
    <script src="assets/demo/chart-bar-demo.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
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