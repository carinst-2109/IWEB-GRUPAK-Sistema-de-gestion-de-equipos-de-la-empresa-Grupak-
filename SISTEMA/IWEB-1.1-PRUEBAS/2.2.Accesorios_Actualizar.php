<?php
session_start();
include 'conexion.php';

// Verificar si hay una sesión activa
if (isset($_SESSION['username'])) {
    $username = $_SESSION['username']; // Obtener el valor de $username de la sesión
} else {
    echo "No se encontró ningún nombre de usuario en la sesión.";
    exit;
}

// Obtener los datos del usuario que realiza la modificación
$sql = "SELECT nomina, nombre FROM usuarios_sistema WHERE correo = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$nomina1 = $row['nomina'];
$nombre1 = $row['nombre'];

// Función para formatear los nombres de los campos
function formatearCampo($campo) {
    $campo = str_replace('_', ' ', $campo); // Reemplazar guiones bajos por espacios
    return ucwords($campo); // Capitalizar cada palabra
}

// Verificar si se ha enviado el formulario de actualización
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['nserie'], $_POST['tipo'], $_POST['modelo'], 
              $_POST['marca'], $_POST['estado'], $_POST['comentarios'], 
              $_POST['status_accesorio'], $_POST['equipo_asignado'])) {

        // Asignar los valores del formulario a variables
        $nserie = $_POST['nserie'];
        $tipo = $_POST['tipo'];
        $modelo = $_POST['modelo'];
        $marca = $_POST['marca'];
        $estado = $_POST['estado'];
        $comentarios = $_POST['comentarios'];
        $status_accesorio = $_POST['status_accesorio'];
        $equipo_asignado = $_POST['equipo_asignado'];

        // Obtener los datos actuales del accesorio
        $sql_datos_antes = "SELECT * FROM accesorios WHERE nserie = ?";
        $stmt = $conn->prepare($sql_datos_antes);
        $stmt->bind_param("s", $nserie);
        $stmt->execute();
        $result = $stmt->get_result();

        if (!$row = $result->fetch_assoc()) {
            echo "Error: Accesorio no encontrado.";
            exit;
        }

        // Función para registrar cambios en los historiales
        function registrarHistoriales($conn, $nomina1, $nombre1, $nserie, $tipo, $campo, $valorA, $valorN, $equipo_asignado) {
            $campoFormateado = formatearCampo($campo); // Formatear el nombre del campo
            $actividad1 = "$nombre1 actualizó el campo '$campoFormateado' del accesorio '$tipo' con número de serie '$nserie' de '$valorA' a '$valorN' asignado al equipo $equipo_asignado.";
            $actividad2 = "Se actualizó el campo '$campoFormateado' del accesorio '$tipo' con número de serie '$nserie' de '$valorA' a '$valorN' asignado al equipo $equipo_asignado.";

            // Insertar en la tabla historiales
            $sql_historial = "INSERT INTO historiales (nomina, nombre_usuario, actividad, tabla_afectada) 
                              VALUES (?, ?, ?, 'ACCESORIOS')";
            $stmt_historial = $conn->prepare($sql_historial);
            $stmt_historial->bind_param("sss", $nomina1, $nombre1, $actividad1);

            // Insertar en la tabla historiales_equipos
            $sql_historial_equipos = "INSERT INTO historiales_equipos (servicetag, actividad, tabla_afectada) 
                                      VALUES (?, ?, 'ACCESORIOS')";
            $stmt_historial_equipos = $conn->prepare($sql_historial_equipos);
            $stmt_historial_equipos->bind_param("ss", $nserie, $actividad2);

            // Ejecutar ambas consultas y verificar errores
            if (!$stmt_historial->execute() || !$stmt_historial_equipos->execute()) {
                throw new Exception("Error al registrar en historiales: " . $conn->error);
            }
        }

        // Comparar los campos y registrar cambios
        $campos = ['tipo', 'modelo', 'marca', 'estado', 'comentarios', 'status_accesorio', 'equipo_asignado'];
        foreach ($campos as $campo) {
            if (trim($_POST[$campo]) !== trim($row[$campo])) {
                registrarHistoriales($conn, $nomina1, $nombre1, $nserie, $tipo, $campo, $row[$campo], $_POST[$campo], $equipo_asignado);
            }
        }

        // Preparar la consulta de actualización
        $sql_update = "UPDATE accesorios SET tipo=?, modelo=?, marca=?, estado=?, comentarios=?, status_accesorio=?, equipo_asignado=? 
                       WHERE nserie=?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param("ssssssss", $tipo, $modelo, $marca, $estado, $comentarios, $status_accesorio, $equipo_asignado, $nserie);

        // Ejecutar la consulta de actualización
        if ($stmt_update->execute()) {
            header("Location: 2.1.Equipos_Editar.php?servicetag=" . $equipo_asignado);
            exit();
        } else {
            echo "Error al actualizar el accesorio: " . $conn->error;
        }

        $stmt_update->close();
    } else {
        echo "No se han recibido todos los campos necesarios para actualizar el accesorio.";
    }
} else {
    echo "No se ha enviado el formulario de actualización.";
}

$conn->close();
?>
