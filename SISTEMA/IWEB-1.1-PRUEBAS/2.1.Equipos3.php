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
        .mb-3 button {
            background-color: #6c757d;
            color: white;
            border: none;
            padding: 10px 20px;
            margin: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .mb-3 button:hover {
            background-color: #5a6268;
        }

        .btn-success {
            background-color: #28a745 !important;
            color: white !important;
        }

        .btn-success:hover {
            background-color: #218838 !important;
        }

        .btn-secondary {
            background-color: #6c757d !important;
            color: white !important;
        }

        .btn-secondary:hover {
            background-color: #5a6268 !important;
        }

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

                                    <div class="mb-3">
                                        <button class="btn btn-secondary" onclick="filtrarTabla('NO_BAJAS')"
                                            data-filtro="NO_BAJAS"><strong>No Bajas</strong></button>
                                        <button class="btn btn-secondary" onclick="filtrarTabla('EN_USO')"
                                            data-filtro="EN_USO"><strong>En Uso</strong></button>
                                        <button class="btn btn-secondary" onclick="filtrarTabla('RESGUARDO_BACKUP')"
                                            data-filtro="RESGUARDO_BACKUP"><strong>Resguardo Backup</strong></button>
                                        <button class="btn btn-secondary" onclick="filtrarTabla('RESGUARDO_RECICLON')"
                                            data-filtro="RESGUARDO_RECICLON"><strong>Resguardo
                                                Reciclón</strong></button>
                                        <button class="btn btn-secondary" onclick="filtrarTabla('BAJA')"
                                            data-filtro="BAJA"><strong>Bajas</strong></button>
                                        <button class="btn btn-success" onclick="filtrarTabla('')"
                                            data-filtro=""><strong>Mostrar Todos</strong></button>
                                    </div>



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
                                                    <th>Status</th>
                                                    <th>Planta</th>
                                                    <th>Localidad</th>
                                                    <th>Usuario Asignado</th>
                                                    <th>Fecha de Registro</th>
                                                    <th>Acciones</th>
                                                    <th>Responsivas</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                if ($rol_usuario == 'SEGURIDAD') {
                                                    $sql = "SELECT servicetag, nombre, modelo, tipo, dominio, ubicacion, activo_fijo,
            ini_garantia, fin_garantia, fecha_adquisicion, marca, so, procesador, version_office,
            no_office, rom, ram, mac_lan, mac_wlan, direccion_ip, teamviewer, anydesk,
            no_responsiva, status_equipo, planta,localidad, usuario_asignado, fecha_registro 
            FROM equipos 
            WHERE planta = '$planta_origen' 
            ORDER BY fecha_registro ASC";
                                                } else {
                                                    $sql = "SELECT servicetag, nombre, modelo, tipo, dominio, ubicacion, activo_fijo,
            ini_garantia, fin_garantia, fecha_adquisicion, marca, so, procesador, version_office,
            no_office, rom, ram, mac_lan, mac_wlan, direccion_ip, teamviewer, anydesk,
            no_responsiva, status_equipo, planta, localidad, usuario_asignado, fecha_registro 
            FROM equipos 
            ORDER BY fecha_registro ASC";
                                                }

                                                $result = $conn->query($sql);
                                                if ($result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {

                                                        echo "<tr>";
                                                        echo "<td>" . htmlspecialchars($row["servicetag"]) . "</td>";
                                                        echo "<td>" . htmlspecialchars($row["nombre"]) . "</td>";
                                                        echo "<td>" . htmlspecialchars($row["modelo"]) . "</td>";
                                                        echo "<td>" . htmlspecialchars($row["tipo"]) . "</td>";
                                                        echo "<td>" . htmlspecialchars($row["dominio"]) . "</td>";
                                                        echo "<td>" . htmlspecialchars($row["ubicacion"]) . "</td>";
                                                        echo "<td>" . htmlspecialchars($row["activo_fijo"]) . "</td>";
                                                        echo "<td>" . htmlspecialchars($row["ini_garantia"]) . "</td>";
                                                        echo "<td>" . htmlspecialchars($row["fin_garantia"]) . "</td>";
                                                        echo "<td>" . htmlspecialchars($row["fecha_adquisicion"]) . "</td>";
                                                        echo "<td>" . htmlspecialchars($row["marca"]) . "</td>";
                                                        echo "<td>" . htmlspecialchars($row["so"]) . "</td>";
                                                        echo "<td>" . htmlspecialchars($row["procesador"]) . "</td>";
                                                        echo "<td>" . htmlspecialchars($row["version_office"]) . "</td>";
                                                        echo "<td>" . htmlspecialchars($row["no_office"]) . "</td>";
                                                        echo "<td>" . htmlspecialchars($row["rom"]) . "</td>";
                                                        echo "<td>" . htmlspecialchars($row["ram"]) . "</td>";
                                                        echo "<td>" . htmlspecialchars($row["mac_lan"]) . "</td>";
                                                        echo "<td>" . htmlspecialchars($row["mac_wlan"]) . "</td>";
                                                        echo "<td>" . htmlspecialchars($row["direccion_ip"]) . "</td>";
                                                        echo "<td>" . htmlspecialchars($row["teamviewer"]) . "</td>";
                                                        echo "<td>" . htmlspecialchars($row["anydesk"]) . "</td>";
                                                        echo "<td>" . htmlspecialchars($row["no_responsiva"]) . "</td>";
                                                        echo "<td>" . htmlspecialchars($row["status_equipo"]) . "</td>";
                                                        echo "<td>" . htmlspecialchars($row["planta"]) . "</td>";
                                                        echo "<td>" . htmlspecialchars($row["localidad"]) . "</td>";
                                                        echo "<td>" . htmlspecialchars($row["usuario_asignado"]) . "</td>";
                                                        echo "<td>" . htmlspecialchars($row["fecha_registro"]) . "</td>";

                                                        echo "<td>";
                                                        echo "<a href='2.1.Equipos_Historial.php?servicetag=" . $row["servicetag"] . "' class='btn btn-sm btn-primary' title='Historial del equipo'><i class='fa-solid fa-book-bookmark'></i></a> ";
                                                        echo "<a href='2.1.Equipos_Visualizar.php?servicetag=" . $row["servicetag"] . "' class='btn btn-sm btn-primary' title='Visualizar datos del equipo'><i class='fa-solid fa-eye'></i></a> ";
                                                        if ($row["planta"] == $planta_origen && $rol_usuario == 'USUARIO TIC' && $nivel_usuario != 'NIVEL 1' && $row["status_equipo"] != 'BAJA') {
                                                            echo "<a href='2.1.Equipos_Editar.php?servicetag=" . $row["servicetag"] . "' class='btn btn-sm btn-primary' title='Editar datos del equipo'><i class='fa-solid fa-pen-to-square'></i></a> ";
                                                        }
                                                        if ($row["planta"] == $planta_origen && $rol_usuario == 'USUARIO TIC' && $nivel_usuario != 'NIVEL 1' && $nivel_usuario != 'NIVEL 2' && $row["status_equipo"] != 'BAJA') {
                                                            echo "<a href='2.1.Equipos_Motivo_Baja.php?servicetag=" . $row["servicetag"] . "' class='btn btn-sm btn-danger' title='Dar de baja el equipo'><i class='fa-solid fa-trash-can'></i></a> ";
                                                        }
                                                        if ($row["planta"] == $planta_origen && $rol_usuario == 'USUARIO TIC' && $nivel_usuario != 'NIVEL 1' && $nivel_usuario != 'NIVEL 2' && $nivel_usuario != 'NIVEL 3' && $row["status_equipo"] == 'BAJA') {
                                                            echo "<a href='2.1.Equipos_Restaurar.php?servicetag=" . $row["servicetag"] . "' class='btn btn-sm btn-danger' title='Restaurar el equipo' onclick=\"return confirm('¿Estás seguro de restaurar este equipo?');\"><i class='fa-solid fa-recycle'></i></a> ";
                                                            echo "<a href='2.1.Equipos_EliminarBD.php?servicetag=" . $row["servicetag"] . "' class='btn btn-sm btn-danger' title='Eliminar de la base de datos' onclick=\"return confirm('¿Estás seguro de elimar el equipo de la base de datos?');\"><i class='fa-solid fa-eraser'></i></a> ";
                                                        }
                                                        echo "</td>";


                                                        if ($row["planta"] == $planta_origen && $rol_usuario == 'USUARIO TIC' && $nivel_usuario != 'NIVEL 1') {
                                                            echo "<td>";
                                                            if ($row["status_equipo"] != 'BAJA' && $row["usuario_asignado"] != '0') {
                                                                echo "<a href='Responsiva.php?servicetag=" . $row["servicetag"] . "' target='_blank' class='btn btn-sm btn-primary' title='Generar formato de responsiva'><i class='fa-solid fa-file-pdf'></i></a> ";
                                                                echo "<a href='2.1.Equipos_Responsivas_Upload.php?servicetag=" . $row["servicetag"] . "' class='btn btn-sm btn-primary' title='Subir responsiva'><i class='fa-solid fa-upload'></i></a> ";
                                                            }
                                                            echo "<a href='2.1.Equipos_Responsivas_View.php?servicetag=" . $row["servicetag"] . "' class='btn btn-sm btn-primary' title='Visualizar responsivas del equipo'><i class='fa-solid fa-eye'></i></a>";
                                                            echo "</td>";
                                                        } else {
                                                            echo "<td>";
                                                            echo "<a href='2.1.Equipos_Responsivas_View.php?servicetag=" . $row["servicetag"] . "' class='btn btn-sm btn-primary' title='Visualizar responsivas del equipo'><i class='fa-solid fa-eye'></i></a>";
                                                            echo "</td>";
                                                        }

                                                        echo "</tr>";
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='30'>No se encontraron resultados.</td></tr>";
                                                }
                                                ?>
                                            </tbody>


                                        </table>
                                        <?php
                                        if ($rol_usuario == 'USUARIO TIC' and $nivel_usuario <> 'NIVEL 1') {
                                            ?>
                                            <div class="mt-3">
                                                <a href="2.1.Equipos_Agregar_Nuevo.php"
                                                    class="btn btn-primary"><strong>Agregar Nuevo Equipo </strong> <i
                                                        class="fa-solid fa-laptop-medical"></i></a>
                                            </div>
                                            <?php
                                        }
                                        ?>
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
        document.addEventListener("DOMContentLoaded", () => {
            const botones = document.querySelectorAll('.mb-3 button');

            // Inicializa todos los botones en gris
            botones.forEach(boton => {
                boton.classList.remove('btn-primary');
                boton.classList.add('btn-secondary');
            });

            // Cambia "Mostrar Todos" a verde inicialmente
            const mostrarTodos = [...botones].find(boton => boton.textContent.trim() === "Mostrar Todos");
            if (mostrarTodos) {
                mostrarTodos.classList.remove('btn-secondary');
                mostrarTodos.classList.add('btn-success');
            }
        });

        function filtrarTabla(filtro) {
            // Filtra las filas de la tabla
            const filas = document.querySelectorAll("#dataTable tbody tr");
            filas.forEach(fila => {
                const status = fila.querySelector("td:nth-child(24)").innerText.trim().toUpperCase();
                fila.style.display = (filtro === '' ||
                    (filtro === 'NO_BAJAS' && status !== 'BAJA') ||
                    (filtro === 'EN_USO' && status === 'EN USO') ||
                    (filtro === 'RESGUARDO_BACKUP' && status === 'RESGUARDO BACKUP') ||
                    (filtro === 'RESGUARDO_RECICLON' && status === 'RESGUARDO RECICLON') ||
                    (filtro === 'BAJA' && status === 'BAJA'))
                    ? '' : 'none';
            });

            // Cambia el color de los botones
            const botones = document.querySelectorAll('.mb-3 button');
            botones.forEach(boton => {
                boton.classList.remove('btn-success');
                boton.classList.add('btn-secondary');
            });

            // Encuentra el botón correspondiente usando data-filtro
            const botonSeleccionado = document.querySelector(`.mb-3 button[data-filtro="${filtro}"]`);
            if (botonSeleccionado) {
                botonSeleccionado.classList.remove('btn-secondary');
                botonSeleccionado.classList.add('btn-success');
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