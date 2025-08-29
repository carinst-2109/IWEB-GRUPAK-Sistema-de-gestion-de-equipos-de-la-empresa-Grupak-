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

$id = $_GET['ntranferencia'];

$sql_tipo = "SELECT usuario_responsable, nombre_usuario, planta_origen, equipo_enviar, usuario_recibido, nombre_urecibido FROM tranferencias WHERE ntranferencia = ?";

$stmt = $conn->prepare($sql_tipo);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$usuario_responsable = $row['usuario_responsable'];
$nombre_usuario = $row['nombre_usuario'];
$planta_origen = $row['planta_origen'];
$equipo_enviar = $row['equipo_enviar'];
$usuario_recibido = $row['usuario_recibido'];
$nombre_urecibido = $row['nombre_urecibido'];


// Preparar la consulta SQL para insertar los datos al historial
$sql1 = "INSERT INTO historiales (nomina,nombre_usuario,actividad,tabla_afectada) VALUES ('$nomina1','$nombre1','$nombre1 cancelo la transferencia con el numero $id, transferencia se origino en la planta $planta_origen hecha por el usuario $usuario_responsable $nombre_usuario.','TRANSFERENCIAS')";

// Preparar la consulta SQL para insertar los datos al historial del equipo
$sql2 = "INSERT INTO historiales_equipos (servicetag,actividad,tabla_afectada,planta,tipo) VALUES ('$equipo_enviar','Se cancelo la transferencia del equipo $equipo_enviar, el equipo volvera a su planta de origen $planta_origen la cancelacion fue hecha en la planta $planta1 por $nombre1.','TRANSFERENCIAS','$planta1','TRANSFERENCIA CANCELADA')";

$sql3 = "UPDATE equipos SET status_equipo='RESGUARDO TIC', planta='$planta_origen' WHERE servicetag='$equipo_enviar'";

$sql = "UPDATE tranferencias SET usuario_recibido='$usuario_recibido', nombre_urecibido= '$nombre_urecibido', comentarios='EL USUARIO $nomina1 $nombre1 CANCELO LA TRANSFERENCIA', fecha_llegada = current_timestamp(),status_transferencia = 'CANCELADA' WHERE ntranferencia =?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute() and $conn->query($sql1) === TRUE and $conn->query($sql2) === TRUE and $conn->query($sql3) === TRUE ) {
    header("Location: 3.1.Transferencias.php");
    exit();
} else {
    echo "Error al eliminar el equipo: " . $conn->error;
}

$stmt->close();
$conn->close();
?>