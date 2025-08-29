<?php
session_start();
include 'conexion.php';

// OBTENER DATOS DEL USUARIO QUE REALIZA MODIFICACIONES
if (isset($_SESSION['username'])) {
    $username = $_SESSION['username']; 
} else {
    echo "No se encontró ningún nombre de usuario en la sesión.";
    exit;
}

// Obtener datos del usuario que realiza la actualización
$sql = "SELECT nomina, nombre FROM usuarios WHERE correo = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$nomina1 = $row['nomina'];
$nombre1 = $row['nombre'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (
        isset($_POST['nomina']) && isset($_POST['correo']) && isset($_POST['contraseña']) &&
        isset($_POST['nombre']) && isset($_POST['puesto']) && isset($_POST['direccion']) &&
        isset($_POST['area']) && isset($_POST['status1']) && isset($_POST['planta'])
    ) {
        // Obtener los datos nuevos del formulario
        $nomina = $_POST['nomina'];
        $correo = $_POST['correo'];
        $contraseña = $_POST['contraseña'];
        $nombre = $_POST['nombre'];
        $puesto = $_POST['puesto'];
        $direccion = $_POST['direccion'];
        $area = $_POST['area'];
        $status1 = $_POST['status1'];
        $planta = $_POST['planta'];

        // Obtener los datos anteriores del usuario
        $sql_datos_antes = "SELECT * FROM usuarios WHERE nomina = ?";
        $stmt = $conn->prepare($sql_datos_antes);
        $stmt->bind_param("i", $nomina);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        // Comparar y registrar cambios en la tabla 'historiales'
        $campos = [
            'correo' => 'Correo',
            'contraseña' => 'Contraseña',
            'nombre' => 'Nombre',
            'puesto' => 'Puesto',
            'direccion' => 'Dirección',
            'area' => 'Área',
            'status1' => 'Status',
            'planta' => 'Planta',
            'nomina' => 'Nomina',
        ];

        foreach ($campos as $campo => $etiqueta) {
            if ($row[$campo] != $$campo) {
                $actividad = "$nombre1 actualizó el campo $etiqueta de '{$row[$campo]}' a '{$$campo}' para el usuario con nómina $nomina";
                $sql_historial = "INSERT INTO historiales (nomina, nombre_usuario, actividad, tabla_afectada) 
                                  VALUES (?, ?, ?, 'USUARIOS')";
                $stmt_historial = $conn->prepare($sql_historial);
                $stmt_historial->bind_param("iss", $nomina1, $nombre1, $actividad);
                if (!$stmt_historial->execute()) {
                    echo "Error al registrar en el historial: " . $conn->error;
                }
                $stmt_historial->close();
            }
        }

        // Actualizar los datos del usuario
        $sql = "UPDATE usuarios SET correo=?, contraseña=?, nombre=?, puesto=?, direccion=?, area=?, status1=?, planta=? WHERE nomina=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssssssssi",
            $correo, $contraseña, $nombre, $puesto, $direccion, $area, $status1, $planta, $nomina
        );

        if ($stmt->execute()) {
            header("Location: 1.2.UsuariosSistema.php");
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
?>
