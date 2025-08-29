<?php
session_start();
include 'conexion.php';

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['username'])) {
    header("Location: login.php"); // Redirige a la página de login si no está autenticado
    exit();
}

$id = $_GET['nserie'];

$sql = "SELECT nserie, tipo, modelo, marca, estado, comentarios,status_accesorio, equipo_asignado FROM accesorios WHERE nserie = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$nserie = $row['nserie'];
$tipo = $row['tipo'];
$modelo = $row['modelo'];
$marca = $row['marca'];
$estado = $row['estado'];
$comentarios = $row['comentarios'];
$status_accesorio = $row['status_accesorio'];
$equipo_asignado = $row['equipo_asignado'];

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
                                    <h3 class="text-center font-weight-light my-4"><strong>Editar datos del Accesorio
                                        </strong><i class="fa-solid fa-headphones"></i></h3>
                                </div>
                                <div class="card-body">
                                    <form action="2.2.Accesorios_Actualizar.php" method="post">

                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="equipo_asignado"
                                                        name="equipo_asignado" type="text"
                                                        value="<?php echo $equipo_asignado; ?>">
                                                    <label for="equipo_asignado">Equipo asignado</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="nserie" name="nserie" type="text"
                                                        placeholder="Ingresa el numero de serie."
                                                        value="<?php echo $nserie; ?>" readonly>
                                                    <label for="nserie">Numero de serie</label>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" id="tipo" name="tipo">
                                                        <option value="">Selecciona una opción:</option>
                                                        <?php while ($row = $accesorios_seleccionar->fetch_assoc()) { ?>
                                                            <option value="<?php echo $row['nombre']; ?>" <?php if ($tipo == $row['nombre'])
                                                                   echo "selected"; ?>>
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
                                                        placeholder="Ingresa el modelo."
                                                        value="<?php echo htmlspecialchars($modelo); ?>">
                                                    <label for="Modelo">Modelo</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="marca" name="marca" type="text"
                                                        value="<?php echo htmlspecialchars(trim($marca)); ?>">

                                                    <label for="Marca">Marca</label>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" id="estado" name="estado">
                                                        <option value="">Selecciona una opcion:</option>
                                                        <option value="EXCELENTE" <?php if ($estado == "EXCELENTE")
                                                            echo "selected"; ?>>Excelente</option>
                                                        <option value="BUENO" <?php if ($estado == "BUENO")
                                                            echo "selected"; ?>>Bueno</option>
                                                        <option value="REGULAR" <?php if ($estado == "REGULAR")
                                                            echo "selected"; ?>>Regular</option>
                                                        <option value="DAÑADO" <?php if ($estado == "DAÑADO")
                                                            echo "selected"; ?>>Dañado</option>
                                                        <option value="INSERVIBLE" <?php if ($estado == "INSERVIBLE")
                                                            echo "selected"; ?>>Inservible</option>
                                                    </select>
                                                    <label for="estado">Estado del equipo</label>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" id="status_accesorio"
                                                        name="status_accesorio">
                                                        <option value="ACTIVO" <?php if ($status_accesorio == "ACTIVO")
                                                            echo "selected"; ?>>ACTIVO</option>
                                                        <option value="BAJA" <?php if ($status_accesorio == "BAJA")
                                                            echo "selected"; ?>>BAJA</option>
                                                    </select>
                                                    <label for="status_accesorio">Status</label>
                                                </div>
                                            </div>

                                        </div>


                                        <div class="comentarios-container">
                                            <label for="comentarios">Comentarios:</label>
                                            <textarea id="comentarios" name="comentarios"
                                                placeholder="Escribe tus comentarios aquí..."><?php echo htmlspecialchars($comentarios); ?></textarea>
                                        </div>


                                        <div class="btn-container">
                                            <div class="d-grid"><input type="submit" class="btn btn-primary btn-block"
                                                    value="Actualizar Datos del Accesorio"></div>
                                            <button type="button" class="btn btn-secondary"
                                                onclick="history.back()">Regresar</button>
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