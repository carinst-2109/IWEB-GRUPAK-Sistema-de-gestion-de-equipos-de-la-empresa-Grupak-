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

$sql = "SELECT nomina, nombre, planta FROM usuarios_sistema WHERE correo = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$nomina1 = $row['nomina'];
$nombre1 = $row['nombre'];
$planta1 = $row['planta'];

$id = $_GET['servicetag'];
    
// Preparar la consulta SQL para insertar los datos al historial
$sql1 = "INSERT INTO historiales (nomina,nombre_usuario,actividad,tabla_afectada) VALUES ('$nomina1','$nombre1','El usuario con numero de nomina $nomina1 y nombre $nombre1 elimino a un equipo de la base de datos con numero de ServiceTag $id.','EQUIPOS')";

// Preparar la consulta SQL para insertar los datos al historial del equipo
$sql2 = "INSERT INTO historiales_equipos (servicetag,actividad,tabla_afectada,planta,tipo) VALUES ('$id','El equipo con numero de ServiceTag  $id fue eliminado de la base de datos por el usuario con nomina: $nomina1 y nombre: $nombre1.','EQUIPOS','$planta1','ELIMINACION')";


$sql = "DELETE FROM equipos WHERE servicetag=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute() and $conn->query($sql1) === TRUE and $conn->query($sql2) === TRUE) {
    header("Location: 2.1.Equipos.php");
    exit();
} else {
    echo "Error al restaurar el equipo: " . $conn->error;
}

$stmt->close();
$conn->close();

?>