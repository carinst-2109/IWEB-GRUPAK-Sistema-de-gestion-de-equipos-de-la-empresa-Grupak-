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
$stmt = $conn->prepare("SELECT nombre, planta, rol, nivel FROM usuarios WHERE correo = ?");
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

//Creamos la fecha del dia de hoy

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
if (!empty($_GET['planta'])) {
    $filters[] = "planta = ?";
    $values[] = $_GET['planta'];
}
if (!empty($_GET['tipo'])) {
    $filters[] = "tipo = ?";
    $values[] = $_GET['tipo'];
}

// Construir consulta
$sql = "SELECT historiales_equipos, no_responsiva, activo_fijo, usuario_nombre, actividad, fecha_actividad, planta, tipo, tabla_afectada FROM vista_bitacora";
if (count($filters) > 0) {
    $sql .= " WHERE " . implode(" AND ", $filters);
}

$stmt = $conn->prepare($sql);
if (count($values) > 0) {
    $stmt->bind_param(str_repeat("s", count($values)), ...$values);
}
$stmt->execute();
$result = $stmt->get_result();

// Crear el PDF
$pdf = new FPDF('L', 'mm', 'A4'); // Orientación horizontal
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 12);

// Función para dibujar encabezados
function drawTableHeader($pdf, $widths, $header)
{
    foreach ($header as $index => $colName) {
        $pdf->Cell($widths[$index], 10, utf8_decode($colName), 1, 0, 'C');
    }
    $pdf->Ln();
}



// Dibujar encabezado principal
$pdf->Cell(0, 10, 'Reporte de '.$row['tipo'].' de '.$row['tabla_afectada'].' hecha por '.$nombre_origen.' el dia '.$fecha, 0, 1, 'C');
$pdf->Ln(10);

// Encabezados y anchos
$header = ['ServiceTag','No. R','Activo.F','Usuario.A', 'Actividad', 'Fecha', 'Planta', 'Tipo'];
$widths = [25,15,15,25, 90, 35, 35, 30, 50];
$pdf->SetFont('Arial', 'B', 10);
drawTableHeader($pdf, $widths, $header);

// Filas de datos
$pdf->SetFont('Arial', '', 10);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Verificar si queda espacio suficiente en la página
        if ($pdf->GetY() > 180) { // Ajustar si usas márgenes diferentes
            $pdf->AddPage();
            drawTableHeader($pdf, $widths, $header);
        }

        // Guardar la posición inicial
        $x = $pdf->GetX();
        $y = $pdf->GetY();

        // Determinar la altura dinámica para la fila
        $pdf->SetXY($x + $widths[0], $y); // Mover a la posición de la columna "Actividad"
        $pdf->MultiCell($widths[1], 5, utf8_decode($row['actividad']), 1); // Dibujar MultiCell
        $rowHeight = $pdf->GetY() - $y; // Calcular la altura usada por "Actividad"

        // Dibujar el resto de las columnas con la misma altura
        $pdf->SetXY($x, $y); // Restaurar posición inicial
        $pdf->Cell($widths[0], $rowHeight, $row['historiales_equipos'], 1, 0, 'C');
        $pdf->SetXY($x + $widths[0] + $widths[1], $y); // Ajustar para las siguientes columnas
        $pdf->Cell($widths[2], $rowHeight, $row['fecha_actividad'], 1, 0, 'C');
        $pdf->Cell($widths[3], $rowHeight, utf8_decode($row['tabla_afectada']), 1, 0, 'C');
        $pdf->Cell($widths[4], $rowHeight, utf8_decode($row['planta']), 1, 0, 'C');
        $pdf->Cell($widths[5], $rowHeight, utf8_decode($row['tipo']), 1, 0, 'C');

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









//$widths = [25, 105, 20, 35, 30, 60]; // Anchos de columnas