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

// Usar una consulta preparada para evitar inyección SQL
$stmt = $conn->prepare("SELECT planta, rol, nivel,nombre FROM usuarios_sistema WHERE correo = ?");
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
    <link href="css/colores.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

    <style>
        /* Contenedor del carrusel */
        .carousel-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            position: relative;
            overflow: hidden;
        }

        /* Fondo con desenfoque */
        .carousel-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;

            background-size: cover;
            background-position: center;
            filter: blur(1px) brightness(0.1);
            z-index: -1;
        }

        /* Carrusel */
        .carousel {
            display: flex;
            transition: transform 0.5s ease-in-out;
            width: 100%;
            height: 100%;
        }

        /* Tarjetas ocupando toda la pantalla */
        .card {
            min-width: 100%;
            max-width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.8);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 20px;
        }

        /* Títulos grandes y en negritas */
        .card h1 {
            font-size: 3rem;
            font-weight: bold;
            color: #004f23;
            margin-bottom: 20px;
        }

        /* Texto más grande */
        .card p,
        .card ul {
            font-size: 1.5rem;
            font-weight: bold;
            line-height: 1.8;
            color: #333;
        }

        /* Lista con mayor separación */
        .card ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .card ul li {
            margin-bottom: 15px;
        }



        body,
        html {
            height: 100%;
            margin: 0;
            overflow: hidden;
        }

        .image-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            filter: brightness(0.5) drop-shadow(0 0 15px #7FA644);
            transition: opacity 1s ease-in-out;
            /* Efecto suave al cambiar opacidad */
            opacity: 1;
            z-index: -1;
        }


        /* Estilos de tabla */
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
    <!-- Fondo de imágenes -->
    <div class="image-background" id="background"></div>

    <!-- Contenido de la página -->
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand ps-3" href="1.PaginaInicio.php"><img src="img/Logo Grupak blanco.png" alt="Logo de la empresa"
                width="190" height="75"></a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i
                class="fas fa-bars"></i></button>
        <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
            <div class="input-group">

            </div>
        </form>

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
                        <a class="nav-link" href="<?php echo $alta_equipo ? '2.1.Equipos_Agregar_Nuevo.php' : '#'; ?>" onclick="<?php if (!$alta_equipo) {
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

                        <a class="nav-link"
                            href="<?php echo $acceso_Transferencia ? '3.1.Transferencia.php' : '#'; ?>" onclick="<?php if (!$acceso_Transferencia) {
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

                        <a class="nav-link" href="<?php echo $acceso_datosM ? '4.1.DatosMaestros.php' : '#'; ?>" onclick="<?php if (!$acceso_datosM) {
                                   echo "alert('No puedes acceder a este apartado del sistema, necesitas más nivel para acceder.'); return false;";
                               } ?>">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-database"></i></div> Edición de datos
                        </a>

                        <div class="sb-sidenav-menu-heading">Bitacora</div>
                        <a class="nav-link" href="5.Bitacoras.php">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-chart-line"></i></div> Bitacoras
                        </a>
                        <a class="nav-link" href="6.Inventario.php">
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

                <main>
                    <div class="carousel-container">
                        <div class="carousel">
                            <!-- Tarjeta 1 -->
                            <div class="card">
                                <h1>¿Qué es Grupak?</h1>
                                <p>
                                    En Grupak, estamos orgullosos de ser una empresa 100% mexicana con más de 60 años de
                                    experiencia,
                                    ofreciendo calidad en nuestros productos y servicios, respaldados por nuestro
                                    liderazgo y amplia experiencia
                                    en las industrias de fibra, papel y cartón corrugado.
                                </p>
                            </div>
                            <!-- Tarjeta 2 -->
                            <div class="card">
                                <h1>Productos y servicios de Grupak</h1>
                                <ul>
                                    <li>Papel reciclado.</li>
                                    <li>Empaque de valor.</li>
                                    <li>Empaque de cartón corrugado.</li>
                                    <li>Diseño y grabados.</li>
                                </ul>
                            </div>
                            <!-- Tarjeta 3 -->
                            <div class="card">
                                <h1>Misión de la empresa</h1>
                                <p>
                                    Ser el Grupo líder en sustentabilidad dentro de nuestro sector, que proporcione
                                    soluciones vanguardistas de papel
                                    y empaque para nuestros clientes, teniendo como prioridad el desarrollo del talento
                                    humano y el compromiso con los valores organizacionales.
                                </p>
                            </div>
                            <!-- Tarjeta 4 -->
                            <div class="card">
                                <h1>Visión de la empresa</h1>
                                <p>
                                    Ser el Grupo líder en sustentabilidad a nivel nacional, integrado por personal que
                                    vive los valores Grupak,
                                    comprometido con proporcionar soluciones innovadoras a nuestros clientes, con
                                    tecnología de última generación.
                                </p>
                            </div>
                            <!-- Tarjeta 5 -->
                            <div class="card">
                                <h1>Historia</h1>
                                <p>
                                    En 1957, las familias Gómez, Durante y Zamora, decidieron unirse para entrar de
                                    lleno en el negocio del cartón corrugado. A 5 años de su inicio de operaciones, en
                                    1962, se adquirió la planta del Estado de Morelos, en Cuernavaca, y para 1966,
                                    Grupak ya empezaba con la fabricación de papel liner y medium. Grupak, a través de
                                    su historia y existencia, ha estado a la vanguardia tecnológica gracias a sus
                                    constantes inversiones en maquinaria innovadora, eficiente, y más rápida, lo cual,
                                    ha contribuido al liderazgo de nuestra empresa en soluciones integrales de embalaje.
                                </p>



                </main>

        </div>
    </div>

    <script>
        const images = [
            'FONDOS_GRUPAK/1.jpg',
            'FONDOS_GRUPAK/2.jpg',
            'FONDOS_GRUPAK/3.jpg',
            'FONDOS_GRUPAK/4.jpg',
            'FONDOS_GRUPAK/5.jpg',
        ];

        let currentIndex = 0;
        const background = document.getElementById('background');

        function changeBackground() {
            // Reduce la opacidad para un efecto de transición
            background.style.opacity = 0;

            setTimeout(() => {
                // Cambia a la siguiente imagen
                currentIndex = (currentIndex + 1) % images.length;
                background.style.backgroundImage = `url('${images[currentIndex]}')`;

                // Restaura la opacidad para que la imagen aparezca
                background.style.opacity = 1;
            }, 1000); // Tiempo sincronizado con la transición CSS
        }

        // Cambiar el fondo cada 10 segundos
        setInterval(changeBackground, 10000);
        window.onload = changeBackground;
    </script>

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
        let currentCard = 0;

        function showNextCard() {
            const carousel = document.querySelector('.carousel');
            const totalCards = document.querySelectorAll('.card').length;

            currentCard = (currentCard + 1) % totalCards;
            const offset = -currentCard * 100;

            carousel.style.transform = `translateX(${offset}%)`;
        }

        setInterval(showNextCard, 10000);
    </script>








</body>

</html>