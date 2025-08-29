<?php
session_start();
include 'conexion.php';

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['username'])) {
    header("Location: login.php"); // Redirige a la página de login si no está autenticado
    exit();
}

$id = $_GET['nserie'];

$sql = "SELECT nserie, tipo, modelo, marca, estado, comentarios, status_accesorio, equipo_asignado FROM accesorios WHERE nserie = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$nserie = htmlspecialchars($row['nserie']);
$tipo = htmlspecialchars($row['tipo']);
$modelo = htmlspecialchars($row['modelo']);
$marca = htmlspecialchars(trim($row['marca']));
$estado = htmlspecialchars($row['estado']);
$comentarios = htmlspecialchars($row['comentarios']);
$status_accesorio = htmlspecialchars($row['status_accesorio']);
$equipo_asignado = htmlspecialchars($row['equipo_asignado']);
?>

<!DOCTYPE html>
<html lang="es">
<base href="/IWEB-1.1/">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>I-WEB</title>
    <!-- Agregar favicon -->
    <link rel="icon" type="image/gif" href="FONDOS_GRUPAK/configuraciones.png">
    <link href="css/styles.css" rel="stylesheet">
    <link href="css/colores.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <style>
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
        }
        .comentarios-container label {
            font-weight: bold;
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
                                <div class="card-header text-center">
                                    <h3 class="font-weight-light my-4"><strong>Accesorios</strong> <i class="fa-solid fa-headphones"></i></h3>
                                </div>
                                <div class="card-body">
                                    <form action="2.2.Accesorios_Actualizar.php" method="post">
                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="equipo_asignado" name="equipo_asignado" type="text" value="<?php echo $equipo_asignado; ?>">
                                                    <label for="equipo_asignado">Equipo asignado</label>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="nserie" name="nserie" type="text" value="<?php echo $nserie; ?>" readonly>
                                                    <label for="nserie">Número de serie</label>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" id="tipo" name="tipo">
                                                        <option value="">Selecciona una opción</option>
                                                        <option value="TECLADO" <?php if ($tipo == "TECLADO") echo "selected"; ?>>Teclado</option>
                                                        <option value="MOUSE" <?php if ($tipo == "MOUSE") echo "selected"; ?>>Mouse</option>
                                                        <option value="CARGADOR" <?php if ($tipo == "CARGADOR") echo "selected"; ?>>Cargador</option>
                                                        <option value="DISCO DURO EXTERNO" <?php if ($tipo == "DISCO DURO EXTERNO") echo "selected"; ?>>Disco duro externo</option>
                                                        <option value="PANTALLA" <?php if ($tipo == "PANTALLA") echo "selected"; ?>>Pantalla</option>
                                                        <option value="BOCINA" <?php if ($tipo == "BOCINA") echo "selected"; ?>>Bocina</option>
                                                        <option value="AUDIFONOS" <?php if ($tipo == "AUDIFONOS") echo "selected"; ?>>Audífonos</option>
                                                        <option value="MALETIN" <?php if ($tipo == "MALETIN") echo "selected"; ?>>Maletín</option>
                                                        <option value="OTRO" <?php if ($tipo == "OTRO") echo "selected"; ?>>Otro</option>
                                                    </select>
                                                    <label for="tipo">Tipo de accesorio</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="modelo" name="modelo" type="text" value="<?php echo $modelo; ?>">
                                                    <label for="modelo">Modelo</label>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="marca" name="marca" type="text" value="<?php echo $marca; ?>">
                                                    <label for="marca">Marca</label>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" id="estado" name="estado">
                                                        <option value="EXCELENTE" <?php if ($estado == "EXCELENTE") echo "selected"; ?>>Excelente</option>
                                                        <option value="BUENO" <?php if ($estado == "BUENO") echo "selected"; ?>>Bueno</option>
                                                        <option value="REGULAR" <?php if ($estado == "REGULAR") echo "selected"; ?>>Regular</option>
                                                        <option value="DAÑADO" <?php if ($estado == "DAÑADO") echo "selected"; ?>>Dañado</option>
                                                        <option value="INSERVIBLE" <?php if ($estado == "INSERVIBLE") echo "selected"; ?>>Inservible</option>
                                                    </select>
                                                    <label for="estado">Estado</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="comentarios-container">
                                            <label for="comentarios">Comentarios:</label>
                                            <textarea id="comentarios" name="comentarios"><?php echo $comentarios; ?></textarea>
                                        </div>

                                        <div class="btn-container">
                                            
                                            <button type="button" class="btn btn-secondary" onclick="history.back()">Regresar</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>

</html>
