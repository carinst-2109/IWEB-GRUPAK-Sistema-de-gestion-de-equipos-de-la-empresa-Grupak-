<?php
session_start();
include 'conexion.php';
require('fpdf/fpdf.php');

// Verificar si hay una sesión activa
if (isset($_SESSION['username'])) {
    $username = $_SESSION['username']; // Obtener el valor de $username de la sesión
} else {
    echo "No se encontró ningún nombre de usuario en la sesión.";
    exit; // Detener la ejecución si no hay sesión
}

// Usar una consulta preparada para evitar inyección SQL
$stmt = $conn->prepare("SELECT nombre, planta, rol, nivel FROM usuarios_sistema WHERE correo = ?");
$stmt->bind_param("s", $username); // "s" indica que es un string
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Obtener la fila completa de resultados
    $row = $result->fetch_assoc();
    $nombre_origen = $row['nombre'];
    $planta_origen = $row['planta'];
    $rol_usuario = $row['rol'];
    $nivel_usuario = $row['nivel'];
} else {
    echo "No se encontraron datos para el usuario especificado.";
    exit; // Detener la ejecución si no hay resultados
}

$stmt->close();

// Creamos la fecha del día de hoy

// Establecer la zona horaria (opcional, pero recomendable)
date_default_timezone_set('America/Mexico_City');

// Obtener la fecha formateada
$fecha = date('j') . ' de ' . date('F') . ' del ' . date('Y');

// Traducir el nombre del mes al español
$meses = [
    'January' => 'enero',
    'February' => 'febrero',
    'March' => 'marzo',
    'April' => 'abril',
    'May' => 'mayo',
    'June' => 'junio',
    'July' => 'julio',
    'August' => 'agosto',
    'September' => 'septiembre',
    'October' => 'octubre',
    'November' => 'noviembre',
    'December' => 'diciembre'
];

// Reemplazar el nombre del mes en inglés por el correspondiente en español
$fecha = date('j') . ' de ' . $meses[date('F')] . ' del ' . date('Y');

// Verificar si hay filtros
$filters = [];
$values = [];

if (!empty($_GET['historiales_equipos'])) {
    $filters[] = "historiales_equipos LIKE ?";
    $values[] = "%" . $_GET['historiales_equipos'] . "%";
}
if (!empty($_GET['fecha_inicio']) && !empty($_GET['fecha_fin'])) {
    $filters[] = "fecha_actividad BETWEEN ? AND ?";
    $values[] = $_GET['fecha_inicio'];
    $values[] = $_GET['fecha_fin'];
} elseif (!empty($_GET['fecha_inicio'])) {
    $filters[] = "fecha_actividad = ?";
    $values[] = $_GET['fecha_inicio'];
}
if (!empty($_GET['tabla_afectada'])) {
    $filters[] = "tabla_afectada = ?";
    $values[] = $_GET['tabla_afectada'];
}
if (!empty($_GET['localidad'])) {
    $filters[] = "localidad = ?";
    $values[] = htmlspecialchars($_GET['localidad']);
}

if (!empty($_GET['planta'])) {
    $filters[] = "planta = ?";
    $values[] = htmlspecialchars($_GET['planta']);
}
if (!empty($_GET['tipo'])) {
    $filters[] = "tipo = ?";
    $values[] = $_GET['tipo'];
}

$sql = "SELECT historiales_equipos, no_responsiva, activo_fijo, usuario_nombre, actividad, fecha_actividad,localidad, planta, tipo, tabla_afectada
        FROM vista_bitacora 
        WHERE tipo IN ('ALTA', 'BAJA', 'USUARIO ASIGNADO', 'TRANSFERENCIA CANCELADA', 'TRANSFERIDO', 'TRANSFERENCIA VALIDADA', 'RESTAURACION')";

if (count($filters) > 0) {
    // Añade los filtros dinámicos a la consulta
    $sql .= " AND " . implode(" AND ", $filters);
}

$stmt = $conn->prepare($sql);
if (count($values) > 0) {
    $stmt->bind_param(str_repeat("s", count($values)), ...$values);
}
$stmt->execute();
$result = $stmt->get_result();

