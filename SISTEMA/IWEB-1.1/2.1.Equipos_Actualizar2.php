<?php
session_start();
include 'conexion.php';

// OBTENER DATOS DEL USUARIO QUE REALIZA MODIFICACIONES
if (isset($_SESSION['username'])) {
    $username = $_SESSION['username']; // Obtener el valor de $username de la sesión
} else {
    echo "No se encontró ningún nombre de usuario en la sesión.";
    exit; // Detener la ejecución si no hay sesión
}

$sql = "SELECT nomina, nombre FROM usuarios WHERE correo = ?";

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
    if (
        isset($_POST['servicetag']) && isset($_POST['nombre']) && isset($_POST['modelo']) && isset($_POST['tipo']) && isset($_POST['dominio']) && isset($_POST['estado']) && isset($_POST['activo_fijo'])
        && isset($_POST['ini_garantia']) && isset($_POST['fin_garantia']) && isset($_POST['fecha_adquisicion']) && isset($_POST['marca']) && isset($_POST['so'])
        && isset($_POST['procesador']) && isset($_POST['version_office']) && isset($_POST['no_office']) && isset($_POST['rom']) && isset($_POST['ram'])
        && isset($_POST['mac_lan']) && isset($_POST['mac_wlan']) && isset($_POST['direccion_ip']) && isset($_POST['teamviewer']) && isset($_POST['anydesk'])
        && isset($_POST['no_responsiva']) && isset($_POST['status_equipo']) && isset($_POST['planta']) && isset($_POST['usuario_asignado'])
    ) {
        // Obtenemos los datos enviados desde el formulario

        $servicetag = $_POST['servicetag'];
        $nombre = $_POST['nombre'];
        $modelo = $_POST['modelo'];
        $tipo = $_POST['tipo'];
        $dominio = $_POST['dominio'];
        $estado = $_POST['estado'];
        $activo_fijo = $_POST['activo_fijo'];
        $ini_garantia = $_POST['ini_garantia'];
        $fin_garantia = $_POST['fin_garantia'];
        $fecha_adquisicion = $_POST['fecha_adquisicion'];
        $marca = $_POST['marca'];
        $so = $_POST['so'];
        $procesador = $_POST['procesador'];
        $version_office = $_POST['version_office'];
        $no_office = $_POST['no_office'];
        $rom = $_POST['rom'];
        $ram = $_POST['ram'];
        $mac_lan = $_POST['mac_lan'];
        $mac_wlan = $_POST['mac_wlan'];
        $direccion_ip = $_POST['direccion_ip'];
        $teamviewer = $_POST['teamviewer'];
        $anydesk = $_POST['anydesk'];
        $no_responsiva = $_POST['no_responsiva'];
        $status_equipo = $_POST['status_equipo'];
        $planta = $_POST['planta'];
        $usuario_asignado = $_POST['usuario_asignado'];

        // OBTENER DATOS DEL EQUIPO ANTES DE ACTUALIZARLOS PARA REALIZAR UNA COMPARACION Y REGISTRARLO EN EL HSITORIAL DE LOS EQUIPOS
        $sql_datos_antes = "SELECT servicetag, nombre, modelo, tipo, dominio, estado, activo_fijo,
        ini_garantia, fin_garantia, fecha_adquisicion, marca, so, procesador, version_office,
       no_office, rom, ram, mac_lan, mac_wlan, direccion_ip,teamviewer, anydesk,
    no_responsiva,status_equipo, planta,usuario_asignado FROM equipos WHERE servicetag = ?";

        $stmt = $conn->prepare($sql_datos_antes);
        $stmt->bind_param("s", $servicetag);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        $servicetagA = $row['servicetag'];
        $nombreA = $row['nombre'];
        $modeloA = $row['modelo'];
        $tipoA = $row['tipo'];
        $dominioA = $row['dominio'];
        $estadoA = $row['estado'];
        $activo_fijoA = $row['activo_fijo'];
        $ini_garantiaA = $row['ini_garantia'];
        $fin_garantiaA = $row['fin_garantia'];
        $fecha_adquisicionA = $row['fecha_adquisicion'];
        $marcaA = $row['marca'];
        $soA = $row['so'];
        $procesadorA = $row['procesador'];
        $version_officeA = $row['version_office'];
        $no_officeA = $row['no_office'];
        $romA = $row['rom'];
        $ramA = $row['ram'];
        $mac_lanA = $row['mac_lan'];
        $mac_wlanA = $row['mac_wlan'];
        $direccion_ipA = $row['direccion_ip'];
        $teamviewerA = $row['teamviewer'];
        $anydeskA = $row['anydesk'];
        $no_responsivaA = $row['no_responsiva'];
        $status_equipoA = $row['status_equipo'];
        $plantaA = $row['planta'];
        $usuario_asignadoA = $row['usuario_asignado'];

        //CONSULTAS PARA REGISTRAR EN EL HISTORIAL
        if ($nombre != $nombreA) {
            // Preparar la consulta SQL para insertar los datos al historial
            $sql1 = "INSERT INTO historiales (nomina,nombre_usuario,actividad,tabla_afectada) VALUES ('$nomina1','$nombre1','$nombre1 actualizo el dato Nombre del sistema de $nombreA a $nombre al equipo con numero de ServiceTag $servicetag','EQUIPOS')";

            // Preparar la consulta SQL para insertar los datos al historial del equipo
            $sql2 = "INSERT INTO historiales_equipos (servicetag,actividad,tabla_afectada) VALUES ('$servicetag','El equipo con numero de ServiceTag  $servicetag se le modifico el dato Nombre del sistema de $nombreA a $nombre','EQUIPOS')";

            if ($conn->query($sql1) and $conn->query($sql2) === TRUE) {
            } else {
                echo "Error al registrar el equipo: " . $conn->error;
            }
        }

        if ($modelo != $modeloA) {
            // Preparar la consulta SQL para insertar los datos al historial
            $sql1 = "INSERT INTO historiales (nomina,nombre_usuario,actividad,tabla_afectada) VALUES ('$nomina1','$nombre1','$nombre1 actualizo el dato Modelo de $modeloA a $modelo al equipo con numero de ServiceTag $servicetag','EQUIPOS')";

            // Preparar la consulta SQL para insertar los datos al historial del equipo
            $sql2 = "INSERT INTO historiales_equipos (servicetag,actividad,tabla_afectada) VALUES ('$servicetag','El equipo con numero de ServiceTag  $servicetag se le modifico el dato Modelo de $modeloA a $modelo','EQUIPOS')";

            if ($conn->query($sql1) and $conn->query($sql2) === TRUE) {
            } else {
                echo "Error al registrar el equipo: " . $conn->error;
            }
        }

        if ($tipo != $tipoA) {
            // Preparar la consulta SQL para insertar los datos al historial
            $sql1 = "INSERT INTO historiales (nomina,nombre_usuario,actividad,tabla_afectada) VALUES ('$nomina1','$nombre1','$nombre1 actualizo el dato Tipo de $tipoA a $tipo al equipo con numero de ServiceTag $servicetag','EQUIPOS')";

            // Preparar la consulta SQL para insertar los datos al historial del equipo
            $sql2 = "INSERT INTO historiales_equipos (servicetag,actividad,tabla_afectada) VALUES ('$servicetag','El equipo con numero de ServiceTag  $servicetag se le modifico el dato Tipo de $tipoA a $tipo','EQUIPOS')";

            if ($conn->query($sql1) and $conn->query($sql2) === TRUE) {
            } else {
                echo "Error al registrar el equipo: " . $conn->error;
            }
        }

        if ($tipo != $tipoA) {
            // Preparar la consulta SQL para insertar los datos al historial
            $sql1 = "INSERT INTO historiales (nomina,nombre_usuario,actividad,tabla_afectada) VALUES ('$nomina1','$nombre1','$nombre1 actualizo el dato Tipo de $tipoA a $tipo al equipo con numero de ServiceTag $servicetag','EQUIPOS')";

            // Preparar la consulta SQL para insertar los datos al historial del equipo
            $sql2 = "INSERT INTO historiales_equipos (servicetag,actividad,tabla_afectada) VALUES ('$servicetag','El equipo con numero de ServiceTag  $servicetag se le modifico el dato Tipo de $tipoA a $tipo','EQUIPOS')";

            if ($conn->query($sql1) and $conn->query($sql2) === TRUE) {
            } else {
                echo "Error al registrar el equipo: " . $conn->error;
            }
        }


        // Preparamos la consulta SQL para actualizar el registro
        $sql = "UPDATE equipos SET nombre=?, modelo=?, tipo=?, dominio=?, estado=?, activo_fijo=?, ini_garantia=?, fin_garantia=?, fecha_adquisicion=?, marca=?,
        so=?, procesador=?, version_office=?, no_office=?, rom=?, ram=?, mac_lan=?, mac_wlan=?, direccion_ip=?, teamviewer=?, anydesk=?, no_responsiva=?, status_equipo=?, planta=?, usuario_asignado=?  WHERE servicetag=?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssssssssssssssssssssi", $nombre, $modelo, $tipo, $dominio, $estado, $activo_fijo, $ini_garantia, $fin_garantia, $fecha_adquisicion, $marca, $so, $procesador, $version_office, $no_office, $rom, $ram, $mac_lan, $mac_wlan, $direccion_ip, $teamviewer, $anydesk, $no_responsiva, $status_equipo, $planta, $usuario_asignado, $servicetag);

        // Ejecutamos la consulta SQL
        if ($stmt->execute()) {
            // Redirigimos de vuelta a la página principal después de la actualización
            header("Location: 2.1.Equipos.php");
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
