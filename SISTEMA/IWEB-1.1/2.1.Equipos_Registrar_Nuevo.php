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
    $servicetag = $_POST['servicetag'] ?? '';
    $nombre = $_POST['nombre'] ?? '';
    $modelo = $_POST['modelo'] ?? '';
    $tipo = $_POST['tipo'] ?? '';
    $dominio = $_POST['dominio'] ?? '';
    $ubicacion = $_POST['ubicacion'] ?? '';
    $activo_fijo = $_POST['activo_fijo'] ?? '';
    $ini_garantia = $_POST['ini_garantia'] ?? '';
    $fin_garantia = $_POST['fin_garantia'] ?? '';
    $fecha_adquisicion = $_POST['fecha_adquisicion'] ?? '';
    $marca = $_POST['marca'] ?? '';
    $so = $_POST['so'] ?? '';
    $procesador = $_POST['procesador'] ?? '';
    $version_office = $_POST['version_office'] ?? '';
    $no_office = $_POST['no_office'] ?? '';
    $rom = $_POST['rom'] ?? '';
    $ram = $_POST['ram'] ?? '';
    $mac_lan = $_POST['mac_lan'] ?? '';
    $mac_wlan = $_POST['mac_wlan'] ?? '';
    $direccion_ip = $_POST['direccion_ip'] ?? '';
    $ip_wlan = $_POST['ip_wlan'] ?? '';
    $ip_lan = $_POST['ip_lan'] ?? '';
    $teamviewer = $_POST['teamviewer'] ?? '';
    $anydesk = $_POST['anydesk'] ?? '';
    $no_responsiva = $_POST['no_responsiva'] ?? '';
    $status_equipo = $_POST['status_equipo'] ?? '';
    $planta = $_POST['planta'] ?? '';
    $localidad = $_POST['localidad'] ?? '';
    $usuario_asignado = $_POST['usuario_asignado'] ?? '';

    $sql = "SELECT numeror FROM equipos WHERE planta = ? ORDER BY fecha_registro DESC LIMIT 1";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Error al preparar la consulta: " . $conn->error);
    }
    $stmt->bind_param("s", $planta);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $numero_responsiva = (int) $row['numeror'] + 1;
    } else {
        $numero_responsiva = 1;
    }

    $numero_responsiva = str_pad($numero_responsiva, 3, '0', STR_PAD_LEFT);

    $sufijos = [
        'CUERNAVACA' => 'C',
        'HIDALGO' => 'HC',
        'TOLUCA' => 'T',
        'CORPORATIVO' => 'CO',
        'ABASTECIMIENTOS' => 'AB'
        //'HIDALGO PAPEL' => 'HP',
        //'HIDALGO CORRUGADO' => 'HC',
        //'HIDALGO EMPAQUES DE VALOR' => 'HEP',
        //'ABASTECIMIENTO CUAUTITLAN' => 'AC',
        //'ABASTECIMIENTO PUEBLA' => 'AP',
        //'ABASTECIMIENTO QUERETARO' => 'AQ',
        //'ABASTECIMIENTO SAN LUIS' => 'ASL',
        //'ABASTECIMIENTO SANTA CLARA' => 'ASC',
        //'ABASTECIMIENTO TOLUCA' => 'AT'
    ];

    $no_responsiva1 = $numero_responsiva . ($sufijos[$planta] ?? '');

    if ($planta != $planta1) {
        echo "<script>
                alert('No puedes agregar equipos de otra planta, solo de la planta $planta1');
                history.back();
              </script>";
        exit();
    }

    $sql_validacion_existencia = "SELECT * FROM equipos WHERE servicetag = ?";
    $stmt = $conn->prepare($sql_validacion_existencia);
    if (!$stmt) {
        die("Error al preparar la consulta: " . $conn->error);
    }
    $stmt->bind_param("s", $servicetag);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<script>
                alert('EL EQUIPO NO SE PUDO REGISTRAR - El SERVICETAG ya existe dentro del sistema por favor intente con otro');
                history.back();
              </script>";
        exit();
    }

    $sql_insert_equipo = "INSERT INTO equipos (servicetag, nombre, modelo, tipo, dominio, ubicacion, activo_fijo, ini_garantia, fin_garantia, fecha_adquisicion, marca, so, procesador, version_office, no_office, rom, ram, mac_lan, mac_wlan, direccion_ip,ip_wlan,ip_lan, teamviewer, anydesk, no_responsiva, status_equipo, planta, localidad, usuario_asignado, numeror) 
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt_insert_equipo = $conn->prepare($sql_insert_equipo);
    if (!$stmt_insert_equipo) {
        die("Error al preparar la consulta: " . $conn->error);
    }
    $stmt_insert_equipo->bind_param(
        "ssssssssssssssssssssssssssssss",
        $servicetag,
        $nombre,
        $modelo,
        $tipo,
        $dominio,
        $ubicacion,
        $activo_fijo,
        $ini_garantia,
        $fin_garantia,
        $fecha_adquisicion,
        $marca,
        $so,
        $procesador,
        $version_office,
        $no_office,
        $rom,
        $ram,
        $mac_lan,
        $mac_wlan,
        $direccion_ip,
        $ip_wlan,
        $ip_lan,
        $teamviewer,
        $anydesk,
        $no_responsiva1,
        $status_equipo,
        $planta,
        $localidad,
        $usuario_asignado,
        $numero_responsiva
    );

    $sql_insert_historial = "INSERT INTO historiales (nomina, nombre_usuario, actividad, tabla_afectada) 
                             VALUES (?, ?, ?, 'EQUIPOS')";
    $stmt_insert_historial = $conn->prepare($sql_insert_historial);
    if (!$stmt_insert_historial) {
        die("Error al preparar la consulta: " . $conn->error);
    }
    $actividad = "$nombre1 registró a un equipo con número de ServiceTag $servicetag";
    $stmt_insert_historial->bind_param("sss", $nomina1, $nombre1, $actividad);

    $sql_insert_historial_equipo = "INSERT INTO historiales_equipos (servicetag, actividad, tabla_afectada, planta, tipo) 
                                    VALUES (?, ?, 'EQUIPOS', ?, 'ALTA')";
    $stmt_insert_historial_equipo = $conn->prepare($sql_insert_historial_equipo);
    if (!$stmt_insert_historial_equipo) {
        die("Error al preparar la consulta: " . $conn->error);
    }
    $actividad_equipo = "El equipo con numero de ServiceTag $servicetag se dio de alta en la planta $planta por el usuario nomina: $nomina1 y nombre: $nombre1";
    $stmt_insert_historial_equipo->bind_param("sss", $servicetag, $actividad_equipo, $planta);

    $conn->begin_transaction();
    try {
        $stmt_insert_equipo->execute();
        $stmt_insert_historial->execute();
        $stmt_insert_historial_equipo->execute();
        $conn->commit();
        header("Location: 2.2.Accesorios_Agregar_Equipo.php?servicetag=" . $servicetag);
        exit();
    } catch (Exception $e) {
        $conn->rollback();
        echo "Error al registrar el equipo: " . $e->getMessage();
    }

    $stmt_insert_equipo->close();
    $stmt_insert_historial->close();
    $stmt_insert_historial_equipo->close();
}

$conn->close();
?>
