<?php
session_start();
include 'conexion.php';

// Verificar si hay una sesión activa
if (!isset($_SESSION['username'])) {
    echo "No se encontró ningún nombre de usuario en la sesión.";
    exit();
}

$username = $_SESSION['username'];

// Obtener datos del usuario
$sql = "SELECT nomina, nombre, planta FROM usuarios_sistema WHERE correo = ?";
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
$planta1 = $row['planta'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = trim($_POST['servicetag']);
    $motivo_baja = trim($_POST['motivo_baja']);

    // Validar valores
    if (empty($id) || empty($motivo_baja)) {
        die("Error: ServiceTag o motivo de baja no pueden estar vacíos.");
    }

    // Validar si el equipo está asignado
    $sql_validacion_equipos_asignados = "SELECT * FROM equipos WHERE servicetag = ? AND usuario_asignado != 0";
    $stmt_validacion = $conn->prepare($sql_validacion_equipos_asignados);
    $stmt_validacion->bind_param("s", $id);
    $stmt_validacion->execute();
    $result1 = $stmt_validacion->get_result();

    if ($result1->num_rows > 0) {
        echo "<script>
            alert('EL EQUIPO NO SE PUDO DEJAR DE BAJA - El Equipo está asignado a un usuario o tiene un estado diferente a EN USO. Actualiza el dato de Usuario Asignado a SIN ASIGNAR o cambia el estado a EN USO.');
            history.back();
        </script>";
        exit();
    }

    // Insertar en el historial
    $sql1 = "INSERT INTO historiales (nomina, nombre_usuario, actividad, tabla_afectada) VALUES (?, ?, ?, 'EQUIPOS')";
    $actividad1 = "$nombre1 dio de baja a un equipo con número de ServiceTag $id.";
    $stmt_historial = $conn->prepare($sql1);
    $stmt_historial->bind_param("sss", $nomina1, $nombre1, $actividad1);

    // Insertar en el historial de equipos
    $sql2 = "INSERT INTO historiales_equipos (servicetag, actividad, tabla_afectada, planta, tipo) VALUES (?, ?, 'EQUIPOS', ?, 'BAJA')";
    $actividad2 = "El equipo con número de ServiceTag $id se dio de baja por el usuario con nómina: $nomina1 y nombre: $nombre1.";
    $stmt_historial_equipos = $conn->prepare($sql2);
    $stmt_historial_equipos->bind_param("sss", $id, $actividad2, $planta1);

    // Actualizar el equipo
    $sql_update = "UPDATE equipos SET status_equipo = 'BAJA', motivo_baja = ? WHERE servicetag = ?";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bind_param("ss", $motivo_baja, $id);

    // Ejecutar transacciones
    if (
        $stmt_update->execute() &&
        $stmt_historial->execute() &&
        $stmt_historial_equipos->execute()
    ) {
        header("Location: 2.1.Equipos.php");
        exit();
    } else {
        echo "Error al procesar la baja: " . $conn->error;
    }

    $stmt_update->close();
    $stmt_historial->close();
    $stmt_historial_equipos->close();
    $conn->close();
}
?>
