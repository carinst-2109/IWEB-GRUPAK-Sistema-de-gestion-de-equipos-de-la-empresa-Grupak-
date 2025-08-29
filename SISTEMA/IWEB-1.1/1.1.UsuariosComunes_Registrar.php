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
if (!$stmt) {
    die("Error al preparar la consulta: " . $conn->error);
}
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    echo "No se encontró información del usuario.";
    exit;
}

$nomina1 = $row['nomina'];
$nombre1 = $row['nombre'];
$planta1 = $row['planta'];

// Verificar si se ha enviado el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recibir los datos del formulario
    $nomina = $_POST['nomina'] ?? '';
    $correo = $_POST['correo'] ?? '';
    $contraseña = $_POST['contraseña'] ?? '';
    $nombre = $_POST['nombre'] ?? '';
    $puesto = $_POST['puesto'] ?? '';
    $direccion = $_POST['direccion'] ?? '';
    $area = $_POST['area'] ?? '';
    $status1 = $_POST['status1'] ?? '';
    $planta = $_POST['planta'] ?? '';
    $rol = $_POST['rol'] ?? '';
    $nivel = $_POST['nivel'] ?? '';
    $encargado_tic = $_POST['encargado_tic'] ?? 'NO';

    // Validar que el usuario pertenece a la misma planta
    if ($planta !== $planta1) {
        echo "<script>
                alert('No puedes agregar usuarios de otra planta, solo de la planta $planta1');
                history.back();
              </script>";
        exit(); // Detener la ejecución aquí
    }

       // Validar si la nómina o el correo ya existen
       $sql_validacion_existencia = "SELECT * FROM usuarios_sistema  WHERE nomina = ? OR correo = ?";
       $stmt_validacion = $conn->prepare($sql_validacion_existencia);
       if (!$stmt_validacion) {
           die("Error al preparar la consulta: " . $conn->error);
       }
       $stmt_validacion->bind_param("ss", $nomina, $correo);
       $stmt_validacion->execute();
       $result1 = $stmt_validacion->get_result();
   
       $sql_validacion_existencia2 = "SELECT * FROM usuarios  WHERE nomina = ? OR correo = ?";
       $stmt_validacion2 = $conn->prepare($sql_validacion_existencia2);
       if (!$stmt_validacion2) {
           die("Error al preparar la consulta: " . $conn->error);
       }
       $stmt_validacion2->bind_param("ss", $nomina, $correo);
       $stmt_validacion2->execute();
       $result2 = $stmt_validacion2->get_result();
   
       if ($result1->num_rows > 0 || $result2->num_rows > 0) {
           echo "<script>
                   alert('EL USUARIO NO SE PUDO REGISTRAR - La nómina o el correo ya existe dentro del sistema, por favor intente con otra.');
                   history.back();
                 </script>";
           exit();
       }

    // Preparar la consulta SQL para insertar los datos
    $sql_insert_usuario = "INSERT INTO usuarios_sistema  (nomina, correo, contraseña, nombre, puesto, direccion, area, status1, planta, rol, nivel, encargado_tic) 
                           VALUES (?, ?, SHA2(?, 256), ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt_insert_usuario = $conn->prepare($sql_insert_usuario);
    if (!$stmt_insert_usuario) {
        die("Error al preparar la consulta: " . $conn->error);
    }
    $stmt_insert_usuario->bind_param(
        "ssssssssssss",
        $nomina,
        $correo,
        $contraseña,
        $nombre,
        $puesto,
        $direccion,
        $area,
        $status1,
        $planta,
        $rol,
        $nivel,
        $encargado_tic
    );

    // Preparar la consulta SQL para insertar los datos al historial
    $sql_insert_historial = "INSERT INTO historiales (nomina, nombre_usuario, actividad, tabla_afectada) 
                             VALUES (?, ?, ?, ?)";
    $stmt_insert_historial = $conn->prepare($sql_insert_historial);
    if (!$stmt_insert_historial) {
        die("Error al preparar la consulta: " . $conn->error);
    }
    $actividad = "$nombre1 registró a un usuario del sistema con número de nómina $nomina y nombre $nombre.";
    $tabla_afectada = "USUARIOS DEL SISTEMA";
    $stmt_insert_historial->bind_param("ssss", $nomina1, $nombre1, $actividad, $tabla_afectada);

    // Ejecutar las consultas
    $conn->begin_transaction();
    try {
        $stmt_insert_usuario->execute();
        $stmt_insert_historial->execute();
        $conn->commit();
        header("Location: 1.1.UsuariosComunes.php");
        exit();
    } catch (Exception $e) {
        $conn->rollback();
        echo "Error al registrar el usuario: " . $e->getMessage();
    }

    // Cerrar las declaraciones
    $stmt_insert_usuario->close();
    $stmt_insert_historial->close();
    $stmt_validacion->close();
}

// Cerrar la conexión a la base de datos
$conn->close();
?>
