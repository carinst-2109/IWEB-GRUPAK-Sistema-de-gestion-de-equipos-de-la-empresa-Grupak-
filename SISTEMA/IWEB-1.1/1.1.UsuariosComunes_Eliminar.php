<?php
session_start();
include 'conexion.php';

// Verificar si hay una sesión activa
if (!isset($_SESSION['username'])) {
    echo "No se encontró ningún nombre de usuario en la sesión.";
    exit;
}

$username = $_SESSION['username'];

// Obtener datos del usuario autenticado
$sql = "SELECT nomina, nombre FROM usuarios_sistema  WHERE correo = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    die("Error: Usuario no encontrado.");
}

$nomina1 = $row['nomina'];
$nombre1 = $row['nombre'];

// Validar el parámetro `nomina` desde $_GET
if (!isset($_GET['nomina']) || empty($_GET['nomina'])) {
    die("Error: No se proporcionó el número de nómina.");
}

$id = trim($_GET['nomina']);

// Obtener datos del usuario autenticado
$sql = "SELECT encargado_tic FROM usuarios_sistema  WHERE nomina = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    die("Error: Usuario no encontrado para eliminar.");
}

$encargado_tic_eliminar = $row['encargado_tic'];

// Validar que el usuario no tenga equipos asignados
$sql_validacion_equipos_asignados = "SELECT * FROM equipos WHERE usuario_asignado = ?";
$stmt_validacion = $conn->prepare($sql_validacion_equipos_asignados);
$stmt_validacion->bind_param("s", $id);
$stmt_validacion->execute();
$result1 = $stmt_validacion->get_result();



if ($result1->num_rows > 0) {
    echo "<script>
        alert('EL USUARIO NO SE PUDO DAR DE BAJA - El usuario tiene equipos asignados. Por favor, actualiza el dato de Usuario Asignado a SIN ASIGNAR.');
        window.location.href = '1.1.UsuariosComunes.php';
    </script>";
    exit();
}

if ($encargado_tic_eliminar == 'SI') {
    echo "<script>
        alert('EL USUARIO NO SE PUDO DAR DE BAJA - El usuario es encargado TIC, antes de dar de baja debe ceder el mando a otro usuario para poder ser eliminado.');
        window.location.href = '1.1.UsuariosComunes.php';
    </script>";
    exit();
}

// Registrar en el historial
$sql_historial = "INSERT INTO historiales (nomina, nombre_usuario, actividad, tabla_afectada) 
                  VALUES (?, ?, ?, 'USUARIOS DEL SISTEMA')";
$actividad = "$nombre1 dio de baja al usuario con número de nómina $id.";
$stmt_historial = $conn->prepare($sql_historial);
$stmt_historial->bind_param("sss", $nomina1, $nombre1, $actividad);

// Actualizar el estado del usuario
$sql_update_usuario = "UPDATE usuarios_sistema  SET status1 = 'BAJA' WHERE nomina = ?";
$stmt_update = $conn->prepare($sql_update_usuario);
$stmt_update->bind_param("s", $id);

// Ejecutar las consultas en una transacción
$conn->begin_transaction();
try {
    if (!$stmt_historial->execute()) {
        throw new Exception("Error al registrar en el historial: " . $stmt_historial->error);
    }

    if (!$stmt_update->execute()) {
        throw new Exception("Error al actualizar el estado del usuario: " . $stmt_update->error);
    }

    $conn->commit();
    header("Location: 1.1.UsuariosComunes.php");
    exit();
} catch (Exception $e) {
    $conn->rollback();
    echo "Error: " . $e->getMessage();
}

// Cerrar conexiones
$stmt_validacion->close();
$stmt_historial->close();
$stmt_update->close();
$conn->close();
?>
