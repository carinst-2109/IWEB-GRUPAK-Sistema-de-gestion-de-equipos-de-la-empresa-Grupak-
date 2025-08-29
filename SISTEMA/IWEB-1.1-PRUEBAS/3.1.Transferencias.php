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
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css" rel="stylesheet">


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
        }

        th {
            background-color: #f2f2f2;
        }

        /* Ajustes para la columna de acciones */
        td.actions {
            width: 150px;
            text-align: center;
        }

        .btn-sm {
            padding: 5px;
            font-size: 0.875rem;
        }

        .btn-group {
            display: flex;
            gap: 5px;
            justify-content: center;
            align-items: center;
        }

        /* Estilo para la fila seleccionada */
        .fila-seleccionada {
            background-color: #f8d7da !important;
            /* Rojo claro */
            color: #721c24 !important;
            /* Color de texto oscuro */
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


                <div class="container-fluid px-4"><!--APARTADO DE LA TABLA-->

                    <main>
                        <div class="container-fluid px-4">
                            <ol class="breadcrumb mb-4">
                                <li class="breadcrumb-item active"></li>
                            </ol>
                            <div class="card mb-4">
                                <div class="card-header">
                                    <i class="fa-solid fa-arrow-right-arrow-left"></i>
                                    Transferencias
                                </div>
                                <div class="card-body">
                                    <div class="table-container">
                                        <table id="dataTable">
                                            <thead>
                                                <tr>
                                                    <th>Acciones</th>
                                                    <th>Numero de transferencia</th>
                                                    <th>Nomina de usuario responsable</th>
                                                    <th>Nombre de usuario responsable</th>
                                                    <th>Planta de origen</th>
                                                    <th>Localidad de origen</th>
                                                    <th>Planta receptora</th>
                                                    <th>Localidad receptora</th>
                                                    <th>Equipo enviado</th>
                                                    <th>Nomina del usuario que recibe</th>
                                                    <th>Nombre del usuario que recibe</th>
                                                    <th>Fecha de envio</th>
                                                    <th>Fecha de llegada</th>
                                                    <th>Status transferencia</th>



                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php


                                                if ($rol_usuario == 'SEGURIDAD') {
                                                    $sql = "SELECT ntranferencia, usuario_responsable, nombre_usuario, planta_origen, localidad_origen, planta_enviar, localidad_enviar, equipo_enviar, fecha_tranferencia, fecha_llegada, usuario_recibido, nombre_urecibido, status_transferencia 
                                                    FROM tranferencias 
                                                    WHERE planta_origen = '$planta_origen' OR planta_enviar = '$planta_origen'
                                                    ORDER BY fecha_tranferencia DESC";
                                                } else {
                                                    $sql = "SELECT ntranferencia, usuario_responsable, nombre_usuario, planta_origen, localidad_origen, planta_enviar, localidad_enviar, equipo_enviar, fecha_tranferencia, fecha_llegada, usuario_recibido, nombre_urecibido, status_transferencia 
                                                    FROM tranferencias 
                                                    ORDER BY fecha_tranferencia DESC";
                                                }
                                                $result = $conn->query($sql);
                                                if ($result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {

                                                        echo "<tr>";

                                                        if ($row["planta_enviar"] == $planta_origen and $row["fecha_llegada"] == '' and $rol_usuario == 'USUARIO TIC' and $nivel_usuario <> 'NIVEL 1') {
                                                            echo "<td>";
                                                            if ($row["planta_enviar"] == $planta_origen and $row["fecha_llegada"] == '' and $rol_usuario == 'USUARIO TIC' and $nivel_usuario <> 'NIVEL 1' and $nivel_usuario <> 'NIVEL 2') {
                                                                echo "<a href='3.1.Transferencia_Validacion.php?ntranferencia=" . $row["ntranferencia"] . "' class='btn btn-sm btn-primary' title='Validar llegada del equipo'><i class='fa-solid fa-plane-circle-check'></i></a> ";
                                                            }
                                                            echo "<a href='3.1.Transferencia_Vizualizar.php?ntranferencia=" . $row["ntranferencia"] . "' class='btn btn-sm btn-primary' title='Visualizar detalles de la transferencia'><i class='fa-solid fa-eye'></i></a> ";
                                                            if ($row["planta_enviar"] == $planta_origen and $row["fecha_llegada"] == '' and $rol_usuario == 'USUARIO TIC' and $nivel_usuario <> 'NIVEL 1' and $nivel_usuario <> 'NIVEL 2') {
                                                                echo "<a href='3.1.Transferencia_Cancelar.php?ntranferencia=" . $row["ntranferencia"] . "' class='btn btn-sm btn-danger' title='Cancelar la transferencia' onclick=\"return confirm('¿Estás seguro de cancelar la transferencia? El equipo volverá a su planta de origen.');\"><i class='fa-solid fa-plane-slash'></i></a>";
                                                            }
                                                            echo "</td>";
                                                        } else {
                                                            echo "<td>";
                                                            echo "<a href='3.1.Transferencia_Vizualizar.php?ntranferencia=" . $row["ntranferencia"] . "' class='btn btn-sm btn-primary' title='Visualizar detalles de la transferencia'><i class='fa-solid fa-eye'></i></a> ";
                                                            echo "</td>";
                                                        }


                                                        echo "<td>" . $row["ntranferencia"] . "</td>";
                                                        echo "<td>" . $row["usuario_responsable"] . "</td>";
                                                        echo "<td>" . $row["nombre_usuario"] . "</td>";
                                                        echo "<td>" . $row["planta_origen"] . "</td>";
                                                        echo "<td>" . $row["localidad_origen"] . "</td>";
                                                        echo "<td>" . $row["planta_enviar"] . "</td>";
                                                        echo "<td>" . $row["localidad_enviar"] . "</td>";
                                                        echo "<td>" . $row["equipo_enviar"] . "</td>";
                                                        echo "<td>" . $row["usuario_recibido"] . "</td>";
                                                        echo "<td>" . $row["nombre_urecibido"] . "</td>";
                                                        echo "<td>" . $row["fecha_tranferencia"] . "</td>";
                                                        echo "<td>" . $row["fecha_llegada"] . "</td>";
                                                        echo "<td>" . $row["status_transferencia"] . "</td>";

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

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const filas = document.querySelectorAll("#dataTable tbody tr");

            filas.forEach(fila => {
                fila.addEventListener("click", function () {
                    // Quitar el sombreado de todas las filas
                    filas.forEach(f => f.classList.remove("fila-seleccionada"));

                    // Agregar clase a la fila seleccionada
                    this.classList.add("fila-seleccionada");
                });
            });
        });
    </script>

</body>

</html>