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

$id = $_GET['id'];

//REGISTRO EN EL HISTORIAL
// Preparar la consulta SQL para insertar los datos al historial
$sql1 = "INSERT INTO historiales (nomina,nombre_usuario,actividad,tabla_afectada) VALUES ('$nomina1','$nombre1','$nombre1 elimino un Tipo de MEMORIA INTERNA.','MEMORIA INTERNA')";



$sql = "DELETE FROM memoria_interna WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute() and $conn->query($sql1) === TRUE) {
    header("Location: 4.1.DatosMaestros.php");
    exit();
} else {
    echo "Error al eliminar usuario: " . $conn->error;
}

$stmt->close();
$conn->close();
?>