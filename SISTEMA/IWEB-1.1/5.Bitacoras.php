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
    $username = $_SESSION['username'];
} else {
    echo "No se encontró ningún nombre de usuario en la sesión.";
    exit;
}

$stmt = $conn->prepare("SELECT planta, rol, nivel, nombre FROM usuarios_sistema WHERE correo = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $planta_origen = $row['planta'];
    $rol_usuario = $row['rol'];
    $nivel_usuario = $row['nivel'];
    $nombre_usuario = $row['nombre'];
} else {
    echo "No se encontraron datos para el usuario especificado.";
    exit;
}
$stmt->close();

$plantas_seleccionar = $conn->query("SELECT nombre FROM plantas");

$filters = [];
$values = [];

// Procesar los filtros
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!empty($_GET['historiales_equipos'])) {
        $filters[] = "historiales_equipos LIKE ?";
        $values[] = "%" . $_GET['historiales_equipos'] . "%";
    }
    if (!empty($_GET['fecha_inicio']) && !empty($_GET['fecha_fin'])) {
        $filters[] = "fecha_actividad BETWEEN ? AND ?";
        $values[] = $_GET['fecha_inicio'];
        $values[] = $_GET['fecha_fin'];
    } elseif (!empty($_GET['fecha_inicio'])) {
        $filters[] = "fecha_actividad = ?";
        $values[] = $_GET['fecha_inicio'];
    }
    if (!empty($_GET['tabla_afectada'])) {
        $filters[] = "tabla_afectada = ?";
        $values[] = $_GET['tabla_afectada'];
    }
    if (!empty($_GET['localidad'])) {
        $filters[] = "localidad = ?";
        $values[] = htmlspecialchars($_GET['localidad']);
    }

    if (!empty($_GET['planta'])) {
        $filters[] = "planta = ?";
        $values[] = htmlspecialchars($_GET['planta']);
    }
    if (!empty($_GET['tipo'])) {
        $filters[] = "tipo = ?";
        $values[] = $_GET['tipo'];
    }
}

$sql = "SELECT historiales_equipos, no_responsiva, activo_fijo, usuario_nombre, actividad, fecha_actividad,localidad, planta, tipo, tabla_afectada
        FROM vista_bitacora 
        WHERE tipo IN ('ALTA', 'BAJA', 'USUARIO ASIGNADO', 'TRANSFERENCIA CANCELADA', 'TRANSFERIDO', 'TRANSFERENCIA VALIDADA', 'RESTAURACION')";

if (count($filters) > 0) {
    // Añade los filtros dinámicos a la consulta
    $sql .= " AND " . implode(" AND ", $filters);
}

// Añade el ORDER BY después de todos los filtros
$sql .= " ORDER BY fecha_actividad DESC";

$stmt = $conn->prepare($sql);

// Validar si hay valores para bind_param
if (count($values) > 0) {
    // Usar bind_param solo si hay valores
    $stmt->bind_param(str_repeat("s", count($values)), ...$values);
}

$stmt->execute();
$result = $stmt->get_result();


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
    </style>


</head>

