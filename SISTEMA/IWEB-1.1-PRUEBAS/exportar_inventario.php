<?php
// Incluir las bibliotecas necesarias
require 'autoload.php'; // Asegúrate de tener PhpSpreadsheet instalado

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

// Variables de conexión a la base de datos
include 'conexion.php';

// Obtener datos de sesión
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$username = $_SESSION['username'];

// Obtener información del usuario
$stmt = $conn->prepare("SELECT planta, rol, nivel, nombre FROM usuarios_sistema WHERE correo = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$userData = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Variables de encabezado y pie de página
$id = '0';

$sql = "SELECT encabezado, pie_pagina FROM inventario_nc WHERE id != ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$encabezado = $row['encabezado'];
$piepagina = $row['pie_pagina'];

// Construir filtros basados en la solicitud
$filters = [];
$values = [];

if (!empty($_GET['localidad'])) {
    $filters[] = "localidad = ?";
    $values[] = htmlspecialchars($_GET['localidad']);
}

if (!empty($_GET['planta'])) {
    $filters[] = "planta = ?";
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

// Construir la consulta SQL con los filtros
$sql = "SELECT nomina, nombre, puesto, direccion, area, correo, no_responsiva, equipo_nombre, tipo, marca, modelo, servicetag, mac_wlan, mac_lan, accesorios, no_accesorios, ubicacion, status_equipo, fecha_registro, fin_garantia, años_uso, fecha_renovacion, activo_fijo, localidad, planta FROM inventario";
if (count($filters) > 0) {
    $sql .= " WHERE " . implode(" AND ", $filters);
}
$sql .= " ORDER BY fecha_registro DESC";

// Preparar y ejecutar la consulta
$stmt = $conn->prepare($sql);
if ($values) {
    $stmt->bind_param(str_repeat("s", count($values)), ...$values);
}
$stmt->execute();
$result = $stmt->get_result();

// Cargar el archivo de formato
$templatePath = 'C:\\xampp\\htdocs\\IWEB-1.1-PRUEBAS\\formato.xlsx';
$spreadsheet = IOFactory::load($templatePath);
$sheet = $spreadsheet->getActiveSheet();


// Colocar el encabezado en la celda B6
$sheet->setCellValue('B6', $encabezado);

// Insertar los datos en la hoja a partir de la fila 13
$startRow = 13;
$rowIndex = 0;
while ($row = $result->fetch_assoc()) {
    $colIndex = 1;
    foreach ($row as $value) {
        $colLetter = Coordinate::stringFromColumnIndex($colIndex);
        $sheet->setCellValue("{$colLetter}" . ($startRow + $rowIndex), $value);
        $colIndex++;
    }
    $rowIndex++;
}

// Calcular la fila para colocar el pie de página
$footerRow = $startRow + $rowIndex + 2;
$sheet->setCellValue("Y$footerRow", $piepagina);


// Exportar el archivo Excel
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="reporte_inventario.xlsx"');
header('Cache-Control: max-age=0');

$writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
$writer->save('php://output');
exit;
?>
