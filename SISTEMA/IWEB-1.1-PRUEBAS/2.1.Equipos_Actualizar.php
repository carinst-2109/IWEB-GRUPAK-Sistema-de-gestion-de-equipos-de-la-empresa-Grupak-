<?php
session_start();
include 'conexion.php';

// Verificar si existe una sesión activa
if (!isset($_SESSION['username'])) {
    echo "No se encontró ningún nombre de usuario en la sesión.";
    exit;
}
$username = $_SESSION['username'];

// Obtener datos del usuario que realiza la modificación
$sql = "SELECT nomina, nombre, planta FROM usuarios_sistema  WHERE correo = ?";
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
$planta1 = $row['planta'];

// Obtener datos del usuario que realiza la modificación
$sql = "SELECT nomina, nombre, planta FROM usuarios_sistema WHERE planta = ? AND encargado_tic = 'SI'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $planta1);
$stmt->execute();
$result = $stmt->get_result();
if (!$row = $result->fetch_assoc()) {
    echo "Error: Usuario no encontrado.";
    exit;
}

$nomina_TIC = $row['nomina'];
$nombre_TIC = $row['nombre'];
$planta_TIC = $row['planta'];



// Definir campos requeridos y etiquetas estéticas
$campos_requeridos = [
    'servicetag',
    'nombre',
    'modelo',
    'tipo',
    'dominio',
    'ubicacion',
    'activo_fijo',
    'ini_garantia',
    'fin_garantia',
    'fecha_adquisicion',
    'años_uso',
    'marca',
    'so',
    'procesador',
    'version_office',
    'no_office',
    'rom',
    'ram',
    'mac_lan',
    'mac_wlan',
    'direccion_ip',
    'ip_wlan',
    'ip_lan',
    'teamviewer',
    'anydesk',
    'localidad',
    'no_responsiva',
    'status_equipo',
    'usuario_asignado'
];

$etiquetas_campos = [
    'servicetag' => 'SERVICETAG',
    'nombre' => 'NOMBRE',
    'modelo' => 'MODELO',
    'tipo' => 'TIPO',
    'dominio' => 'DOMINIO',
    'ubicacion' => 'UBICACION',
    'activo_fijo' => 'ACTIVO FIJO',
    'ini_garantia' => 'INICIO DE GARANTIA',
    'fin_garantia' => 'FIN DE GARANTIA',
    'fecha_adquisicion' => 'FECHA DE ADQUISICION',
    'años_uso' => 'AÑOS DE USO',
    'marca' => 'MARCA',
    'so' => 'SISTEMA OPERATIVO',
    'procesador' => 'PROCESADOR',
    'version_office' => 'VERSION DE OFFICE',
    'no_office' => 'LICENCIA DE OFFICE',
    'rom' => 'MEMORIA INTERNA',
    'ram' => 'RAM',
    'mac_lan' => 'MAC LAN',
    'mac_wlan' => 'MAC WLAN',
    'direccion_ip' => 'DIRECCION IP',
    'ip_wlan' => 'DIRECCION IP WLAN',
    'ip_lan' => 'DIRECCION IP LAN',
    'teamviewer' => 'TEAMVIEWER',
    'anydesk' => 'ANYDESK',
    'localidad' => 'LOCALIDAD',
    'no_responsiva' => 'NUMERO DE RESPONSIVA',
    'status_equipo' => 'STATUS EQUIPO',
    'usuario_asignado' => 'USUARIO ASIGNADO',
];

