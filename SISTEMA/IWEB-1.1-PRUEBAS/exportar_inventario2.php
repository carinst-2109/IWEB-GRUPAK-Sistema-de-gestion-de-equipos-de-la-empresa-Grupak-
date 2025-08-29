<?php
session_start();
include 'conexion.php';

// Procesar filtros
$filters = [];
$values = [];

if (!empty($_GET['planta'])) {
    $filters[] = "localidad = ?";
    $values[] = htmlspecialchars($_GET['planta']);
}
if (!empty($_GET['estatus1'])) {
    if ($_GET['estatus1'] === "RESGUARDOS") {
        $filters[] = "(status_equipo = 'RESGUARDO BACKUP' OR status_equipo = 'RESGUARDO RECICLON')";
    } else {
        $filters[] = "status_equipo = ?";
        $values[] = htmlspecialchars($_GET['estatus1']);
    }
}

// Construir la consulta SQL
$sql = "SELECT nomina, nombre, puesto, direccion, area, correo, no_responsiva, equipo_nombre, tipo, marca, modelo, servicetag, mac_wlan, mac_lan, accesorios, no_accesorios, ubicacion, status_equipo, fecha_registro, fin_garantia, años_uso, fecha_renovacion, activo_fijo, localidad, planta FROM inventario";

if (count($filters) > 0) {
    $sql .= " WHERE " . implode(" AND ", $filters);
}

$sql .= " ORDER BY fecha_registro DESC";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Error al preparar la consulta: " . $conn->error);
}
if (count($values) > 0) {
    $stmt->bind_param(str_repeat("s", count($values)), ...$values);
}
$stmt->execute();
$result = $stmt->get_result();

// Configurar cabeceras para Excel
header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=Reporte_Inventario.xls");
header("Pragma: no-cache");
header("Expires: 0");

// Marca BOM para UTF-8
echo "\xEF\xBB\xBF";

// Generar contenido Excel
echo "<table border='1'>";
echo "<tr>
    <th>Nomina</th>
    <th>Nombre</th>
    <th>Puesto</th>
    <th>Dirección</th>
    <th>Área</th>
    <th>Correo</th>
    <th>No. Responsiva</th>
    <th>Nombre del Equipo</th>
    <th>Tipo de Equipo</th>
    <th>Marca</th>
    <th>Modelo</th>
    <th>Service Tag</th>
    <th>MAC WLAN</th>
    <th>MAC LAN</th>
    <th>Accesorios</th>
    <th>No. de Accesorios</th>
    <th>Ubicación</th>
    <th>Estatus</th>
    <th>Fecha Registro</th>
    <th>Fin Garantía</th>
    <th>Años de Uso</th>
    <th>Fecha Renovación</th>
    <th>Activo Fijo</th>
    <th>Localidad</th>
    <th>Planta</th>
</tr>";

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>" . htmlspecialchars($row['nomina'], ENT_NOQUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($row['nombre'], ENT_NOQUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($row['puesto'], ENT_NOQUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($row['direccion'], ENT_NOQUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($row['area'], ENT_NOQUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($row['correo'], ENT_NOQUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($row['no_responsiva'], ENT_NOQUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($row['equipo_nombre'], ENT_NOQUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($row['tipo'], ENT_NOQUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($row['marca'], ENT_NOQUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($row['modelo'], ENT_NOQUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($row['servicetag'], ENT_NOQUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($row['mac_wlan'], ENT_NOQUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($row['mac_lan'], ENT_NOQUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($row['accesorios'], ENT_NOQUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($row['no_accesorios'], ENT_NOQUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($row['ubicacion'], ENT_NOQUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($row['status_equipo'], ENT_NOQUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($row['fecha_registro'], ENT_NOQUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($row['fin_garantia'], ENT_NOQUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($row['años_uso'], ENT_NOQUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($row['fecha_renovacion'], ENT_NOQUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($row['activo_fijo'], ENT_NOQUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($row['localidad'], ENT_NOQUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($row['planta'], ENT_NOQUOTES, 'UTF-8') . "</td>
        </tr>";
    }
}
echo "</table>";

exit;
?>
