<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['username'])) {
    echo "No se encontró ningún nombre de usuario en la sesión.";
    exit;
}
$username = $_SESSION['username'];

// Obtener datos del usuario que realiza la modificación
$sql = "SELECT nomina, nombre FROM usuarios WHERE correo = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
if (!$row = $result->fetch_assoc()) {
    echo "Error: Usuario no encontrado.";
    exit;
}

$nomina1 = $row['nomina'];
$nombre1 = $row['nombre'];

// Verificar si se ha enviado el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $campos_requeridos = [
        'servicetag', 'nombre', 'modelo', 'tipo', 'dominio', 'estado',
        'activo_fijo', 'ini_garantia', 'fin_garantia', 'fecha_adquisicion', 'marca', 
        'so', 'procesador', 'version_office', 'no_office', 'rom', 'ram', 
        'mac_lan', 'mac_wlan', 'direccion_ip', 'teamviewer', 'anydesk', 
        'no_responsiva', 'status_equipo', 'planta', 'usuario_asignado'
    ];

    // Verificar que todos los campos estén presentes
    foreach ($campos_requeridos as $campo) {
        if (!isset($_POST[$campo])) {
            echo "Falta el campo: $campo";
            exit;
        }
    }

    // Asignar valores de POST a variables
    extract($_POST);

    // Iniciar una transacción para asegurar la integridad
    $conn->begin_transaction();

    try {
        // Obtener datos actuales del equipo
        $sql_datos_antes = "SELECT * FROM equipos WHERE servicetag = ?";
        $stmt = $conn->prepare($sql_datos_antes);
        $stmt->bind_param("s", $servicetag);
        $stmt->execute();
        $result = $stmt->get_result();
        if (!$row = $result->fetch_assoc()) {
            throw new Exception("Error: Equipo no encontrado.");
        }

        // Función para registrar cambios en historiales
        function registrarHistorial($conn, $nomina1, $nombre1, $servicetag, $campo, $valorA, $valorN) {
            $actividad = "$nombre1 actualizó el campo $campo de '$valorA' a '$valorN' para el equipo con ServiceTag $servicetag";
            $sql1 = "INSERT INTO historiales (nomina, nombre_usuario, actividad, tabla_afectada) 
                     VALUES (?, ?, ?, 'EQUIPOS')";
            $sql2 = "INSERT INTO historiales_equipos (servicetag, actividad, tabla_afectada) 
                     VALUES (?, ?, 'EQUIPOS')";

            $stmt1 = $conn->prepare($sql1);
            $stmt2 = $conn->prepare($sql2);
            $stmt1->bind_param("sss", $nomina1, $nombre1, $actividad);
            $stmt2->bind_param("ss", $servicetag, $actividad);

            if (!$stmt1->execute() || !$stmt2->execute()) {
                throw new Exception("Error al registrar historial: " . $conn->error);
            }
        }

        // Comparar cada campo y registrar los cambios en el historial
        foreach ($campos_requeridos as $campo) {
            if ($_POST[$campo] != $row[$campo]) {
                registrarHistorial($conn, $nomina1, $nombre1, $servicetag, $campo, $row[$campo], $_POST[$campo]);
            }
        }

        // Actualizar los datos del equipo
        $sql_update = "UPDATE equipos SET nombre=?, modelo=?, tipo=?, dominio=?, estado=?, 
                       activo_fijo=?, ini_garantia=?, fin_garantia=?, fecha_adquisicion=?, 
                       marca=?, so=?, procesador=?, version_office=?, no_office=?, rom=?, ram=?, 
                       mac_lan=?, mac_wlan=?, direccion_ip=?, teamviewer=?, anydesk=?, 
                       no_responsiva=?, status_equipo=?, planta=?, usuario_asignado=? 
                       WHERE servicetag=?";
        $stmt = $conn->prepare($sql_update);
        $stmt->bind_param(
            "ssssssssssssssssssssssssss",
            $nombre, $modelo, $tipo, $dominio, $estado, $activo_fijo, 
            $ini_garantia, $fin_garantia, $fecha_adquisicion, $marca, $so, 
            $procesador, $version_office, $no_office, $rom, $ram, $mac_lan, 
            $mac_wlan, $direccion_ip, $teamviewer, $anydesk, $no_responsiva, 
            $status_equipo, $planta, $usuario_asignado, $servicetag
        );

        if (!$stmt->execute()) {
            throw new Exception("Error al actualizar equipo: " . $conn->error);
        }

        // Confirmar la transacción
        $conn->commit();

        // Redirigir al usuario
        header("Location: 2.1.Equipos.php");
        exit();
    } catch (Exception $e) {
        // Revertir la transacción en caso de error
        $conn->rollback();
        echo "Error: " . $e->getMessage();
    } finally {
        $stmt->close();
    }
} else {
    echo "No se ha enviado el formulario de actualización.";
}

$conn->close();
?>
