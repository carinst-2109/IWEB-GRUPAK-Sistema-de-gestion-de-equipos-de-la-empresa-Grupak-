<?php
session_start();
include 'conexion.php';

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['username'])) {
    header("Location: login.php"); // Redirige a la página de login si no está autenticado
    exit();
}

$id = $_GET['id'];

$sql = "SELECT id, encabezado, piepagina, texto FROM documentosnc WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$id2 = $row['id'];
$encabezado = $row['encabezado'];
$piepagina = $row['piepagina'];
$texto = $row['texto'];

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
                                    <h3 class="text-center font-weight-light my-4"><strong>Numeros de Control en Documentos </strong> <i class="fa-solid fa-file-shield"></i> </h3>
                                </div>
                                <div class="card-body">
                                    <form action="4.6.Documentos_Actualizar.php" method="post">

                                        <div class="row mb-3">

                                        <div class="col-md-12">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="id" name="id" type="text" placeholder="No." value="<?php echo $id2; ?>" readonly>
                                                    <label for="nombre">No.</label>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="encabezado" name="encabezado" type="text" placeholder="Ingresa nuevo Encabezado." value="<?php echo $encabezado; ?>">
                                                    <label for="nombre">Encabezado</label>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="piepagina" name="piepagina" type="text" placeholder="Ingresa nuevo Pie de Pagina." value="<?php echo $piepagina; ?>">
                                                    <label for="nombre">Pie de Pagina</label>
                                                </div>
                                            </div>
                                           
                                        </div>

                                        <div class="comentarios-container">
                                            <label for="text">Texto del documento:</label>
                                            <textarea id="texto" name="texto" placeholder="Escribe el texto aquí..."><?php echo htmlspecialchars($texto); ?></textarea>
                                        </div>

                                        <div class="btn-container">
                                            <div class="d-grid"><input type="submit" class="btn btn-primary btn-block" value="Actualizar"></div>
                                            <button type="button" class="btn btn-secondary" onclick="window.location.href='4.1.DatosMaestros.php'">Regresar</button>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
</body>

</html>