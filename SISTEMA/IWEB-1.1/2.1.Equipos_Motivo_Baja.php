<?php
session_start();
include 'conexion.php';

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['username'])) {
    header("Location: login.php"); // Redirige a la página de login si no está autenticado
    exit();
}

// Validar y sanitizar entrada
$id = isset($_GET['servicetag']) ? trim($_GET['servicetag']) : '';
if (empty($id)) {
    die("El ServiceTag es requerido.");
}

// Evitar inyección SQL
$id = $conn->real_escape_string($id);

// Recuperar los motivos de baja
$motivos_baja = $conn->query("SELECT nombre FROM motivo_baja");
if (!$motivos_baja) {
    die("Error al recuperar los motivos de baja: " . $conn->error);
}

// Generar token CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="en">
<base href="/IWEB-1.1/">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>I-WEB</title>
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
                                    <h3 class="text-center font-weight-light my-4"><strong>Motivo de Baja</strong>
                                        <i class="fa-solid fa-trash-can"></i> 
                                    </h3>
                                </div>
                                <div class="card-body">
                                    <form action="2.1.Equipos_Eliminar.php" method="post">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

                                        <div class="row mb-3">
                                            <div class="col-md-12">
                                                <div class="form-floating mb-3">
                                                    <input class="form-control" id="servicetag" name="servicetag" type="text" placeholder="Servicetag" value="<?php echo htmlspecialchars($id); ?>" readonly>
                                                    <label for="servicetag">ServiceTag del equipo</label>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" id="motivo_baja" name="motivo_baja" required>
                                                        <option value="">Selecciona una opción:</option>
                                                        <?php while ($row = $motivos_baja->fetch_assoc()) { ?>
                                                            <option value="<?php echo htmlspecialchars($row['nombre']); ?>">
                                                                <?php echo htmlspecialchars($row['nombre']); ?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>
                                                    <label for="motivo_baja">Motivo de Baja</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="btn-container">
                                            <div class="d-grid">
                                                <input type="submit" class="btn btn-primary btn-block" value="Dar de baja equipo" id="bajaEquipoBtn" aria-label="Botón para dar de baja un equipo. Se pedirá confirmación antes de continuar.">
                                            </div>
                                            <button type="button" class="btn btn-secondary" onclick="window.location.href='2.1.Equipos.php'">Regresar</button>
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

    <script>
        document.getElementById('bajaEquipoBtn').addEventListener('click', function(event) {
            if (!confirm('¿Estás seguro de dar de baja este equipo?, recuerda que puedes volver a agregarlo.')) {
                event.preventDefault();
            }
        });
    </script>
</body>

</html>