// Verificar si se ha enviado el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verificar que todos los campos estén presentes
    foreach ($campos_requeridos as $campo) {
        if (!isset($_POST[$campo])) {
            echo "Falta el campo: " . $etiquetas_campos[$campo];
            exit;
        }
    }

    // Asignar valores de POST a variables
    extract($_POST);

    // Iniciar una transacción
    $conn->begin_transaction();

    try {
        // Obtener los datos actuales del equipo
        $sql_datos_antes = "SELECT * FROM equipos WHERE servicetag = ?";
        $stmt = $conn->prepare($sql_datos_antes);
        $stmt->bind_param("s", $servicetag);
        $stmt->execute();
        $result = $stmt->get_result();
        if (!$row = $result->fetch_assoc()) {
            throw new Exception("Error: Equipo no encontrado.");
        }

        if ($status_equipo == 'RESGUARDO BACKUP' || $status_equipo == 'RESGUARDO RECICLON') {


            if ($usuario_asignado<>$nomina_TIC) {
                echo "<script>
                    alert('EL STATUS DEL EQUIPO NO PUDO CAMBIAR A \"RESGUARDO TIC\" O \"RESGUARDO RECICLON\", SELECCIONA COMO USUARIO ASIGNADO AL ENCARGADO TIC DE LA PLANTA $planta1 EL CUAL ES $nombre_TIC CON NUMERO DE NOMINA $nomina_TIC.');
                    history.back();
                </script>";
                exit();
            } else {
                // Función para registrar cambios en el historial
                function registrarHistorial($conn, $nomina1, $nombre1, $planta1, $servicetag, $campo, $valorA, $valorN, $etiqueta)
                {
                    $actividad = "$nombre1 actualizó el campo '$etiqueta' de '$valorA' a '$valorN' para el equipo con ServiceTag $servicetag";
                    $actividad2 = "Se actualizó el campo '$etiqueta' de '$valorA' a '$valorN' para el equipo con ServiceTag $servicetag por el usuario con nomina: $nomina1 y nombre: $nombre1";
                    $sql1 = "INSERT INTO historiales (nomina, nombre_usuario, actividad, tabla_afectada) 
                     VALUES (?, ?, ?, 'EQUIPOS')";
                    $sql2 = "INSERT INTO historiales_equipos (servicetag, actividad, tabla_afectada, planta, tipo) 
                     VALUES (?, ?, 'EQUIPOS',?,?)";

                    $stmt1 = $conn->prepare($sql1);
                    $stmt2 = $conn->prepare($sql2);
                    $stmt1->bind_param("sss", $nomina1, $nombre1, $actividad);
                    $stmt2->bind_param("ssss", $servicetag, $actividad2, $planta1, $etiqueta);

                    if (!$stmt1->execute() || !$stmt2->execute()) {
                        throw new Exception("Error al registrar historial: " . $conn->error);
                    }
                }

                // Comparar cada campo y registrar los cambios en el historial
                foreach ($campos_requeridos as $campo) {
                    if ($_POST[$campo] != $row[$campo]) {
                        $etiqueta = $etiquetas_campos[$campo];
                        registrarHistorial($conn, $nomina1, $nombre1, $planta1, $servicetag, $campo, $row[$campo], $_POST[$campo], $etiqueta);
                    }
                }

                // Actualizar los datos del equipo
                $sql_update = "UPDATE equipos SET nombre=?, modelo=?, tipo=?, dominio=?, ubicacion=?, 
                       activo_fijo=?, ini_garantia=?, fin_garantia=?, fecha_adquisicion=?, años_uso=?, 
                       marca=?, so=?, procesador=?, version_office=?, no_office=?, rom=?, ram=?, 
                       mac_lan=?, mac_wlan=?, direccion_ip=?, ip_wlan=?, ip_lan=?, teamviewer=?, localidad=?, anydesk=?, 
                       no_responsiva=?, status_equipo=?, usuario_asignado=? 
                       WHERE servicetag=?";
                $stmt = $conn->prepare($sql_update);
                $stmt->bind_param(
                    "sssssssssssssssssssssssssssss",
                    $nombre,
                    $modelo,
                    $tipo,
                    $dominio,
                    $ubicacion,
                    $activo_fijo,
                    $ini_garantia,
                    $fin_garantia,
                    $fecha_adquisicion,
                    $años_uso,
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
                    $localidad,
                    $anydesk,
                    $no_responsiva,
                    $status_equipo,
                    $usuario_asignado,
                    $servicetag
                );

                if (!$stmt->execute()) {
                    throw new Exception("Error al actualizar equipo: " . $conn->error);
                }

                // Confirmar la transacción
                $conn->commit();

                // Redirigir al usuario
                header("Location: 2.1.Equipos_Editar.php?servicetag=" . $servicetag);
                exit();
            }
        } else {

            // Función para registrar cambios en el historial
            function registrarHistorial($conn, $nomina1, $nombre1, $planta1, $servicetag, $campo, $valorA, $valorN, $etiqueta)
            {
                $actividad = "$nombre1 actualizó el campo '$etiqueta' de '$valorA' a '$valorN' para el equipo con ServiceTag $servicetag";
                $actividad2 = "Se actualizó el campo '$etiqueta' de '$valorA' a '$valorN' para el equipo con ServiceTag $servicetag por el usuario con nomina: $nomina1 y nombre: $nombre1";
                $sql1 = "INSERT INTO historiales (nomina, nombre_usuario, actividad, tabla_afectada) 
                     VALUES (?, ?, ?, 'EQUIPOS')";
                $sql2 = "INSERT INTO historiales_equipos (servicetag, actividad, tabla_afectada, planta, tipo) 
                     VALUES (?, ?, 'EQUIPOS',?,?)";

                $stmt1 = $conn->prepare($sql1);
                $stmt2 = $conn->prepare($sql2);
                $stmt1->bind_param("sss", $nomina1, $nombre1, $actividad);
                $stmt2->bind_param("ssss", $servicetag, $actividad2, $planta1, $etiqueta);

                if (!$stmt1->execute() || !$stmt2->execute()) {
                    throw new Exception("Error al registrar historial: " . $conn->error);
                }
            }

            // Comparar cada campo y registrar los cambios en el historial
            foreach ($campos_requeridos as $campo) {
                if ($_POST[$campo] != $row[$campo]) {
                    $etiqueta = $etiquetas_campos[$campo];
                    registrarHistorial($conn, $nomina1, $nombre1, $planta1, $servicetag, $campo, $row[$campo], $_POST[$campo], $etiqueta);
                }
            }

            // Actualizar los datos del equipo
            $sql_update = "UPDATE equipos SET nombre=?, modelo=?, tipo=?, dominio=?, ubicacion=?, 
                       activo_fijo=?, ini_garantia=?, fin_garantia=?, fecha_adquisicion=?, años_uso=?,
                       marca=?, so=?, procesador=?, version_office=?, no_office=?, rom=?, ram=?, 
                       mac_lan=?, mac_wlan=?, direccion_ip=?, ip_wlan=?, ip_lan=?, teamviewer=?, localidad=?, anydesk=?, 
                       no_responsiva=?, status_equipo=?, usuario_asignado=? 
                       WHERE servicetag=?";
            $stmt = $conn->prepare($sql_update);
            $stmt->bind_param(
                "sssssssssssssssssssssssssssss",
                $nombre,
                $modelo,
                $tipo,
                $dominio,
                $ubicacion,
                $activo_fijo,
                $ini_garantia,
                $fin_garantia,
                $fecha_adquisicion,
                $años_uso,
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
                $localidad,
                $anydesk,
                $no_responsiva,
                $status_equipo,
                $usuario_asignado,
                $servicetag
            );

            if (!$stmt->execute()) {
                throw new Exception("Error al actualizar equipo: " . $conn->error);
            }

            // Confirmar la transacción
            $conn->commit();

            // Redirigir al usuario
            header("Location: 2.1.Equipos_Editar.php?servicetag=" . $servicetag);
            exit();


        }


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