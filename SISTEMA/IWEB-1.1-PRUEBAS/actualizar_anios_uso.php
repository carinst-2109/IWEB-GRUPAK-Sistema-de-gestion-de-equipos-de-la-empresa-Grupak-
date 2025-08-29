<?php
include 'conexion.php'; // Asegúrate de incluir la conexión a la base de datos

// Consulta para actualizar el campo años_uso basado en ini_garantia
$sql = "UPDATE equipos 
        SET años_uso = CONCAT(
            'El equipo tiene ', TIMESTAMPDIFF(YEAR, ini_garantia, CURDATE()), ' año',
            IF(TIMESTAMPDIFF(YEAR, ini_garantia, CURDATE()) <> 1, 's', ''), 
            ' de uso y ', 
            DATEDIFF(CURDATE(), DATE_ADD(ini_garantia, INTERVAL TIMESTAMPDIFF(YEAR, ini_garantia, CURDATE()) YEAR)), 
            ' día', 
            IF(DATEDIFF(CURDATE(), DATE_ADD(ini_garantia, INTERVAL TIMESTAMPDIFF(YEAR, ini_garantia, CURDATE()) YEAR)) <> 1, 's', '')
        )";

if ($conn->query($sql) === TRUE) {
    echo "Los años de uso han sido actualizados correctamente.";
} else {
    echo "Error al actualizar los años de uso: " . $conn->error;
}

$conn->close();
?>
