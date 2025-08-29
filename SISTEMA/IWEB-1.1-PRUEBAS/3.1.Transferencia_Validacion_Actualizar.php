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

// Verificamos si se ha enviado el formulario de actualización
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verificamos si se han recibido todos los campos necesarios
    if (isset($_POST['ntranferencia']) && isset($_POST['usuario_recibido']) && isset($_POST['nombre_urecibido']) && isset($_POST['comentarios']) && isset($_POST['equipo_enviar']) && isset($_POST['localidad_enviar']) && isset($_POST['planta_enviar'])) {
        // Obtenemos los datos enviados desde el formulario

        $planta_enviar = $_POST['planta_enviar'];
        $localidad_enviar = $_POST['localidad_enviar'];
        $equipo_enviar = $_POST['equipo_enviar'];
        $ntranferencia = $_POST['ntranferencia'];
        $usuario_recibido = $_POST['usuario_recibido'];
        $nombre_urecibido = $_POST['nombre_urecibido'];
        $comentarios = $_POST['comentarios'];

        $sql_tipo = "SELECT usuario_responsable, nombre_usuario, planta_origen, localidad_origen FROM tranferencias WHERE ntranferencia = ?";

        $stmt = $conn->prepare($sql_tipo);
        $stmt->bind_param("s", $ntranferencia);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        $usuario_responsable = $row['usuario_responsable'];
        $nombre_usuario = $row['nombre_usuario'];
        $planta_origen = $row['planta_origen'];
        $localidad_origen = $row['localidad_origen'];

        // Obtener datos del encargado TIC
        $sql = "SELECT nomina, nombre, puesto FROM usuarios_sistema WHERE planta = ? AND encargado_tic='SI'";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $planta_enviar);
        $stmt->execute();
        $result = $stmt->get_result();
        if (!$row = $result->fetch_assoc()) {
            echo "Error: Usuario Encargado TIC no encontrado.";
            exit;
        }

        $nomina_encargadoTIC = $row['nomina'];
        $nombre_encargadoTIC = $row['nombre'];
        $puesto_encargadoTIC = $row['puesto'];

        // Preparar la consulta SQL para insertar los datos al historial
        $sql1 = "INSERT INTO historiales (nomina,nombre_usuario,actividad,tabla_afectada) VALUES ('$nomina1','$nombre1','$nombre1 acepto la transferencia con el numero $ntranferencia, transferencia se origino en la planta $planta_origen en la localidad $localidad_origen hecha por el usuario $usuario_responsable $nombre_usuario, el equipo fue asignado al encargado TIC $nombre_encargadoTIC de la planta $planta_enviar.','TRANSFERENCIAS')";

        // Preparar la consulta SQL para insertar los datos al historial del equipo
        $sql2 = "INSERT INTO historiales_equipos (servicetag,actividad,tabla_afectada,planta,tipo) VALUES ('$equipo_enviar','Se ha recibido el equipo $equipo_enviar en la planta $planta_enviar en la localidad $localidad_enviar, el equipo fue asignado al encargado TIC $nombre_encargadoTIC de la planta $planta_enviar.','TRANSFERENCIAS','$planta1','TRANSFERENCIA VALIDADA')";


        // Preparamos la consulta SQL para actualizar el registro
        $sql = "UPDATE tranferencias SET usuario_recibido=?, nombre_urecibido=?, comentarios=?, fecha_llegada = current_timestamp(),status_transferencia = 'FINALIZADA' WHERE ntranferencia =?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $usuario_recibido, $nombre_urecibido, $comentarios, $ntranferencia);

        $sql3 = "UPDATE equipos SET status_equipo='EN USO', planta='$planta_enviar', localidad='$localidad_enviar',usuario_asignado = '$nomina_encargadoTIC' WHERE servicetag='$equipo_enviar'";

        // Ejecutamos la consulta SQL
        if ($stmt->execute() and $conn->query($sql1) === TRUE and $conn->query($sql2) === TRUE and $conn->query($sql3)  === TRUE) {
            // Redirigimos de vuelta a la página principal después de la actualización
            header("Location: 3.1.Transferencias.php");
            exit();
        } else {
            echo "Error al actualizar la transferencia: " . $conn->error;
        }

        $stmt->close();
    } else {
        echo "No se han recibido todos los campos necesarios para actualizar el usuario.";
    }
} else {
    echo "No se ha enviado el formulario de actualización.";
}

$conn->close();
