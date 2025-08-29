<?php
session_start();
include 'conexion.php';


// Verificar si hay una sesión activa
if (isset($_SESSION['username'])) {
    $username = $_SESSION['username']; // Obtener el valor de $username de la sesión
} else {
    echo "No se encontró ningún nombre de usuario en la sesión.";
    exit; // Detener la ejecución si no hay sesión
}

// Usar una consulta preparada para evitar inyección SQL
$stmt = $conn->prepare("SELECT planta, rol, nivel FROM usuarios_sistema WHERE correo = ?");
$stmt->bind_param("s", $username); // "s" indica que es un string
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Obtener la fila completa de resultados
    $row = $result->fetch_assoc();
    $planta_origen = $row['planta'];
    $rol_usuario = $row['rol'];
    $nivel_usuario = $row['nivel'];
} else {
    echo "No se encontraron datos para el usuario especificado.";
    exit; // Detener la ejecución si no hay resultados
}

$stmt->close();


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

                        <?php
                        // Verifica si el usuario tiene permiso
                        $acceso_Transferencia = ($rol_usuario == 'USUARIO TIC' && ($nivel_usuario == 'NIVEL 4' || $nivel_usuario == 'NIVEL 3'));
                        ?>

                        <a class="nav-link" href="<?php echo $acceso_Transferencia ? '3.1.Transferencia.php' : '#'; ?>"
                            onclick="<?php if (!$acceso_Transferencia) {
                                            echo "alert('No puedes acceder a este apartado del sistema, necesitas más nivel para acceder.'); return false;";
                                        } ?>">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-truck-arrow-right"></i></div> Realizar transferencia
                        </a>

                        <div class="sb-sidenav-menu-heading">Usuarios</div>
                        <a class="nav-link" href="1.1.UsuariosComunes.php">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-user-gear"></i></div> Usuarios del Sistema
                        </a>
                        <a class="nav-link" href="1.2.UsuariosSistema.php">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-users-rectangle"></i></div> Usuarios Empleados
                        </a>


                        <div class="sb-sidenav-menu-heading">Datos maestros</div>
                        <?php
                        // Verifica si el usuario tiene permiso
                        $acceso_datosM = ($rol_usuario == 'USUARIO TIC' && $nivel_usuario == 'NIVEL 4');
                        ?>

                        <a class="nav-link" href="<?php echo $acceso_datosM  ? '4.1.DatosMaestros.php' : '#'; ?>"
                            onclick="<?php if (!$acceso_datosM) {
                                            echo "alert('No puedes acceder a este apartado del sistema, necesitas más nivel para acceder.'); return false;";
                                        } ?>">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-database"></i></div> Edición de datos
                        </a>

                    </div>
                </div>

            </nav>
        </div>
        <div id="layoutSidenav_content">
            <main>


                <div class="container-fluid px-4"><!--APARTADO DE LA TABLA-->

                    <main>
                        <div class="container-fluid px-4">
                            <ol class="breadcrumb mb-4">
                                <li class="breadcrumb-item active"></li>
                            </ol>
                            <div class="card mb-4">
                                <div class="card-header">
                                    <i class="fa-solid fa-computer"></i>
                                    Equipos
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
                                                    <th>Estado</th>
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
                                                    <th>Status</th>
                                                    <th>Planta</th>
                                                    <th>Usuario Asignado</th>
                                                    <th>Acciones</th>
                                                    <th>Responsiva</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                if ($rol_usuario == 'SEGURIDAD') {
                                                    $sql = "SELECT servicetag, nombre, modelo, tipo, dominio, estado, activo_fijo,
                                                    ini_garantia, fin_garantia, fecha_adquisicion, marca, so, procesador, version_office,
                                                    no_office, rom, ram, mac_lan, mac_wlan, direccion_ip,teamviewer, anydesk,
                                                    no_responsiva,status_equipo, planta, usuario_asignado FROM equipos WHERE status_equipo <> 'BAJA' AND planta ='$planta_origen'";
                                                } else {
                                                    $sql = "SELECT servicetag, nombre, modelo, tipo, dominio, estado, activo_fijo,
                                                    ini_garantia, fin_garantia, fecha_adquisicion, marca, so, procesador, version_office,
                                                    no_office, rom, ram, mac_lan, mac_wlan, direccion_ip,teamviewer, anydesk,
                                                    no_responsiva,status_equipo, planta, usuario_asignado FROM equipos WHERE status_equipo <> 'BAJA'";
                                                }

                                                $result = $conn->query($sql);
                                                if ($result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {

                                                        echo "<tr>";
                                                        echo "<td>" . $row["servicetag"] . "</td>";
                                                        echo "<td>" . $row["nombre"] . "</td>";
                                                        echo "<td>" . $row["modelo"] . "</td>";
                                                        echo "<td>" . $row["tipo"] . "</td>";
                                                        echo "<td>" . $row["dominio"] . "</td>";
                                                        echo "<td>" . $row["estado"] . "</td>";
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
                                                        echo "<td>" . $row["status_equipo"] . "</td>";
                                                        echo "<td>" . $row["planta"] . "</td>";
                                                        echo "<td>" . $row["usuario_asignado"] . "</td>";
                                                        if ($row["planta"] == $planta_origen and $rol_usuario == 'USUARIO TIC' and $nivel_usuario <> 'NIVEL 1') {
                                                            echo "<td>";
                                                            echo "<a href='2.1.Equipos_Editar.php?servicetag=" . $row["servicetag"] . "' class='btn btn-sm btn-primary'><i class='fa-solid fa-user-pen'></i></a> ";
                                                            echo "<a href='2.1.Equipos_Eliminar.php?servicetag=" . $row["servicetag"] . "' class='btn btn-sm btn-danger' onclick=\"return confirm('¿Estás seguro de dar de baja este equipo?, recuerda que puedes volver a agregarlo.');\"><i class='fa-solid fa-trash-can'></i></a> ";
                                                            echo "<a href='2.1.Equipos_Historial.php?servicetag=" . $row["servicetag"] . "' class='btn btn-sm btn-primary'><i class='fa-solid fa-book-bookmark'></i></a> ";
                                                            echo "<a href='2.1.Equipos_Visualizar.php?servicetag=" . $row["servicetag"] . "' class='btn btn-sm btn-primary'><i class='fa-solid fa-eye'></i></a> ";
                                                            echo "<a href='Responsiva.php?servicetag=" . $row["servicetag"] . "' target='_blank' class='btn btn-sm btn-primary'><i class='fa-solid fa-file-pdf'></i></a>";

                                                            echo "</td>";
                                                        } else {
                                                            echo "<td>";
                                                            echo "<a href='2.1.Equipos_Historial.php?servicetag=" . $row["servicetag"] . "' class='btn btn-sm btn-primary'><i class='fa-solid fa-book-bookmark'></i></a> ";
                                                            echo "<a href='2.1.Equipos_Visualizar.php?servicetag=" . $row["servicetag"] . "' class='btn btn-sm btn-primary'><i class='fa-solid fa-eye'></i></a> ";
                                                            echo "</td>";
                                                        }
                                                        if ($row["planta"] == $planta_origen and $rol_usuario == 'USUARIO TIC' and $nivel_usuario <> 'NIVEL 1') {
                                                            echo "<td>";
                                                            echo "<button type='button' class='btn btn-primary btn-sm' style='width: 50%;' data-toggle='modal' data-target='#agregar'><i class='fa fa-cloud-upload' aria-hidden='true'></i></button>";

                                                            echo "</td>";
                                                        } else {
                                                            echo "<td>";
                                                            echo "<a href='2.1.Equipos_Historial.php?servicetag=" . $row["servicetag"] . "' class='btn btn-sm btn-primary'><i class='fa-solid fa-book-bookmark'></i></a> ";
                                                            echo "<a href='2.1.Equipos_Visualizar.php?servicetag=" . $row["servicetag"] . "' class='btn btn-sm btn-primary'><i class='fa-solid fa-eye'></i></a> ";
                                                            echo "</td>";
                                                        }
                                                        echo "</tr>";
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='8'>0 resultados</td></tr>";
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                        <div class="mt-3">
                                            <a href="2.1.Equipos_Agregar.php" class="btn btn-primary"><strong>Agregar Nuevo Equipo </strong> <i class="fa-solid fa-laptop-medical"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>




                        <div class="modal fade" id="agregar" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary text-white">
                                        <h3 class="modal-title" id="exampleModalLabel">Agregar registro</h3>
                                        <button type="button" class="btn btn-primary" data-dismiss="modal">
                                            <i class="fa fa-times" aria-hidden="true"></i></button>
                                    </div>
                                    <div class="modal-body">

                                        <form action="../includes/upload.php" method="POST" enctype="multipart/form-data">

                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <div class="mb-3">
                                                        <label for="nombre" class="form-label">Usuario</label>
                                                        <input type="text" id="nombre" name="nombre" class="form-control" required>

                                                    </div>
                                                </div>


                                                <div class="col-sm-6">
                                                    <div class="mb-3">
                                                        <label for="nombre" class="form-label">Apellido</label>
                                                        <input type="text" id="apellido" name="apellido" class="form-control" required>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-12">
                                                <label for="yourPassword" class="form-label">Descripcion</label>
                                                <input type="text" name="descripcion" id="descripcion" class="form-control" required>

                                            </div>



                                            <div class="col-12">
                                                <label for="yourPassword" class="form-label">Archivo (WORD & PDF)</label>
                                                <input type="file" name="archivo" id="archivo" class="form-control" required>

                                            </div>

                                            <br>

                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary" id="register" name="registrar">Guardar</button>
                                                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                                            </div>

                                    </div>

                                    </form>
                                </div>
                            </div>
                        </div>




                    </main>




                </div>


            </main>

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