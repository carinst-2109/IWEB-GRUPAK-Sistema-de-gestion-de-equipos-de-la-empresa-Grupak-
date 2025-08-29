<?php
session_start();
require_once 'conexion.php';

// Si el usuario ya inició sesión, redirigir a 1.PaginaInicio.php
if (isset($_SESSION['username'])) {
    header("Location: 1.PaginaInicio.php");
    exit();
}


// Obtener datos del formulario y sanitizarlos
$username = isset($_POST["correo"]) ? trim($_POST["correo"]) : null;
$password = isset($_POST["contraseña"]) ? trim($_POST["contraseña"]) : null;

if (empty($username) || empty($password)) {
    echo "<script>alert('Por favor ingrese su correo y contraseña.');</script>";
    echo "<script>window.location.href = 'index.php';</script>";
    exit();
}

try {
    // Consulta preparada para evitar inyección SQL
    $sql = "SELECT rol FROM usuarios_sistema WHERE correo = ? AND contraseña = SHA2(?, 256) and status1 != 'BAJA'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Obtener el rol del usuario
        $row = $result->fetch_assoc();
        $rol = $row['rol'];

        // Guardar usuario en sesión
        $_SESSION['username'] = $username;

        // Redirigir según el rol
        switch ($rol) {
            case 'USUARIO TIC':
                echo "<script>window.location.href = '1.PaginaInicio.php';</script>";
                break;
            case 'AUDITOR':
                echo "<script>window.location.href = '1.PaginaInicio.php';</script>";
                break;
            case 'SEGURIDAD':
                echo "<script>window.location.href = '1.PaginaInicio.php';</script>";
                break;
            default:
                echo "<script>alert('Tu usuario no está autorizado a acceder al sistema.');</script>";
                echo "<script>window.location.href = 'index.php';</script>";
                exit();
        }
    } else {
        echo "<script>alert('Nombre de usuario o contraseña incorrectos.');</script>";
        echo "<script>window.location.href = 'index.php';</script>";
        exit();
    }
} catch (Exception $e) {
    // Manejo de errores
    error_log("Error en el login: " . $e->getMessage());
    echo "<script>alert('Ocurrió un error. Inténtelo más tarde.');</script>";
    echo "<script>window.location.href = 'index.php';</script>";
    exit();
} finally {
    // Cerrar conexión
    $stmt->close();
    $conn->close();
}
?>