// Función para calcular la altura necesaria para un MultiCell
function calculateMultiCellHeight($pdf, $width, $lineHeight, $text)
{
    $lines = $pdf->GetStringWidth($text) / $width;
    $lines = ceil($lines); // Redondear hacia arriba
    return $lines * $lineHeight;
}

// Crear el PDF
$pdf = new FPDF('L', 'mm', 'A4'); // Orientación horizontal
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 11);

// Función para dibujar encabezados
function drawTableHeader($pdf, $widths, $header)
{
    foreach ($header as $index => $colName) {
        $pdf->Cell($widths[$index], 10, utf8_decode($colName), 1, 0, 'C');
    }
    $pdf->Ln();
}

$row = $result->fetch_assoc(); // Obtener el primer resultado antes del bucle

if ($row) {
    $tipo = utf8_decode($row['tipo'] ?? 'N/A');
    $tabla_afectada = utf8_decode($row['tabla_afectada'] ?? 'N/A');
    $nombre_origen = utf8_decode($nombre_origen);
    $fecha = utf8_decode($fecha);

    // Dibujar encabezado principal
    $pdf->Cell(0, 10, utf8_decode('Reporte de ' . $tipo . ' de ' . $tabla_afectada . ' hecho por ' . $nombre_origen . ' el día ' . $fecha), 0, 1, 'C');
    $pdf->Ln(10);
} else {
    // Si no hay datos, usa un encabezado genérico
    $pdf->Cell(0, 10, utf8_decode('Reporte hecho por ' . $nombre_origen . ' el día ' . $fecha), 0, 1, 'C');
    $pdf->Ln(10);
}



// Encabezados y anchos
$header = ['ServiceTag', 'No.R', 'Activo.F', 'Usuario Asignado', 'Actividad', 'Fecha','Localidad'];
$widths = [25, 15, 25, 45, 100, 35, 35];
$pdf->SetFont('Arial', 'B', 10);
drawTableHeader($pdf, $widths, $header);

// Filas de datos
$pdf->SetFont('Arial', '', 10);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Calcular la altura requerida por la celda de "Actividad"
        $activityHeight = calculateMultiCellHeight($pdf, $widths[4], 5, utf8_decode($row['actividad'] ?? 'N/A'));

        // Determinar la altura máxima de la fila
        $rowHeight = max($activityHeight, 10); // 10 es la altura mínima para otras celdas

        // Verificar si queda espacio suficiente en la página
        if ($pdf->GetY() + $rowHeight > 180) {
            $pdf->AddPage();
            drawTableHeader($pdf, $widths, $header);
        }

        // Dibujar las celdas alineadas
        $pdf->Cell($widths[0], $rowHeight, $row['historiales_equipos'] ?? 'N/A', 1, 0, 'C');
        $pdf->Cell($widths[1], $rowHeight, $row['no_responsiva'] ?? 'N/A', 1, 0, 'C');
        $pdf->Cell($widths[2], $rowHeight, $row['activo_fijo'] ?? 'N/A', 1, 0, 'C');
        $pdf->Cell($widths[3], $rowHeight, utf8_decode($row['usuario_nombre'] ?? 'N/A'), 1, 0, 'C');

        // Dibujar la celda de "Actividad"
        $x = $pdf->GetX();
        $y = $pdf->GetY();
        $pdf->MultiCell($widths[4], 5, utf8_decode($row['actividad'] ?? 'N/A'), 1);
        $pdf->SetXY($x + $widths[4], $y);

        // Dibujar las celdas restantes
        $pdf->Cell($widths[5], $rowHeight, $row['fecha_actividad'] ?? 'N/A', 1, 0, 'C');
        $pdf->Cell($widths[6], $rowHeight, utf8_decode($row['localidad'] ?? 'N/A'), 1, 0, 'C');
        // Mover a la siguiente fila
        $pdf->Ln($rowHeight);
    }
} else {
    $pdf->Cell(array_sum($widths), 10, 'No se encontraron datos.', 1, 1, 'C');
}

// Salida del PDF
$pdf->Output();
exit;

?>