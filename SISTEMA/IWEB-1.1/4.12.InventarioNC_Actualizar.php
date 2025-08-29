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
$sql = "SELECT nomina, nombre FROM usuarios_sistema WHERE correo = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$nomina1 = $row['nomina'];
$nombre1 = $row['nombre'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (
        isset($_POST['id'])  && isset($_POST['encabezado']) && isset($_POST['pie_pagina'])
    ) {
        // Obtener los datos nuevos del formulario
       
        $id = $_POST['id'];
        $encabezado = $_POST['encabezado'];
        $pie_pagina = $_POST['pie_pagina'];

        // Obtener los datos anteriores del usuario
        $sql_datos_antes = "SELECT * FROM inventario_nc WHERE id = ?";
        $stmt = $conn->prepare($sql_datos_antes);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        // Comparar y registrar cambios en la tabla 'historiales'
        $campos = [
            'encabezado' => 'Encabezado',
            'pie_pagina' => 'Pie de Pagina',
        ];

        foreach ($campos as $campo => $etiqueta) {
            if ($row[$campo] != $$campo) {
                $actividad = "$nombre1 actualizó el campo $etiqueta de '{$row[$campo]}' a '{$$campo}'.";
                $sql_historial = "INSERT INTO historiales (nomina, nombre_usuario, actividad, tabla_afectada) 
                                  VALUES (?, ?, ?, 'NUMEROS DE CONTROL EN REPORTES DE INVENTARIOS')";
                $stmt_historial = $conn->prepare($sql_historial);
                $stmt_historial->bind_param("iss", $nomina1, $nombre1, $actividad);
                if (!$stmt_historial->execute()) {
                    echo "Error al registrar en el historial: " . $conn->error;
                }
                $stmt_historial->close();
            }
        }

        // Actualizar los datos del usuario
        $sql = "UPDATE inventario_nc SET encabezado=?, pie_pagina=?  WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssi",
           $encabezado,$pie_pagina,$id
        );

        if ($stmt->execute()) {
            header("Location: 4.1.DatosMaestros.php");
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
