<?php
require('fpdf/fpdf.php');
session_start();
include 'conexion.php';

$servicetag = $_GET['servicetag'];

// Obtener datos del usuario que realiza la modificación
$sql = "SELECT modelo, tipo, estado, marca, planta, usuario_asignado FROM equipos WHERE servicetag = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $servicetag);
$stmt->execute();
$result = $stmt->get_result();
if (!$row = $result->fetch_assoc()) {
    echo "Error: Equipo no encontrado.";
    exit;
}

$modelo = $row['modelo'];
$tipo = $row['tipo'];
$estado = $row['estado'];
$marca = $row['marca'];
$planta = $row['planta'];
$usuario_aignado = $row['usuario_asignado'];

// Obtener datos del usuario que realiza la modificación
$sql = "SELECT nombre, puesto FROM usuarios WHERE planta = ? and encargado_tic='SI'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $planta);
$stmt->execute();
$result = $stmt->get_result();
if (!$row = $result->fetch_assoc()) {
    echo "Error: Usuario no encontrado.";
    exit;
}

$nombre_encargadoTIC = $row['nombre'];
$puesto_encargadoTIC = $row['puesto'];



class PDF extends FPDF
{

    // Cabecera de página
    function Header()
    {
        global $servicetag; // Acceder a la variable global
        global $tipo;
        global $estado;
        global $marca;
        global $planta;
        global $usuario_aignado;

        $this->SetFont('Arial', 'B', 20);
        $this->Image('Archivo_IMG/Logo Grupak JPG.jpg', 5, 5, 70);
        $this->Ln(30);
        $this->SetXY(50, 35);
        $this->Cell(100, 8, 'RESPONSIVA DEL EQUIPO ' . $servicetag, 0, 1, 'C', 0);
        $this->Ln(5);
    }


    // Pie de página
    function Footer()
    {
        global $planta;

        if ($planta == 'CUERNAVACA') {
            $this->Image('Archivo_IMG/PP_CUERNAVACA.jpg', 0, 275, 210); //imagen(archivo, png/jpg || x,y,tamaño)
        } else if ($planta == 'CORPORATIVO') {
            $this->Image('Archivo_IMG/PP_CORPORATIVO.jpg', 0, 275, 210); //imagen(archivo, png/jpg || x,y,tamaño)
        }else if ($planta == 'TOLUCA') {
            $this->Image('Archivo_IMG/PP_TOLUCA.jpg', 0, 275, 210); //imagen(archivo, png/jpg || x,y,tamaño)
        }else if ($planta == 'HIDALGO PAPEL' || $planta == 'HIDALGO CORRUGADO') {
            $this->Image('Archivo_IMG/PP_HIDALGO.jpg', 0, 275, 210); //imagen(archivo, png/jpg || x,y,tamaño)
        }else if ($planta == 'HIDALGO EMPAQUES DE VALOR') {
            $this->Image('Archivo_IMG/PP_EMPVALOR.jpg', 0, 275, 210); //imagen(archivo, png/jpg || x,y,tamaño)
        }else if ($planta == 'ABASTECIMIENTO CUAUTITLAN') {
            $this->Image('Archivo_IMG/PP_ABCUAUTITLAN.jpg', 0, 275, 210); //imagen(archivo, png/jpg || x,y,tamaño)
        }else if ($planta == 'ABASTECIMIENTO PUEBLA') {
            $this->Image('Archivo_IMG/PP_ABPUEBLA.jpg', 0, 275, 210); //imagen(archivo, png/jpg || x,y,tamaño)
        }else if ($planta == 'ABASTECIMIENTO QUERETARO') {
            $this->Image('Archivo_IMG/PP_ABQUERETARO.jpg', 0, 275, 210); //imagen(archivo, png/jpg || x,y,tamaño)
        }else if ($planta == 'ABASTECIMIENTO SAN LUIS') {
            $this->Image('Archivo_IMG/PP_ABSANLUIS.jpg', 0, 275, 210); //imagen(archivo, png/jpg || x,y,tamaño)
        }else if ($planta == 'ABASTECIMIENTO SANTA CLARA') {
            $this->Image('Archivo_IMG/PP_ABSATCLARA.jpg', 0, 275, 210); //imagen(archivo, png/jpg || x,y,tamaño)
        }else if ($planta == 'ABASTECIMIENTO TOLUCA') {
            $this->Image('Archivo_IMG/PP_ABTOLUCA.jpg', 0, 275, 210); //imagen(archivo, png/jpg || x,y,tamaño)
        }
    }
}

// Creación del objeto de la clase heredada
$pdf = new PDF(); //hacemos una instancia de la clase
$pdf->AliasNbPages();
$pdf->AddPage(); //añade l apagina / en blanco
$pdf->SetMargins(10, 10, 10);
$pdf->SetAutoPageBreak(true, 20); //salto de pagina automatico
$pdf->SetX(15);
$pdf->SetFont('Helvetica', 'B', 15);
$pdf->Cell(10, 8, 'N', 'B', 0, 'C', 0);
$pdf->Cell(60, 8, 'Producto', 'B', 0, 'C', 0);
$pdf->Cell(30, 8, 'Costo', 'B', 0, 'C', 0);
$pdf->Cell(35, 8, 'Cantidad', 'B', 0, 'C', 0);
$pdf->Cell(50, 8, 'Total', 'B', 1, 'C', 0);

$pdf->SetFillColor(233, 229, 235); //color de fondo rgb
$pdf->SetDrawColor(61, 61, 61); //color de linea  rgb

$pdf->SetFont('Arial', '', 12);
for ($i = 1; $i <= 25; $i++) {

    $pdf->Ln(0.6);
    $pdf->setX(15);
    $pdf->Cell(10, 8, $i, 'B', 0, 'C', 1);
    $pdf->Cell(60, 8, 'Leche', 'B', 0, 'C', 1);
    $pdf->Cell(30, 8, '$' . '20', 'B', 0, 'C', 1);
    $pdf->Cell(35, 8, '2', 'B', 0, 'C', 1);
    $pdf->Cell(50, 8, '40', 'B', 1, 'C', 1);
}
// cell(ancho, largo, contenido,borde?, salto de linea?)

$pdf->Output();
