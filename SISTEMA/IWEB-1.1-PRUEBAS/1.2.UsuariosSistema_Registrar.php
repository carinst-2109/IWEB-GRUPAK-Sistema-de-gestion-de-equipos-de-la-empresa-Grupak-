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

$sql = "SELECT nomina, nombre, planta FROM usuarios_sistema  WHERE correo = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$nomina1 = $row['nomina'];
$nombre1 = $row['nombre'];
$planta1 = $row['planta'];

// Verificar si se ha enviado el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include 'conexion.php';

    // Recibir los datos del formulario
    $nomina = $_POST['nomina'];
    $correo = $_POST['correo'];
    $nombre = $_POST['nombre'];
    $puesto = $_POST['puesto'];
    $direccion = $_POST['direccion'];
    $area = $_POST['area'];
    $status1 = $_POST['status1'];
    $planta = $_POST['planta'];

    // Validar la condición de planta
    if ($planta != $planta1) {
        echo "<script>
                alert('No puedes agregar usuarios de otra planta, solo de la planta $planta1');
                history.back();
              </script>";
        exit(); // Detiene la ejecución aquí
    } else {
        // Validar si el usuario ya existe
        $sql_validacion_existencia = "SELECT * FROM usuarios WHERE nomina = '$nomina' OR  correo = '$correo'";
        $result1 = $conn->query($sql_validacion_existencia);

        $sql_validacion_existencia2 = "SELECT * FROM usuarios_sistema WHERE nomina = '$nomina' OR  correo = '$correo'";
        $result2 = $conn->query($sql_validacion_existencia2);

        if ($result1->num_rows > 0 || $result2->num_rows > 0) {
            echo "<script>
                    alert('EL USUARIO NO SE PUDO REGISTRAR - La nomina o el correo ya existe dentro del sistema, por favor intente con otra');
                    history.back();
                  </script>";
            exit();
        } else {
            // Preparar las consultas SQL para insertar los datos
            $sql = "INSERT INTO usuarios (nomina,correo,nombre,puesto,direccion,area,status1,planta) 
                    VALUES ('$nomina','$correo','$nombre','$puesto','$direccion','$area','$status1','$planta')";

            $sql1 = "INSERT INTO historiales (nomina,nombre_usuario,actividad,tabla_afectada) 
                    VALUES ('$nomina1','$nombre1','$nombre1 registro a un usuario con numero de nomina $nomina y nombre $nombre.','USUARIOS')";

            // Ejecutar las consultas
            if ($conn->query($sql) && $conn->query($sql1) === TRUE) {
                header("Location: 1.2.UsuariosSistema.php");
                exit();
            } else {
                echo "Error al registrar el usuario: " . $conn->error;
            }
        }
    }
    $conn->close();
}
?>