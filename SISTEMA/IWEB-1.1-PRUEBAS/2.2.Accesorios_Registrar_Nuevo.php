<?php
session_start();
include 'conexion.php';

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['username'])) {
    header("Location: login.php"); // Redirige a la página de login si no está autenticado
    exit();
}

// Verificar si hay una sesión activa
if (!isset($_SESSION['username'])) {
    echo "No se encontró ningún nombre de usuario en la sesión.";
    exit;
}

$username = $_SESSION['username'];

// Obtener datos del usuario que realiza la acción
$sql = "SELECT nomina, nombre, planta FROM usuarios_sistema WHERE correo = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$nomina1 = $row['nomina'];
$nombre1 = $row['nombre'];
$planta1 = $row['planta'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nserie = trim($_POST['nserie']);
    $tipo = trim($_POST['tipo']);
    $modelo = trim($_POST['modelo']);
    $marca = trim($_POST['marca']);
    $estado = trim($_POST['estado']);
    $comentarios = trim($_POST['comentarios']);
    $status_accesorio = trim($_POST['status_accesorio']);
    $equipo_asignado = trim($_POST['equipo_asignado']); // Aplicar trim aquí también

    // Iniciar transacción
    $conn->begin_transaction();

    try {
        // Insertar en la tabla accesorios
        $sql = "INSERT INTO accesorios (nserie, tipo, modelo, marca, estado, comentarios, status_accesorio, equipo_asignado) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssss", $nserie, $tipo, $modelo, $marca, $estado, $comentarios, $status_accesorio, $equipo_asignado);
        $stmt->execute();

        // Insertar en la tabla historiales
        $actividad = "$nombre1 registró un nuevo accesorio para el equipo con número de ServiceTag $equipo_asignado";
        $sql1 = "INSERT INTO historiales (nomina, nombre_usuario, actividad, tabla_afectada) 
                 VALUES (?, ?, ?, 'ACCESORIOS')";
        $stmt1 = $conn->prepare($sql1);
        $stmt1->bind_param("sss", $nomina1, $nombre1, $actividad);
        $stmt1->execute();

        // Insertar en la tabla historiales_equipos
        $actividad_equipo = "Se registró un accesorio $tipo para el equipo con número de ServiceTag $equipo_asignado";
        $sql2 = "INSERT INTO historiales_equipos (servicetag, actividad, tabla_afectada, planta, tipo) 
                 VALUES (?, ?, 'ACCESORIOS',?,'AGREGAR ACCESORIO')";
        $stmt2 = $conn->prepare($sql2);
        $stmt2->bind_param("sss", $equipo_asignado, $actividad_equipo, $planta1);
        $stmt2->execute();

        // Confirmar la transacción
        $conn->commit();

        // Redirigir con PRG
        header("Location: 2.1.Equipos_Editar.php?servicetag=" . $equipo_asignado);
        exit();
    } catch (Exception $e) {
        // Revertir cambios en caso de error
        $conn->rollback();
        echo "Error al registrar el accesorio: " . $e->getMessage();
    }

    $stmt->close();
}

$conn->close();

?>