<body class="sb-nav-fixed">


    <script>
        // Pasar el dato PHP a JavaScript e imprimirlo en la consola
        var miDato = "<?php echo $planta_origen; ?>";
        console.log(miDato);
    </script>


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

                <!--Tabla version de office-->
                <div class="container-fluid px-4"><!--APARTADO DE LA TABLAS-->
                    <main>
                        <div class="container-fluid px-4">
                            <ol class="breadcrumb mb-4">
                                <li class="breadcrumb-item active"></li>
                            </ol>
                            <div class="card mb-4">
                                <div class="card-header">
                                    <i class="fa-solid fa-chart-pie"></i>
                                    Bitacora
                                </div>
                                <div class="card-body">
                                    <!-- Filtros -->
                                    <form method="GET" class="mb-2">
                                        <div class="row g-3">
                                            <!-- Filtro ServiceTag modificado a historiales_equipo -->
                                            <div class="col-md-2">
                                                <label for="historiales_equipo"
                                                    class="form-label"><strong>ServiceTag</strong></label>
                                                <input type="text" class="form-control" name="historiales_equipos"
                                                    id="historiales_equipo"
                                                    value="<?= $_GET['historiales_equipo'] ?? '' ?>">
                                            </div>

                                            <!-- Filtro Fecha -->
                                            <div class="col-md-2">
                                                <label for="fecha_inicio" class="form-label"><strong>Fecha de
                                                        inicio</strong></label>
                                                <input type="date" class="form-control" name="fecha_inicio"
                                                    id="fecha_inicio" value="<?= $_GET['fecha_inicio'] ?? '' ?>">
                                            </div>
                                            <div class="col-md-2">
                                                <label for="fecha_fin" class="form-label"><strong>Fecha final
                                                    </strong></label>
                                                <input type="date" class="form-control" name="fecha_fin" id="fecha_fin"
                                                    value="<?= $_GET['fecha_fin'] ?? '' ?>">
                                            </div>

                                            <!-- Filtro localidad -->
                                            <div class="col-md-2">
                                                <label for="localidad"
                                                    class="form-label"><strong>Localidad</strong></label>
                                                <select class="form-select" id="localidad" name="localidad">
                                                    <option value="">-- TODAS --</option>
                                                    <?php while ($row = $plantas_seleccionar->fetch_assoc()) { ?>
                                                        <option value="<?php echo $row['nombre']; ?>" <?php if ($planta_origen == $row['nombre'])
                                                               echo "selected"; ?>>
                                                            <?php echo $row['nombre']; ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                            </div>

                                            <!-- Filtro Planta -->
                                            <div class="col-md-2">
                                                <label for="planta" class="form-label"><strong>Planta</strong></label>
                                                <select class="form-select" id="planta" name="planta">
                                                    <option value="">Selecciona una opcion:</option>
                                                    <option value="CUERNAVACA">
                                                        CUERNAVACA</option>
                                                    <option value="TOLUCA">TOLUCA</option>
                                                    <option value="CORPORATIVO">
                                                        CORPORATIVO</option>
                                                    <option value="HIDALGO">HIDALGO</option>

                                                    <option value="ABASTECIMIENTOS">ABASTECIMIENTOS</option>
                                                </select>
                                            </div>

                                            <div class="col-md-2">
                                                <label for="tabla_afectada" class="form-label"><strong>Tabla
                                                        afectada</strong></label>
                                                <select name="tabla_afectada" id="tabla_afectada" class="form-select"
                                                    onchange="this.form.submit()">
                                                    <option value="">-- Seleccionar --</option>
                                                    <option value="EQUIPOS" <?= ($_GET['tabla_afectada'] ?? '') === 'EQUIPOS' ? 'selected' : '' ?>>EQUIPOS</option>
                                                    <option value="TRANSFERENCIAS" <?= ($_GET['tabla_afectada'] ?? '') === 'TRANSFERENCIAS' ? 'selected' : '' ?>>TRANSFERENCIAS
                                                    </option>
                                                </select>
                                            </div>

                                            <div class="col-md-2">
                                                <label for="tipo" class="form-label"><strong>Tipo de
                                                        evento</strong></label>
                                                <select name="tipo" id="tipo" class="form-select">
                                                    <option value="">-- Seleccionar --</option>
                                                    <?php
                                                    // Determinar qué opciones mostrar dependiendo de la tabla afectada
                                                    if (($_GET['tabla_afectada'] ?? '') === 'EQUIPOS') {
                                                        $tipos = ["ALTA", "BAJA", "USUARIO ASIGNADO"];
                                                    } elseif (($_GET['tabla_afectada'] ?? '') === 'TRANSFERENCIAS') {
                                                        $tipos = ["TRANSFERIDO", "TRANSFERENCIA CANCELADA", "TRANSFERENCIA VALIDADA"];
                                                    } else {
                                                        $tipos = ["ALTA", "BAJA", "USUARIO ASIGNADO", "TRANSFERIDO", "TRANSFERENCIA CANCELADA", "TRANSFERENCIA VALIDADA"];
                                                    }

                                                    // Generar opciones para el selector tipo
                                                    foreach ($tipos as $tipo) {
                                                        echo "<option value='$tipo' " . (($_GET['tipo'] ?? '') === $tipo ? 'selected' : '') . ">$tipo</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>



                                        </div>
                                        <div class="mt-4">
                                            <button type="submit" class="btn btn-primary"><i
                                                    class="fa-solid fa-filter"></i> Filtrar</button>
                                        </div>
                                    </form>
                                    <br>

                                    <div class="table-container">
                                        <table id="dataTable">
                                            <thead>
                                                <tr>
                                                    <th>ServiceTag</th>
                                                    <th>No. Responsiva</th>
                                                    <th>Activo Fijo</th>
                                                    <th>Usuario Asignado</th>
                                                    <th style="width: 1000px;">Actividad</th>
                                                    <th>Fecha de Actividad</th>
                                                    <th>Localidad</th>
                                                    <th>Planta</th>
                                                    <th>Tipo</th>
                                                    <th>Tabla Afectada</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                if ($result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {
                                                        echo "<tr>
                            <td>{$row['historiales_equipos']}</td>
                             <td>{$row['no_responsiva']}</td>
                              <td>{$row['activo_fijo']}</td>
                              <td>{$row['usuario_nombre']}</td>
                              <td>{$row['actividad']}</td>
                            <td>{$row['fecha_actividad']}</td>
                            <td>{$row['localidad']}</td>
                            <td>{$row['planta']}</td>
                            <td>{$row['tipo']}</td>
                            <td>{$row['tabla_afectada']}</td>
                        </tr>";
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='6'>No se encontraron resultados</td></tr>";
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                        <div class="mt-3">
                                            <a href="exportar_pdf.php?<?= http_build_query($_GET) ?>"
                                                class="btn btn-primary" target="_blank">
                                                <strong>Exportar PDF</strong> <i class="fa-solid fa-file-pdf"></i>
                                            </a>


                                            <a href="exportar_excel.php?servicetag=<?= $_GET['servicetag'] ?? '' ?>&fecha_inicio=<?= $_GET['fecha_inicio'] ?? '' ?>&fecha_fin=<?= $_GET['fecha_fin'] ?? '' ?>&tabla_afectada=<?= $_GET['tabla_afectada'] ?? '' ?>&planta=<?= $_GET['planta'] ?? '' ?>&tipo=<?= $_GET['tipo'] ?? '' ?>"
                                                class="btn btn-primary">
                                                <strong>Exportar Excel</strong> <i class="fa-solid fa-file-excel"></i>
                                            </a>

                                        </div>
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

</body>

</html>