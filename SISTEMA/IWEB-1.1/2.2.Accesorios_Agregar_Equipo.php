<?php
session_start();
include 'conexion.php';

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['username'])) {
    header("Location: login.php"); // Redirige a la página de login si no está autenticado
    exit();
}

$equipo_asignado = $_GET['servicetag'];

$accesorios_seleccionar = $conn->query("SELECT nombre FROM accesorios_tipos");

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
    <link href="css/styles.css" rel="stylesheet">
    <link href="css/colores.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>


    <style>
        /* Estilos básicos para el contenedor del comentario */
        .comentarios-container {
            margin: 20px 0;
        }

        .comentarios-container textarea {
            width: 100%;
            height: 150px;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 16px;
            resize: vertical;
            /* Permite que el usuario cambie el tamaño verticalmente */
        }

        .comentarios-container label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }

        .btn-container {
            margin-top: 15px;
            display: flex;
            justify-content: space-between;
        }
    </style>

</head>

<body class="bg-primary">
    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-7">
                            <div class="card shadow-lg border-0 rounded-lg mt-5">
                                <div class="card-header">
                                    <h3 class="text-center font-weight-light my-4"><strong>Agregar Accesorios
                                        </strong><i class="fa-solid fa-headphones"></i></h3>
                                </div>
                                <div class="card-body">
                                    <form action="2.2.Accesorios_Registrar_Nuevo.php" method="post">

                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="equipo_asignado"
                                                        name="equipo_asignado" type="text"
                                                        value="<?php echo $equipo_asignado; ?>" readonly>
                                                    <label for="equipo_asignado">Equipo asignado</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="nserie" name="nserie" type="text"
                                                        placeholder="Ingresa el numero de serie." required>
                                                    <label for="nserie">Numero de serie</label>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" id="tipo" name="tipo" required>
                                                        <option value="">Selecciona una opción:</option>
                                                        <?php while ($row = $accesorios_seleccionar->fetch_assoc()) { ?>
                                                            <option value="<?php echo $row['nombre']; ?>">
                                                                <?php echo $row['nombre']; ?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>
                                                    <label for="tipo">Tipo de Accesorio</label>
                                                </div>
                                            </div>


                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="modelo" name="modelo" type="text"
                                                        placeholder="Ingresa el modelo." required>
                                                    <label for="modelo">Modelo</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="marca" name="marca" type="text"
                                                        placeholder="Ingresa la marca." required>
                                                    <label for="marca">Marca</label>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" id="estado" name="estado" required>
                                                        <option value="">Selecciona una opcion:</option>
                                                        <option value="EXCELENTE">Excelente</option>
                                                        <option value="BUENO">Bueno</option>
                                                        <option value="REGULAR">Regular</option>
                                                        <option value="DAÑADO">Dañado</option>
                                                        <option value="INSERVIBLE">Inservible</option>
                                                    </select>
                                                    <label for="estado">Estado del accesorio</label>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" id="status_accesorio"
                                                        name="status_accesorio" required>
                                                        <option value="ACTIVO">ACTIVO</option>
                                                    </select>
                                                    <label for="status_accesorio">Status</label>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="comentarios-container">
                                            <label for="comentarios">Comentarios:</label>
                                            <textarea id="comentarios" name="comentarios"
                                                placeholder="Escribe tus comentarios aquí..."></textarea>
                                        </div>


                                        <div class="btn-container">
                                            <div class="d-grid"><input type="submit" class="btn btn-primary btn-block"
                                                    value="Agregar Accesorio"></div>
                                            <button type="button" class="btn btn-secondary"
                                                onclick="window.location.href='2.1.Equipos.php'">Omitir paso</button>
                                        </div>

                                    </form>

                                </div>

                            </div>
                            <br>
                        </div>
                    </div>
                </div>
            </main>
        </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
        crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
</body>

</html>