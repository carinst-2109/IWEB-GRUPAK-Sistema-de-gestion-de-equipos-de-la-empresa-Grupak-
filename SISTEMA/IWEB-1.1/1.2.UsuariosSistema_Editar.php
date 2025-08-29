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

$id = $_GET['nomina'];

$sql = "SELECT nomina, correo,  nombre,puesto,direccion,area,status1,planta FROM usuarios WHERE nomina = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$nomina = $row['nomina'];
$correo = $row['correo'];

$nombre = $row['nombre'];
$puesto = $row['puesto'];
$direccion = $row['direccion'];
$area = $row['area'];
$status1 = $row['status1'];
$planta = $row['planta'];

$plantas_seleccionar = $conn->query("SELECT nombre FROM plantas");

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

        .btn-visibility {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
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
        <a class="navbar-brand ps-3" href="inicio"><img src="img/Logo Grupak blanco.png" alt="Logo de la empresa"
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
                        <a class="nav-link" href="<?php echo $alta_equipo ? 'equipos/nuevo' : '#'; ?>" onclick="<?php if (!$alta_equipo) {
                                   echo "alert('No puedes acceder a este apartado del sistema, necesitas más nivel para acceder.'); return false;";
                               } ?>">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-database"></i></div> Dar de alta equipo
                        </a>
                        <a class="nav-link" href="equipos/visualizar">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-laptop"></i></i></div> Visualizar
                            equipos
                        </a>

                        <div class="sb-sidenav-menu-heading">Transferencias</div>
                        <a class="nav-link" href="transferencias/visualizar">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-arrow-right-arrow-left"></i></div>
                            Visualizar transferencias
                        </a>

                        <?php
                        // Verifica si el usuario tiene permiso
                        $acceso_Transferencia = ($rol_usuario == 'USUARIO TIC' && ($nivel_usuario == 'NIVEL 4' || $nivel_usuario == 'NIVEL 3'));
                        ?>

                        <a class="nav-link"
                            href="<?php echo $acceso_Transferencia ? 'transferencias/realizar' : '#'; ?>" onclick="<?php if (!$acceso_Transferencia) {
                                       echo "alert('No puedes acceder a este apartado del sistema, necesitas más nivel para acceder.'); return false;";
                                   } ?>">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-truck-arrow-right"></i></div> Realizar
                            transferencia
                        </a>

                        <div class="sb-sidenav-menu-heading">Usuarios</div>
                        <a class="nav-link" href="usuarios/comunes">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-user-gear"></i></div> Usuarios del
                            Sistema
                        </a>
                        <a class="nav-link" href="usuarios/sistema">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-users-rectangle"></i></div> Usuarios
                            Empleados
                        </a>

                        <div class="sb-sidenav-menu-heading">Datos maestros</div>
                        <?php
                        // Verifica si el usuario tiene permiso
                        $acceso_datosM = ($rol_usuario == 'USUARIO TIC' && $nivel_usuario == 'NIVEL 4');
                        ?>

                        <a class="nav-link" href="<?php echo $acceso_datosM ? 'datos-maestros' : '#'; ?>" onclick="<?php if (!$acceso_datosM) {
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
                        <div class="col-lg-7">

                            <div class="card shadow-lg border-0 rounded-lg mt-5">
                                <div class="card-header">
                                    <h3 class="text-center font-weight-light my-4"><strong>Actualizar Usuario
                                        </strong><i class="fa-solid fa-user-pen"></i></h3>
                                </div>
                                <div class="card-body">



                                    <form action="1.2.UsuariosSistema_Actualizar.php" method="post">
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
                                                        placeholder="Ingresa el nombre." value="<?php echo $nombre; ?>">
                                                    <label for="nombre">Nombre</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-12">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="correo" name="correo" type="email"
                                                        placeholder="Ingresa el correo." value="<?php echo $correo; ?>">
                                                    <label for="correo">Correo electronico</label>
                                                </div>
                                            </div>
                                            
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="puesto" name="puesto" type="text"
                                                        placeholder="Ingresa el puesto." value="<?php echo $puesto; ?>">
                                                    <label for="puesto">Puesto</label>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" id="direccion" name="direccion">
                                                        <option value="">Selecciona una opcion:</option>
                                                        <option value="SUBDIRECCION GENERAL" <?php if ($direccion == "SUBDIRECCION GENERAL")
                                                            echo "selected"; ?>>
                                                            SUBDIRECCION GENERAL</option>
                                                        <option value="DIRECCION COMERCIAL PAPEL" <?php if ($direccion == "DIRECCION COMERCIAL PAPEL")
                                                            echo "selected"; ?>>DIRECCION COMERCIAL PAPEL</option>
                                                        <option value="DIRECCION COMERCIAL CORRUGADO" <?php if ($direccion == "DIRECCION COMERCIAL CORRUGADO")
                                                            echo "selected"; ?>>DIRECCION COMERCIAL CORRUGADO</option>
                                                        <option value="DIRECCION OPERACIONES PAPEL" <?php if ($direccion == "DIRECCION OPERACIONES PAPEL")
                                                            echo "selected"; ?>>DIRECCION OPERACIONES PAPEL</option>
                                                        <option value="DIRECCION ADMINISTRACION Y FINANZAS" <?php if ($direccion == "DIRECCION ADMINISTRACION Y FINANZAS")
                                                            echo "selected"; ?>>DIRECCION ADMINISTRACION Y FINANZAS</option>
                                                        <option
                                                            value="DIRECCION TECNOLOGIAS DE LA INFORMACION Y COMUNICACIONES"
                                                            <?php if ($direccion == "DIRECCION TECNOLOGIAS DE LA INFORMACION Y COMUNICACIONES")
                                                                echo "selected"; ?>>DIRECCION
                                                            TECNOLOGIAS DE LA INFORMACION Y COMUNICACIONES</option>
                                                        <option value="DIRECCION RELACIONES INDUSTRIALES" <?php if ($direccion == "DIRECCION RELACIONES INDUSTRIALES")
                                                            echo "selected"; ?>>DIRECCION RELACIONES INDUSTRIALES</option>
                                                        <option
                                                            value="DIRECCION DE ASEGURAMIENTO DE CALIDAD Y SUSTENTABILIDAD"
                                                            <?php if ($direccion == "DIRECCION DE ASEGURAMIENTO DE CALIDAD Y SUSTENTABILIDAD")
                                                                echo "selected"; ?>>DIRECCION DE
                                                            ASEGURAMIENTO DE CALIDAD Y SUSTENTABILIDAD</option>
                                                        <option value="GERENCIA DE INVESTIGACION Y DESARROLLO" <?php if ($direccion == "GERENCIA DE INVESTIGACION Y DESARROLLO")
                                                            echo "selected"; ?>>GERENCIA DE INVESTIGACION Y DESARROLLO
                                                        </option>
                                                        <option value="GERENCIA DE ABASTECIMIENTOS FIBROSOS" <?php if ($direccion == "GERENCIA DE ABASTECIMIENTOS FIBROSOS")
                                                            echo "selected"; ?>>GERENCIA DE ABASTECIMIENTOS FIBROSOS</option>
                                                        <option value="GERENCIA DE PLANEACION FINANCIERA" <?php if ($direccion == "GERENCIA DE PLANEACION FINANCIERA")
                                                            echo "selected"; ?>>GERENCIA DE PLANEACION FINANCIERA</option>
                                                        <option value="SUPERINTENDENCIA DE AUDITORIA" <?php if ($direccion == "SUPERINTENDENCIA DE AUDITORIA")
                                                            echo "selected"; ?>>SUPERINTENDENCIA DE AUDITORIA</option>
                                                    </select>
                                                    <label for="direccion">Direccion</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="area" name="area" type="text"
                                                        placeholder="Ingresa el area." value="<?php echo $area; ?>">
                                                    <label for="area">Area</label>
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



                                        <div class="btn-container">
                                            <div class="d-grid"><input type="submit" class="btn btn-primary btn-block"
                                                    value="Actualizar Usuario"></div>
                                            <button type="button" class="btn btn-secondary"
                                                onclick="window.location.href='1.2.UsuariosSistema.php'">Regresar</button>
                                        </div>
                                    </form>




                                </div>
                            </div>
                            <br>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
        crossorigin="anonymous"></script>

    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById("contraseña");
            const toggleIcon = document.getElementById("togglePassword");
            const isPasswordVisible = passwordInput.type === "password";
            passwordInput.type = isPasswordVisible ? "text" : "password";
            toggleIcon.classList.toggle("fa-eye-slash", isPasswordVisible);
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