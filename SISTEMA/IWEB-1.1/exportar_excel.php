<?php 
session_start();
include 'conexion.php';

// Procesar filtros
$filters = [];
$values = [];

// Filtro por ServiceTag
if (!empty($_GET['historiales_equipos'])) {
    $filters[] = "historiales_equipos LIKE ?";
    $values[] = "%" . $_GET['historiales_equipos'] . "%";
}

// Filtro por fechas
if (!empty($_GET['fecha_inicio']) && !empty($_GET['fecha_fin'])) {
    $filters[] = "DATE(fecha_actividad) BETWEEN ? AND ?";
    $values[] = date("Y-m-d", strtotime($_GET['fecha_inicio']));
    $values[] = date("Y-m-d", strtotime($_GET['fecha_fin']));
} elseif (!empty($_GET['fecha_inicio'])) {
    $filters[] = "DATE(fecha_actividad) = ?";
    $values[] = date("Y-m-d", strtotime($_GET['fecha_inicio']));
}

// Otros filtros
$campos = ['tabla_afectada', 'localidad', 'planta', 'tipo'];
foreach ($campos as $campo) {
    if (!empty($_GET[$campo])) {
        $filters[] = "$campo = ?";
        $values[] = htmlspecialchars($_GET[$campo]);
    }
}

// Construcción de la consulta
$sql = "SELECT historiales_equipos, no_responsiva, activo_fijo, usuario_nombre, actividad, fecha_actividad,
        localidad, planta, tipo, tabla_afectada
        FROM vista_bitacora 
        WHERE 1=1 
        AND tipo IN ('ALTA', 'BAJA', 'USUARIO ASIGNADO', 'TRANSFERENCIA CANCELADA', 'TRANSFERIDO', 
        'TRANSFERENCIA VALIDADA', 'RESTAURACION')";

// Agregar filtros dinámicos
if (count($filters) > 0) {
    $sql .= " AND " . implode(" AND ", $filters);
}

// Depuración (descomenta para ver la consulta generada)
// echo "Consulta generada: " . $sql;
// print_r($values);
// exit;

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    die("Error al preparar la consulta: " . $conn->error);
}

// Asignar tipos de parámetros dinámicamente
$types = "";
foreach ($values as $val) {
    if (is_numeric($val)) {
        $types .= "i"; // Integers
    } elseif (strtotime($val)) {
        $types .= "s"; // Fechas
    } else {
        $types .= "s"; // Strings
    }
}

if (count($values) > 0) {
    $stmt->bind_param($types, ...$values);
}

$stmt->execute();
$result = $stmt->get_result();

// Configuración para exportar a Excel
header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=Reporte_Bitacora.xls");
header("Pragma: no-cache");
header("Expires: 0");

// Generar la tabla en formato Excel
echo "<table border='1'>
<tr>
    <th>ServiceTag</th>
    <th>No. Responsiva</th>
    <th>Activo Fijo</th>
    <th>Usuario Asignado</th>
    <th>Actividad</th>
    <th>Fecha de Actividad</th>
    <th>Localidad</th>
    <th>Planta</th>
    <th>Tipo</th>
    <th>Tabla Afectada</th>
</tr>";

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>" . htmlspecialchars($row['historiales_equipos'], ENT_NOQUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($row['no_responsiva'], ENT_NOQUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($row['activo_fijo'], ENT_NOQUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($row['usuario_nombre'], ENT_NOQUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($row['actividad'], ENT_NOQUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($row['fecha_actividad'], ENT_NOQUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($row['localidad'], ENT_NOQUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($row['planta'], ENT_NOQUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($row['tipo'], ENT_NOQUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($row['tabla_afectada'], ENT_NOQUOTES, 'UTF-8') . "</td>
        </tr>";
    }
}
echo "</table>";
exit;
?>
