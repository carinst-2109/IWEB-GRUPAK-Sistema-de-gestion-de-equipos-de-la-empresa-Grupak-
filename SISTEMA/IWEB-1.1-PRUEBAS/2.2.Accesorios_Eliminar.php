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

// Obtener información del usuario
$sql = "SELECT nomina, nombre FROM usuarios_sistema WHERE correo = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$nomina1 = $row['nomina'];
$nombre1 = $row['nombre'];

// Obtener el número de serie del accesorio a eliminar
$id = $_GET['nserie'];

// Verificar si el accesorio existe antes de eliminarlo
$sql_tipo = "SELECT tipo, equipo_asignado FROM accesorios WHERE nserie = ?";
$stmt = $conn->prepare($sql_tipo);
$stmt->bind_param("s", $id); // Cambiar "i" por "s"
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $tipo = $row['tipo'];
    $equipo_asignado = $row['equipo_asignado'];

    // Preparar la consulta SQL para insertar los datos en el historial
    $sql1 = "INSERT INTO historiales (nomina, nombre_usuario, actividad, tabla_afectada) 
             VALUES (?, ?, ?, 'ACCESORIOS')";
    $stmt1 = $conn->prepare($sql1);
    $actividad = "$nombre1 dio de baja un accesorio de tipo $tipo con número de serie $id asignado al equipo con número de ServiceTag $equipo_asignado.";
    $stmt1->bind_param("sss", $nomina1, $nombre1, $actividad);
    $stmt1->execute();

    // Insertar en el historial del equipo
    $sql2 = "INSERT INTO historiales_equipos (servicetag, actividad, tabla_afectada) 
             VALUES (?, ?, 'ACCESORIOS')";
    $stmt2 = $conn->prepare($sql2);
    $actividad_equipo = "Se dio de baja (eliminó) un accesorio de tipo $tipo con número de serie $id asignado al equipo con número de ServiceTag $equipo_asignado.";
    $stmt2->bind_param("ss", $equipo_asignado, $actividad_equipo);
    $stmt2->execute();

    // Eliminar el accesorio
    $sql_delete = "DELETE FROM accesorios WHERE nserie = ?";
    $stmt_delete = $conn->prepare($sql_delete);
    $stmt_delete->bind_param("s", $id); // Cambiar "i" por "s"
    
    if ($stmt_delete->execute()) {
        header("Location: 2.1.Equipos_Editar.php?servicetag=" . $equipo_asignado);
        exit();
    } else {
        echo "Error al eliminar el accesorio: " . $conn->error;
    }

} else {
    echo "El accesorio con número de serie $id no existe.";
}

$stmt->close();
$conn->close();
?>
