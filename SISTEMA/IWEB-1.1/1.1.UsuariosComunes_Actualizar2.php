<?php
session_start();
include 'conexion.php';

// Verificamos si se ha enviado el formulario de actualización
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verificamos si se han recibido todos los campos necesarios
    if (isset($_POST['nomina']) && isset($_POST['correo']) && isset($_POST['contraseña']) && isset($_POST['nombre']) && isset($_POST['puesto']) && isset($_POST['direccion']) && isset($_POST['area']) && isset($_POST['status1']) && isset($_POST['planta']) && isset($_POST['rol'])&& isset($_POST['nivel'])) {
        // Obtenemos los datos enviados desde el formulario

        $nomina = $_POST['nomina'];
        $correo = $_POST['correo'];
        $contraseña = $_POST['contraseña'];
        $nombre = $_POST['nombre'];
        $puesto = $_POST['puesto'];
        $direccion = $_POST['direccion'];
        $area = $_POST['area'];
        $status1 = $_POST['status1'];
        $planta = $_POST['planta'];
        $rol = $_POST['rol'];
        $nivel = $_POST['nivel'];


        // Preparamos la consulta SQL para actualizar el registro
        $sql = "UPDATE usuarios SET correo=?, contraseña=?, nombre=?, puesto=?, direccion=?, area=?, status1=?, planta=?, rol=?, nivel=? WHERE nomina=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssssssi", $correo, $contraseña, $nombre, $puesto, $direccion ,$area ,$status1 ,$planta ,$rol ,$nivel, $nomina);

        // Ejecutamos la consulta SQL
        if ($stmt->execute()) {
            // Redirigimos de vuelta a la página principal después de la actualización
            header("Location: 1.1.UsuariosComunes.php");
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
?>

