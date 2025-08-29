<?php
session_start();

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>I-WEB</title>
    <!-- Agregar favicon -->
    <link rel="icon" type="image/gif" href="FONDOS_GRUPAK/configuraciones.png">
    <link href="css/styles.css" rel="stylesheet" />
    <link href="css/colores.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

    <style>
        body,
        html {
            height: 100%;
            margin: 0;
            overflow: hidden;
        }

        /* Fondo de imágenes con transición */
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
            opacity: 1;
            z-index: -1;
        }

        .btn-visibility {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
        }

        /* Centrado del contenedor */
        .container {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-23%, -55%);
            z-index: 1;
        }

        .card {
            width: 100%;
            /* Mantiene el tamaño del card */
            max-width: 550px;
            /* No permite que se deforme demasiado */
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .gif-left,
        .gif-right {
            width: 100px;
            height: 100px;
        }
    </style>
</head>

<body class="bg-primary">
    <!-- Fondo de imágenes -->
    <div class="image-background" id="background"></div>

    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>
                <div class="container">
                    <div class="card shadow-lg border-0 rounded-lg">
                        <div
                            style="display: flex; justify-content: center; align-items: center; gap: 15px; margin-top: 10px;">
                            <img src="gifs_mantenimiento/mantenimiento.gif" alt="GIF izquierdo" width="50" height="50">

                            <img src="img/Logo Grupak.png" alt="Logo de la empresa" width="260" height="115">

                            <img src="gifs_mantenimiento/mecanico.gif" alt="GIF derecho" width="50" height="50">
                        </div>

                        <div class="card-header">
                            <h3 class="text-center font-weight-light my-4"><strong>I-WEB PRUEBAS</strong></h3>
                        </div>
                        <div class="card-body">
                            <form action="login.php" method="post">
                                <div class="form-floating mb-3">
                                    <input class="form-control" id="inputEmail" type="email" name="correo"
                                        placeholder="name@example.com" />
                                    <label for="inputEmail">Correo de usuario</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input class="form-control" id="inputPassword" type="password" name="contraseña"
                                        placeholder="Password" />
                                    <label for="inputPassword">Contraseña</label>
                                    <i class="fa fa-eye btn-visibility" id="togglePassword"
                                        onclick="togglePasswordVisibility()"></i>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                    <input type="submit" value="Iniciar Sesión" class="btn btn-primary">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
        crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>

    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById("inputPassword");
            const toggleIcon = document.getElementById("togglePassword");
            const isPasswordVisible = passwordInput.type === "password";
            passwordInput.type = isPasswordVisible ? "text" : "password";
            toggleIcon.classList.toggle("fa-eye-slash", isPasswordVisible);
        }

        // Array con las rutas de las imágenes
        const images = [
            'FONDOS_GRUPAK/1.jpg',
            'FONDOS_GRUPAK/2.jpg',
            'FONDOS_GRUPAK/3.jpg',
            'FONDOS_GRUPAK/4.jpg',
            'FONDOS_GRUPAK/5.jpg',
            'FONDOS_GRUPAK/6.jpg',
            'FONDOS_GRUPAK/7.jpg',
            // Agrega aquí más imágenes según sea necesario
        ];

        let currentIndex = 0;
        const background = document.getElementById('background');

        // Función para cambiar el fondo con efecto de desvanecimiento
        function changeBackground() {
            // Reducir opacidad antes del cambio de imagen
            background.style.opacity = 0;

            // Cambiar la imagen después de la transición de desvanecimiento (500 ms)
            setTimeout(() => {
                currentIndex = (currentIndex + 1) % images.length;
                background.style.backgroundImage = `url('${images[currentIndex]}')`;

                // Aumentar opacidad para mostrar la nueva imagen
                background.style.opacity = 1;
            }, 1000); // Coincide con la duración de transición de 1s en CSS
        }

        // Inicia el cambio de fondo cada 3 segundos
        setInterval(changeBackground, 5000);

        // Configura el primer fondo al cargar la página
        window.onload = changeBackground;
    </script>
</body>

</html>