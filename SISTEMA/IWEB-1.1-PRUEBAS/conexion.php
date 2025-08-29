<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "iweb_prueba";

//$servername = "vps-4048120-x.dattaweb.com:3306/mototec";
//$username = "mototec";
//$password = "927467";

// Crear conexión
$conn = new mysqli($servername, $username, $password,$database);

// Verificar la conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>