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


// Verificar si se ha enviado el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Incluir el archivo de conexión a la base de datos

    // Recibir los datos del formulario

    $servicetag = $_POST['servicetag'];
    $nombre = $_POST['nombre'];
    $modelo = $_POST['modelo'];
    $tipo = $_POST['tipo'];
    $dominio = $_POST['dominio'];
    $ubicacion = $_POST['ubicacion'];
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

    $sql = "SELECT numeror FROM equipos WHERE planta = '$planta' ORDER BY fecha_registro DESC LIMIT 1";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {

        $sql = "SELECT numeror FROM equipos WHERE planta = ? ORDER BY fecha_registro DESC LIMIT 1";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $planta);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        $numero_responsiva  = (int) $row['numeror'];
        $numero_responsiva  = $numero_responsiva + 1;
    } else {
        $numero_responsiva = 1;
    }

    // Ajustar el número de ceros dependiendo del valor de $numero_responsiva
    if ($numero_responsiva < 10) {
        $numero_responsiva = '00' . $numero_responsiva; // Unidades
    } elseif ($numero_responsiva < 100) {
        $numero_responsiva = '0' . $numero_responsiva; // Decenas
    }

    // Asignar el sufijo según la planta
    if ($planta == 'CUERNAVACA') {
        $no_responsiva1 = (string) $numero_responsiva . 'C';
    } else if ($planta == 'TOLUCA') {
        $no_responsiva1 = (string) $numero_responsiva . 'T';
    } else if ($planta == 'CORPORATIVO') {
        $no_responsiva1 = (string) $numero_responsiva . 'CO';
    } else if ($planta == 'HIDALGO PAPEL') {
        $no_responsiva1 = (string) $numero_responsiva . 'HP';
    } else if ($planta == 'HIDALGO CORRUGADO') {
        $no_responsiva1 = (string) $numero_responsiva . 'HC';
    } else if ($planta == 'HIDALGO EMPAQUES DE VALOR') {
        $no_responsiva1 = (string) $numero_responsiva . 'HEP';
    } else if ($planta == 'ABASTECIMIENTO CUAUTITLAN') {
        $no_responsiva1 = (string) $numero_responsiva . 'AC';
    } else if ($planta == 'ABASTECIMIENTO PUEBLA') {
        $no_responsiva1 = (string) $numero_responsiva . 'AP';
    } else if ($planta == 'ABASTECIMIENTO QUERETARO') {
        $no_responsiva1 = (string) $numero_responsiva . 'AQ';
    } else if ($planta == 'ABASTECIMIENTO SAN LUIS') {
        $no_responsiva1 = (string) $numero_responsiva . 'ASL';
    } else if ($planta == 'ABASTECIMIENTO SANTA CLARA') {
        $no_responsiva1 = (string) $numero_responsiva . 'ASC';
    } else if ($planta == 'ABASTECIMIENTO TOLUCA') {
        $no_responsiva1 = (string) $numero_responsiva . 'ASC';
    }

    if ($planta != $planta1) {
        echo "<script>
                alert('No puedes agregar equipos de otra planta, solo de la planta $planta1');
                history.back();
              </script>";
        exit(); // Detiene la ejecución aquí
    } else {


        $sql_validacion_existencia = "SELECT * FROM equipos WHERE servicetag = '$servicetag'";
        $result1 = $conn->query($sql_validacion_existencia);

        if ($result1->num_rows > 0) {
            echo "<script>alert('EL EQUIPO NO SE PUDO REGISTRAR - El SERVICETAG ya existe dentro del sistema por favor intente con otro');</script>";
            echo "<script>window.location.href = '1.1.UsuariosComunes_Agregar.php';</script>";
            exit();
        } else {

            // Preparar la consulta SQL para insertar los datos

            $sql = "INSERT INTO equipos (servicetag, nombre, modelo, tipo, dominio, ubicacion, activo_fijo, ini_garantia, fin_garantia, fecha_adquisicion, marca, so, procesador, version_office, no_office, rom, ram, mac_lan, mac_wlan, direccion_ip, teamviewer, anydesk, no_responsiva,status_equipo, planta, usuario_asignado,numeror) 
        VALUES ('$servicetag','$nombre','$modelo','$tipo','$dominio','$ubicacion','$activo_fijo','$ini_garantia','$fin_garantia','$fecha_adquisicion','$marca','$so','$procesador','$version_office','$no_office','$rom','$ram','$mac_lan','$mac_wlan','$direccion_ip','$teamviewer','$anydesk','$no_responsiva1','$status_equipo','$planta','$usuario_asignado','$numero_responsiva')";

            // Preparar la consulta SQL para insertar los datos al historial
            $sql1 = "INSERT INTO historiales (nomina,nombre_usuario,actividad,tabla_afectada) VALUES ('$nomina1','$nombre1','$nombre1 registro a un equipo con numero de ServiceTag $servicetag','EQUIPOS')";

            // Preparar la consulta SQL para insertar los datos al historial del equipo
            $sql2 = "INSERT INTO historiales_equipos (servicetag,actividad,tabla_afectada,planta,tipo) VALUES ('$servicetag','El equipo con numero de ServiceTag  $servicetag se dio de alta en la planta $planta por el usuario nomina: $nomina1 y nombre: $nombre1','EQUIPOS','$planta','ALTA')";


            // Ejecutar la consulta SQL
            if ($conn->query($sql) and $conn->query($sql1) and $conn->query($sql2) === TRUE) {
                header("Location: 2.1.Equipos.php");
                exit();
            } else {
                echo "Error al registrar el equipo: " . $conn->error;
            }
        }
    }

    // Cerrar la conexión a la base de datos
    $conn->close();
}
