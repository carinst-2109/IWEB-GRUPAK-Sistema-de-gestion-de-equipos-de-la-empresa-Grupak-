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

// Verificar si se ha enviado el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Incluir el archivo de conexión a la base de datos
    include 'conexion.php';

    // Recibir los datos del formulario
    $nombre = $_POST['nombre'];
   

    // Preparar la consulta SQL para insertar los datos
    $sql = "INSERT INTO memoria_interna (nombre) VALUES ('$nombre')";

     // Preparar la consulta SQL para insertar los datos al historial
     $sql1 = "INSERT INTO historiales (nomina,nombre_usuario,actividad,tabla_afectada) VALUES ('$nomina1','$nombre1','$nombre1 registro un nuevo tipo de MEMORIA INTERNA.','CAPACIDAD DE MEMORIA INTERNA')";



    // Ejecutar la consulta SQL
    if ($conn->query($sql) and $conn->query($sql1) === TRUE) {
        header("Location: 4.1.DatosMaestros.php");
        exit();
    } else {
        echo "Error al registrar el usuario: " . $conn->error;
    }

    // Cerrar la conexión a la base de datos
    $conn->close();
}
