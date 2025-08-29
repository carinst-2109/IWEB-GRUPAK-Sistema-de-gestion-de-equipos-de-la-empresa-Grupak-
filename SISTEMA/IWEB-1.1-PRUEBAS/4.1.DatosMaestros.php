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
                <!--Tabla Plantas-->
                <div class="container-fluid px-4">
                    <main>
                        <div class="container-fluid px-4">
                            <ol class="breadcrumb mb-4">
                                <li class="breadcrumb-item active"></li>
                            </ol>
                            <div class="card mb-4">
                                <div class="card-header">
                                    <i class="fa-solid fa-industry"></i>
                                    Localidades
                                </div>
                                <div class="card-body">
                                    <div class="table-container">
                                        <table id="dataTable">
                                            <thead>
                                                <tr>
                                                    <th>No.</th>
                                                    <th>Nombre de la Localidad</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $sql = "SELECT id, nombre FROM plantas";
                                                $result = $conn->query($sql);
                                                if ($result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {

                                                        echo "<tr>";
                                                        echo "<td>" . $row["id"] . "</td>";
                                                        echo "<td>" . $row["nombre"] . "</td>";
                                                        echo "<td>";
                                                        echo "<a href='4.10.Plantas_Editar.php?id=" . $row["id"] . "' class='btn btn-sm btn-primary' title='Editar dato'><i class='fa-solid fa-pen-to-square'></i></a> ";
                                                        echo "<a href='4.10.Plantas_Eliminar.php?id=" . $row["id"] . "' class='btn btn-sm btn-danger' title='Eliminar dato' onclick=\"return confirm('¿Estás seguro de eliminar esta Version de Procesador?');\"><i class='fa-solid fa-trash-can'></i></a> ";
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
                                            <a href="4.10.Plantas_Agregar.php" class="btn btn-primary"><strong>Agregar
                                                    Nueva Localidad </strong> <i class="fa-solid fa-industry"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </main>
                </div>
            </main>

            <main>
                <!--Tabla Plantas-->
                <div class="container-fluid px-4">
                    <main>
                        <div class="container-fluid px-4">
                            <ol class="breadcrumb mb-4">
                                <li class="breadcrumb-item active"></li>
                            </ol>
                            <div class="card mb-4">
                                <div class="card-header">
                                    <i class="fa-solid fa-computer-mouse"></i>
                                    Accesorios
                                </div>
                                <div class="card-body">
                                    <div class="table-container">
                                        <table id="dataTable">
                                            <thead>
                                                <tr>
                                                    <th>No.</th>
                                                    <th>Tipo de accesorio</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $sql = "SELECT id, nombre FROM accesorios_tipos";
                                                $result = $conn->query($sql);
                                                if ($result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {

                                                        echo "<tr>";
                                                        echo "<td>" . $row["id"] . "</td>";
                                                        echo "<td>" . $row["nombre"] . "</td>";
                                                        echo "<td>";
                                                        echo "<a href='4.11.Accesorios_Editar.php?id=" . $row["id"] . "' class='btn btn-sm btn-primary' title='Editar dato'><i class='fa-solid fa-pen-to-square'></i></a> ";
                                                        echo "<a href='4.11.Accesorios_Eliminar.php?id=" . $row["id"] . "' class='btn btn-sm btn-danger' title='Eliminar dato' onclick=\"return confirm('¿Estás seguro de eliminar esta Version de Procesador?');\"><i class='fa-solid fa-trash-can'></i></a> ";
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
                                            <a href="4.11.Accesorios_Agregar.php"
                                                class="btn btn-primary"><strong>Agregar
                                                    Nuevo Tipo de Accesorio </strong> <i
                                                    class="fa-solid fa-computer-mouse"></i> </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </main>
                </div>
            </main>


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
                                    <i class="fa-solid fa-envelopes-bulk"></i>
                                    Versiones de Office
                                </div>
                                <div class="card-body">
                                    <div class="table-container">
                                        <table id="dataTable">
                                            <thead>
                                                <tr>
                                                    <th>No.</th>
                                                    <th>Version de Office</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $sql = "SELECT id, nombre FROM versionoffice";
                                                $result = $conn->query($sql);
                                                if ($result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {

                                                        echo "<tr>";
                                                        echo "<td>" . $row["id"] . "</td>";
                                                        echo "<td>" . $row["nombre"] . "</td>";
                                                        echo "<td>";
                                                        echo "<a href='4.2.VersionOffice_Editar.php?id=" . $row["id"] . "' class='btn btn-sm btn-primary' title='Editar dato'><i class='fa-solid fa-pen-to-square'></i></a> ";
                                                        echo "<a href='4.2.VersionOffice_Eliminar.php?id=" . $row["id"] . "' class='btn btn-sm btn-danger' title='Eliminar dato' onclick=\"return confirm('¿Estás seguro de eliminar esta Version de Office?');\"><i class='fa-solid fa-trash-can'></i></a> ";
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
                                            <a href="4.2.VersionOffice_Agregar.php"
                                                class="btn btn-primary"><strong>Agregar Nueva Version de Office
                                                </strong> <i class="fa-solid fa-envelopes-bulk"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </main>

                </div>
            </main>


            <main>
                <!--Tabla procesadores-->
                <div class="container-fluid px-4">
                    <main>
                        <div class="container-fluid px-4">
                            <ol class="breadcrumb mb-4">
                                <li class="breadcrumb-item active"></li>
                            </ol>
                            <div class="card mb-4">
                                <div class="card-header">
                                    <i class="fa-solid fa-microchip"></i>
                                    Procesadores
                                </div>
                                <div class="card-body">
                                    <div class="table-container">
                                        <table id="dataTable">
                                            <thead>
                                                <tr>
                                                    <th>No.</th>
                                                    <th>Nombre del Procesador</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $sql = "SELECT id, nombre FROM procesadores";
                                                $result = $conn->query($sql);
                                                if ($result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {

                                                        echo "<tr>";
                                                        echo "<td>" . $row["id"] . "</td>";
                                                        echo "<td>" . $row["nombre"] . "</td>";
                                                        echo "<td>";
                                                        echo "<a href='4.3.Procesadores_Editar.php?id=" . $row["id"] . "' class='btn btn-sm btn-primary' title='Editar dato'><i class='fa-solid fa-pen-to-square'></i></a> ";
                                                        echo "<a href='4.3.Procesadores_Eliminar.php?id=" . $row["id"] . "' class='btn btn-sm btn-danger' title='Eliminar dato' onclick=\"return confirm('¿Estás seguro de eliminar esta Version de Procesador?');\"><i class='fa-solid fa-trash-can'></i></a> ";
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
                                            <a href="4.3.Procesadores_Agregar.php"
                                                class="btn btn-primary"><strong>Agregar Nuevo Procesador </strong> <i
                                                    class="fa-solid fa-microchip"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </main>
                </div>
            </main>



            <main>
                <!--Tabla RAM-->
                <div class="container-fluid px-4">
                    <main>
                        <div class="container-fluid px-4">
                            <ol class="breadcrumb mb-4">
                                <li class="breadcrumb-item active"></li>
                            </ol>
                            <div class="card mb-4">
                                <div class="card-header">
                                    <i class="fa-solid fa-memory"></i>
                                    RAMS
                                </div>
                                <div class="card-body">
                                    <div class="table-container">
                                        <table id="dataTable">
                                            <thead>
                                                <tr>
                                                    <th>No.</th>
                                                    <th>Capacidad</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $sql = "SELECT id, nombre FROM rams";
                                                $result = $conn->query($sql);
                                                if ($result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {

                                                        echo "<tr>";
                                                        echo "<td>" . $row["id"] . "</td>";
                                                        echo "<td>" . $row["nombre"] . "</td>";
                                                        echo "<td>";
                                                        echo "<a href='4.7.RAMS_Editar.php?id=" . $row["id"] . "' class='btn btn-sm btn-primary' title='Editar dato'><i class='fa-solid fa-pen-to-square'></i></a> ";
                                                        echo "<a href='4.7.RAMS_Eliminar.php?id=" . $row["id"] . "' class='btn btn-sm btn-danger' title='Eliminar dato' onclick=\"return confirm('¿Estás seguro de eliminar esta Version de RAM?');\"><i class='fa-solid fa-trash-can'></i></a> ";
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
                                            <a href="4.7.RAMS_Agregar.php" class="btn btn-primary"><strong>Agregar Nuevo
                                                    Tipo de RAM </strong> <i class="fa-solid fa-memory"></i> </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </main>
                </div>
            </main>


            <main>
                <!--Tabla Tipos de equipos-->
                <div class="container-fluid px-4">
                    <main>
                        <div class="container-fluid px-4">
                            <ol class="breadcrumb mb-4">
                                <li class="breadcrumb-item active"></li>
                            </ol>
                            <div class="card mb-4">
                                <div class="card-header">
                                    <i class="fa-solid fa-hard-drive"></i>
                                    Capacidad de Memoria Interna
                                </div>
                                <div class="card-body">
                                    <div class="table-container">
                                        <table id="dataTable">
                                            <thead>
                                                <tr>
                                                    <th>No.</th>
                                                    <th>Capacidad de Memoria Interna</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $sql = "SELECT id, nombre FROM memoria_interna";
                                                $result = $conn->query($sql);
                                                if ($result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {

                                                        echo "<tr>";
                                                        echo "<td>" . $row["id"] . "</td>";
                                                        echo "<td>" . $row["nombre"] . "</td>";
                                                        echo "<td>";
                                                        echo "<a href='4.8.Memoria_Editar.php?id=" . $row["id"] . "' class='btn btn-sm btn-primary' title='Editar dato'><i class='fa-solid fa-pen-to-square'></i></a> ";
                                                        echo "<a href='4.8.Memoria_Eliminar.php?id=" . $row["id"] . "' class='btn btn-sm btn-danger' title='Eliminar dato' onclick=\"return confirm('¿Estás seguro de eliminar esta Capacidad de Memoria Interna?');\"><i class='fa-solid fa-trash-can'></i></a> ";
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
                                            <a href="4.8.Memoria_Agregar.php" class="btn btn-primary"><strong>Agregar
                                                    Nueva Capacidad de Memoria Interna</strong> <i
                                                    class="fa-solid fa-hard-drive"></i> </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </main>

                </div>

            </main>


            <main>
                <!--Tabla Sistemas Operativos-->
                <div class="container-fluid px-4">
                    <main>
                        <div class="container-fluid px-4">
                            <ol class="breadcrumb mb-4">
                                <li class="breadcrumb-item active"></li>
                            </ol>
                            <div class="card mb-4">
                                <div class="card-header">
                                    <i class="fa-brands fa-windows"></i>
                                    Sistemas Operativos
                                </div>
                                <div class="card-body">
                                    <div class="table-container">
                                        <table id="dataTable">
                                            <thead>
                                                <tr>
                                                    <th>No.</th>
                                                    <th>Nombre del Sistema Operativo</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $sql = "SELECT id, nombre FROM sistemasop";
                                                $result = $conn->query($sql);
                                                if ($result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {

                                                        echo "<tr>";
                                                        echo "<td>" . $row["id"] . "</td>";
                                                        echo "<td>" . $row["nombre"] . "</td>";
                                                        echo "<td>";
                                                        echo "<a href='4.4.SistemasOP_Editar.php?id=" . $row["id"] . "' class='btn btn-sm btn-primary' title='Editar dato'><i class='fa-solid fa-pen-to-square'></i></a> ";
                                                        echo "<a href='4.4.SistemasOP_Eliminar.php?id=" . $row["id"] . "' class='btn btn-sm btn-danger' title='Eliminar dato' onclick=\"return confirm('¿Estás seguro de eliminar esta Version de Sistema Operativo?');\"><i class='fa-solid fa-trash-can'></i></a> ";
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
                                            <a href="4.4.SistemasOP_Agregar.php" class="btn btn-primary"><strong>Agregar
                                                    Nuevo Sistema Operativo </strong> <i
                                                    class="fa-brands fa-windows"></i> </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </main>
                </div>
            </main>


            <main>
                <!--Tabla Tipos de equipos-->
                <div class="container-fluid px-4">
                    <main>
                        <div class="container-fluid px-4">
                            <ol class="breadcrumb mb-4">
                                <li class="breadcrumb-item active"></li>
                            </ol>
                            <div class="card mb-4">
                                <div class="card-header">
                                    <i class="fa-solid fa-trash-can"></i>
                                    Motivos de Baja de Equipos
                                </div>
                                <div class="card-body">
                                    <div class="table-container">
                                        <table id="dataTable">
                                            <thead>
                                                <tr>
                                                    <th>No.</th>
                                                    <th>Motivos de Baja</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $sql = "SELECT id, nombre FROM motivo_baja";
                                                $result = $conn->query($sql);
                                                if ($result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {

                                                        echo "<tr>";
                                                        echo "<td>" . $row["id"] . "</td>";
                                                        echo "<td>" . $row["nombre"] . "</td>";
                                                        echo "<td>";
                                                        echo "<a href='4.9.Motivo_Baja_Editar.php?id=" . $row["id"] . "' class='btn btn-sm btn-primary' title='Editar dato'><i class='fa-solid fa-pen-to-square'></i></a> ";
                                                        echo "<a href='4.9.Motivo_Baja_Eliminar.php?id=" . $row["id"] . "' class='btn btn-sm btn-danger' title='Eliminar dato' onclick=\"return confirm('¿Estás seguro de eliminar este Motivo de Baja?');\"><i class='fa-solid fa-trash-can'></i></a> ";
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
                                            <a href="4.9.Motivo_Baja_Agregar.php"
                                                class="btn btn-primary"><strong>Agregar Nuevo Motivo de Baja </strong>
                                                <i class="fa-solid fa-trash-can"></i> </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </main>

                </div>

            </main>

            <main>
                <!--Tabla Tipos de equipos-->
                <div class="container-fluid px-4">
                    <main>
                        <div class="container-fluid px-4">
                            <ol class="breadcrumb mb-4">
                                <li class="breadcrumb-item active"></li>
                            </ol>
                            <div class="card mb-4">
                                <div class="card-header">
                                    <i class="fa-solid fa-computer"></i>
                                    Tipos de equipos
                                </div>
                                <div class="card-body">
                                    <div class="table-container">
                                        <table id="dataTable">
                                            <thead>
                                                <tr>
                                                    <th>No.</th>
                                                    <th>Tipos de equipos</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $sql = "SELECT id, nombre FROM tiposequipos";
                                                $result = $conn->query($sql);
                                                if ($result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {

                                                        echo "<tr>";
                                                        echo "<td>" . $row["id"] . "</td>";
                                                        echo "<td>" . $row["nombre"] . "</td>";
                                                        echo "<td>";
                                                        echo "<a href='4.5.Equipos_Editar.php?id=" . $row["id"] . "' class='btn btn-sm btn-primary' title='Editar dato'><i class='fa-solid fa-pen-to-square'></i></a> ";
                                                        echo "<a href='4.5.Equipos_Eliminar.php?id=" . $row["id"] . "' class='btn btn-sm btn-danger' title='Eliminar dato' onclick=\"return confirm('¿Estás seguro de eliminar este Tipo de Equipo?');\"><i class='fa-solid fa-trash-can'></i></a> ";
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
                                            <a href="4.5.Equipos_Agregar.php" class="btn btn-primary"><strong>Agregar
                                                    Nuevo Tipo de equipo </strong> <i class="fa-solid fa-computer"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </main>

                </div>

            </main>

            <main>

                <!--Tabla Dominios-->
                <div class="container-fluid px-4"><!--APARTADO DE LA TABLAS-->
                    <main>
                        <div class="container-fluid px-4">
                            <ol class="breadcrumb mb-4">
                                <li class="breadcrumb-item active"></li>
                            </ol>
                            <div class="card mb-4">
                                <div class="card-header">
                                <i class="fa-solid fa-globe"></i>
                                    Dominios
                                </div>
                                <div class="card-body">
                                    <div class="table-container">
                                        <table id="dataTable">
                                            <thead>
                                                <tr>
                                                    <th>No.</th>
                                                    <th>Dominio</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $sql = "SELECT id, nombre FROM dominios";
                                                $result = $conn->query($sql);
                                                if ($result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {

                                                        echo "<tr>";
                                                        echo "<td>" . $row["id"] . "</td>";
                                                        echo "<td>" . $row["nombre"] . "</td>";
                                                        echo "<td>";
                                                        echo "<a href='4.14.Dominios_Editar.php?id=" . $row["id"] . "' class='btn btn-sm btn-primary' title='Editar dato'><i class='fa-solid fa-pen-to-square'></i></a> ";
                                                        echo "<a href='4.14.Dominios_Eliminar.php?id=" . $row["id"] . "' class='btn btn-sm btn-danger' title='Eliminar dato' onclick=\"return confirm('¿Estás seguro de eliminar este Dominio?');\"><i class='fa-solid fa-trash-can'></i></a> ";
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
                                            <a href="4.14.Dominios_Agregar.php"
                                                class="btn btn-primary"><strong>Agregar Nuevo Dominio
                                                </strong> <i class="fa-solid fa-globe"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </main>

                </div>
            </main>



            <main>
                <!--Tabla Numero de control de documentos-->
                <div class="container-fluid px-4">
                    <main>
                        <div class="container-fluid px-4">
                            <ol class="breadcrumb mb-4">
                                <li class="breadcrumb-item active"></li>
                            </ol>
                            <div class="card mb-4">
                                <div class="card-header">
                                    <i class="fa-solid fa-file-shield"></i>
                                    Numeros de control en Responsivas
                                </div>
                                <div class="card-body">
                                    <div class="table-container">
                                        <table id="dataTable">
                                            <thead>
                                                <tr>
                                                    <th>No.</th>
                                                    <th>Encabezado</th>
                                                    <th>Pie de pagina</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $sql = "SELECT id, encabezado, piepagina, texto FROM documentosnc";
                                                $result = $conn->query($sql);
                                                if ($result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {

                                                        echo "<tr>";
                                                        echo "<td>" . $row["id"] . "</td>";
                                                        echo "<td>" . $row["encabezado"] . "</td>";
                                                        echo "<td>" . $row["piepagina"] . "</td>";
                                                        echo "<td>";
                                                        echo "<a href='4.6.Documentos_Editar.php?id=" . $row["id"] . "' class='btn btn-sm btn-primary' title='Editar datos'><i class='fa-solid fa-pen-to-square'></i></a> ";
                                                        echo "</td>";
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

            <main>
                <!--Tabla Numero de control de documentos-->
                <div class="container-fluid px-4">
                    <main>
                        <div class="container-fluid px-4">
                            <ol class="breadcrumb mb-4">
                                <li class="breadcrumb-item active"></li>
                            </ol>
                            <div class="card mb-4">
                                <div class="card-header">
                                    <i class="fa-solid fa-diagram-successor"></i>
                                    Numeros de control en Inventarios
                                </div>
                                <div class="card-body">
                                    <div class="table-container">
                                        <table id="dataTable">
                                            <thead>
                                                <tr>
                                                    <th>No.</th>
                                                    <th>Encabezado</th>
                                                    <th>Pie de pagina</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $sql = "SELECT id, encabezado, pie_pagina FROM inventario_nc";
                                                $result = $conn->query($sql);
                                                if ($result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {

                                                        echo "<tr>";
                                                        echo "<td>" . $row["id"] . "</td>";
                                                        echo "<td>" . $row["encabezado"] . "</td>";
                                                        echo "<td>" . $row["pie_pagina"] . "</td>";
                                                        echo "<td>";
                                                        echo "<a href='4.12.InventarioNC_Editar.php?id=" . $row["id"] . "' class='btn btn-sm btn-primary' title='Editar dato'><i class='fa-solid fa-pen-to-square'></i></a> ";
                                                        echo "</td>";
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

            <main>
                <!--Tabla Numero de control de documentos-->
                <div class="container-fluid px-4">
                    <main>
                        <div class="container-fluid px-4">
                            <ol class="breadcrumb mb-4">
                                <li class="breadcrumb-item active"></li>
                            </ol>
                            <div class="card mb-4">
                                <div class="card-header">
                                    <i class="fa-solid fa-magnifying-glass-arrow-right"></i>
                                    Ultimo numero de Responsiva
                                </div>
                                <div class="card-body">
                                    <div class="table-container">
                                        <table id="dataTable">
                                            <thead>
                                                <tr>
                                                    <th>Servicetag</th>
                                                    <th>Ultimo numero de responsiva</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php

                                                $sql = "SELECT servicetag,numeror FROM equipos WHERE planta = '$planta_origen' ORDER BY fecha_registro DESC LIMIT 1 ";
                                                $result = $conn->query($sql);
                                                if ($result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {

                                                        echo "<tr>";
                                                        echo "<td>" . $row["servicetag"] . "</td>";
                                                        echo "<td>" . $row["numeror"] . "</td>";
                                                        echo "<td>";
                                                        echo "<a href='4.13.NumeroR_Editar.php?id=" . $row["servicetag"] . "' class='btn btn-sm btn-primary' title='Editar dato'><i class='fa-solid fa-pen-to-square'></i></a> ";
                                                        echo "</td>";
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
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
            crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js"
            crossorigin="anonymous"></script>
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