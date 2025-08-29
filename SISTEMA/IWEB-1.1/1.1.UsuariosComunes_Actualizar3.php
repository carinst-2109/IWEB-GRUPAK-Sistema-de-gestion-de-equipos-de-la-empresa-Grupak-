<?php 
session_start();
require_once 'conexion.php'; // Incluye la conexión a la base de datos

// Validar si hay una sesión activa
if (!isset($_SESSION['username'])) {
    echo "<script>alert('Sesión no iniciada. Por favor inicie sesión.');</script>";
    echo "<script>window.location.href = 'index.html';</script>";
    exit();
}

$username = trim($_SESSION['username']); // Elimina espacios en blanco

// Obtener datos del usuario que realiza la modificación
$sql = "SELECT nomina, nombre FROM usuarios WHERE correo = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    echo "<script>alert('Usuario no encontrado.');</script>";
    exit();
}

$row = $result->fetch_assoc();
$nomina1 = $row['nomina'];
$nombre1 = $row['nombre'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validar que se hayan enviado todos los campos requeridos excepto la contraseña
    $campos_requeridos = [
        'nomina', 'correo', 'nombre', 'puesto', 'direccion',
        'area', 'status1', 'planta', 'rol', 'nivel', 'encargado_tic'
    ];
    foreach ($campos_requeridos as $campo) {
        if (!isset($_POST[$campo]) || empty(trim($_POST[$campo]))) {
            echo "<script>alert('Faltan datos en el formulario.');</script>";
            exit();
        }
    }

    // Limpiar los datos del formulario
    $nomina = trim($_POST['nomina']);
    $correo = trim($_POST['correo']);
    $nombre = trim($_POST['nombre']);
    $puesto = trim($_POST['puesto']);
    $direccion = trim($_POST['direccion']);
    $area = trim($_POST['area']);
    $status1 = trim($_POST['status1']);
    $planta = trim($_POST['planta']);
    $rol = trim($_POST['rol']);
    $nivel = trim($_POST['nivel']);
    $encargado_tic = trim($_POST['encargado_tic']);

    // Verificar si se envió una nueva contraseña
    $nueva_contraseña = isset($_POST['contraseña']) && !empty(trim($_POST['contraseña'])) 
                        ? trim($_POST['contraseña']) 
                        : null;

    // Construir la consulta SQL dinámicamente
    if ($nueva_contraseña) {
        // Si hay una nueva contraseña, incluirla en la actualización
        $sql = "UPDATE usuarios 
                SET correo=?, contraseña=SHA2(?, 256), nombre=?, puesto=?, direccion=?, area=?, 
                    status1=?, planta=?, rol=?, nivel=?, encargado_tic=? 
                WHERE nomina=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "sssssssssssi",
            $correo, $nueva_contraseña, $nombre, $puesto, $direccion, $area,
            $status1, $planta, $rol, $nivel, $encargado_tic, $nomina
        );
    } else {
        // Si no hay nueva contraseña, no actualizar ese campo
        $sql = "UPDATE usuarios 
                SET correo=?, nombre=?, puesto=?, direccion=?, area=?, 
                    status1=?, planta=?, rol=?, nivel=?, encargado_tic=? 
                WHERE nomina=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "sssssssssi",
            $correo, $nombre, $puesto, $direccion, $area,
            $status1, $planta, $rol, $nivel, $encargado_tic, $nomina
        );
    }

    // Ejecutar la consulta
    if ($stmt->execute()) {
        echo "<script>alert('Usuario actualizado correctamente.');</script>";
        echo "<script>window.location.href = '1.1.UsuariosComunes.php';</script>";
        exit();
    } else {
        echo "Error al actualizar el usuario: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "<script>alert('Acceso no autorizado.');</script>";
}

$conn->close();
?>
