<?php
session_start();
include 'conexion.php';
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

        .form-container {
            margin: 0 auto;
            padding: 20px;
            max-width: 600px;
            background-color: #f8f9fa;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .btn-visibility {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
        }
    </style>


</head>

<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <!-- Navbar Brand-->
        <a class="navbar-brand ps-3" href="1.PaginaInicio.php"><img src="img/Logo Grupak blanco.png" alt="Logo de la empresa" width="190" height="75"></a>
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
                            <div class="form-container mt-5">
                                <h3 class="text-center"><strong>Agregar Usuario</strong> <i class="fa-solid fa-user-plus"></i></h3>
                                <form action="1.1.UsuariosComunes_Registrar.php" method="post">
                                    <!-- Nombre -->
                                    <div class="form-floating mb-3">
                                        <input class="form-control" id="nombre" name="nombre" type="text" placeholder="Ingresa el nombre" required>
                                        <label for="nombre">Nombre</label>
                                    </div>

                                    <!-- Correo electrónico -->
                                    <div class="form-floating mb-3">
                                        <input class="form-control" id="correo" name="correo" type="email" placeholder="Ingresa el correo" required>
                                        <label for="correo">Correo electrónico</label>
                                    </div>

                                    <!-- Contraseña -->
                                    <div class="form-floating mb-3 position-relative">
                                        <input class="form-control" id="contraseña" name="contraseña" type="password" placeholder="Crea una contraseña" required>
                                        <label for="contraseña">Contraseña</label>
                                        <i class="fa fa-eye btn-visibility" id="togglePassword" onclick="togglePasswordVisibility()"></i>
                                    </div>

                                    <!-- Nómina -->
                                    <div class="form-floating mb-3">
                                        <input class="form-control" id="nomina" name="nomina" type="text" placeholder="Ingresa el número de nómina" required>
                                        <label for="nomina">Nómina</label>
                                    </div>

                                    <!-- Puesto -->
                                    <div class="form-floating mb-3">
                                        <input class="form-control" id="puesto" name="puesto" type="text" placeholder="Ingresa el puesto" required>
                                        <label for="puesto">Puesto</label>
                                    </div>

                                    <!-- Dirección -->
                                    <div class="form-floating mb-3">
                                        <select class="form-select" id="direccion" name="direccion" required>
                                            <option value="">Selecciona una opción:</option>
                                            <option value="SUBDIRECCION GENERAL">SUBDIRECCION GENERAL</option>
                                            <option value="DIRECCION COMERCIAL PAPEL">DIRECCION COMERCIAL PAPEL</option>
                                            <!-- Agrega más opciones según sea necesario -->
                                        </select>
                                        <label for="direccion">Dirección</label>
                                    </div>

                                    <!-- Área -->
                                    <div class="form-floating mb-3">
                                        <input class="form-control" id="area" name="area" type="text" placeholder="Ingresa el área" required>
                                        <label for="area">Área</label>
                                    </div>

                                    <!-- Planta -->
                                    <div class="form-floating mb-3">
                                        <select class="form-select" id="planta" name="planta" required>
                                            <option value="">Selecciona una opción:</option>
                                            <option value="CUERNAVACA">CUERNAVACA</option>
                                            <option value="TOLUCA">TOLUCA</option>
                                            <!-- Agrega más opciones -->
                                        </select>
                                        <label for="planta">Planta</label>
                                    </div>

                                    <!-- Status -->
                                    <div class="form-floating mb-3">
                                        <select class="form-select" id="status1" name="status1">
                                            <option value="ACTIVO">ACTIVO</option>
                                            <option value="BAJA">BAJA</option>
                                        </select>
                                        <label for="status1">Status</label>
                                    </div>

                                    <!-- Rol -->
                                    <div class="form-floating mb-3">
                                        <select class="form-select" id="rol" name="rol">
                                            <option value="1">Usuario TIC</option>
                                            <option value="2">Auditor</option>
                                            <option value="3">Seguridad</option>
                                        </select>
                                        <label for="rol">Rol</label>
                                    </div>

                                    <!-- Nivel -->
                                    <div class="form-floating mb-3">
                                        <select class="form-select" id="nivel" name="nivel">
                                            <option value="1">Nivel 1: Visualizar</option>
                                            <option value="2">Nivel 2: Visualizar y Modificar</option>
                                            <option value="3">Nivel 3: Visualizar, Modificar, Bajas y Transferencias</option>
                                            <option value="4">Nivel 4: Datos Maestros</option>
                                        </select>
                                        <label for="nivel">Nivel</label>
                                    </div>

                                    <!-- Botón de envío -->
                                    <div class="d-grid">
                                        <input type="submit" class="btn btn-primary btn-block" value="Agregar Usuario">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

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