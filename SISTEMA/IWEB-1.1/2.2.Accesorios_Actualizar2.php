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


// Verificamos si se ha enviado el formulario de actualización
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verificamos si se han recibido todos los campos necesarios
    if (isset($_POST['nserie']) && isset($_POST['tipo']) && isset($_POST['modelo']) && isset($_POST['marca']) && isset($_POST['estado']) && isset($_POST['comentarios']) && isset($_POST['equipo_asignado'])) {
        // Obtenemos los datos enviados desde el formulario

        $nserie = $_POST['nserie'];
        $tipo = $_POST['tipo'];
        $modelo = $_POST['modelo'];
        $marca = $_POST['marca'];
        $estado = $_POST['estado'];
        $comentarios = $_POST['comentarios'];
        $equipo_asignado = $_POST['equipo_asignado'];


        // Preparamos la consulta SQL para actualizar el registro
        $sql = "UPDATE usuarios SET correo=?, contraseña=?, nombre=?, puesto=?, direccion=?, area=?, status1=?, planta=?, rol=?, nivel=? WHERE nomina=?";

        $sql = "UPDATE accesorios SET tipo=?, modelo=?, marca=?, estado=?, comentarios=?, equipo_asignado=? WHERE nserie=?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssi", $tipo, $modelo, $marca, $estado, $comentarios, $equipo_asignado, $nserie);

        // Ejecutamos la consulta SQL
        if ($stmt->execute()) {
            // Redirigimos de vuelta a la página principal después de la actualización
            header("Location: 2.1.Equipos_Editar.php?servicetag=" . $equipo_asignado . "");
            exit();
        } else {
            echo "Error al actualizar el usuario: " . $conn->error;
        }

        $stmt->close();
    } else {
        echo "No se han recibido todos los campos necesarios para actualizar el usuario.";
    }
} else {
    echo "No se ha enviado el formulario de actualización.";
}

$conn->close();
