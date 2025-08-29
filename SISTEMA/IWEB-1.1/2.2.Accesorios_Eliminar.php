<!-- eliminar.php -->
<?php
session_start();
include 'conexion.php';

// Verificar si hay una sesión activa
if (isset($_SESSION['username'])) {
    $username = $_SESSION['username']; // Obtener el valor de $username de la sesión
} else {
    echo "No se encontró ningún nombre de usuario en la sesión.";
    exit; // Detener la ejecución si no hay sesión
}

$sql = "SELECT nomina, nombre FROM usuarios_sistema WHERE correo = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$nomina1 = $row['nomina'];
$nombre1 = $row['nombre'];

$id = $_GET['nserie'];

$sql_tipo = "SELECT tipo, equipo_asignado FROM accesorios WHERE nserie = ?";

$stmt = $conn->prepare($sql_tipo);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$tipo = $row['tipo'];
$equipo_asignado = $row['equipo_asignado'];

// Preparar la consulta SQL para insertar los datos al historial
$sql1 = "INSERT INTO historiales (nomina,nombre_usuario,actividad,tabla_afectada) VALUES ('$nomina1','$nombre1','$nombre1 dio de baja un accesorio de tipo $tipo con numero de serie $id asignado al equipo con numero de ServiceTag $equipo_asignado.','ACCESORIOS')";

// Preparar la consulta SQL para insertar los datos al historial del equipo
$sql2 = "INSERT INTO historiales_equipos (servicetag,actividad,tabla_afectada) VALUES ('$id','Se dio de baja (elimino) un accesorio de tipo $tipo con numero de serie $id asignado al equipo con numero de ServiceTag $equipo_asignado.','ACCESORIOS')";

$sql = "DELETE FROM accesorios WHERE nserie = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute() and $conn->query($sql1) === TRUE and $conn->query($sql2) === TRUE) {
    header("Location: 2.1.Equipos_Editar.php?servicetag=" . $equipo_asignado);
    exit();
} else {
    echo "Error al eliminar el equipo: " . $conn->error;
}

$stmt->close();
$conn->close();
?>