<?php
require('fpdf/fpdf.php');
session_start();
include 'conexion.php';

$servicetag = $_GET['servicetag'];

// Obtener datos del equipo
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
$usuario_asignado = $row['usuario_asignado'];

// Obtener datos del encargado TIC
$sql = "SELECT nombre FROM usuarios WHERE nomina=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $usuario_asignado);
$stmt->execute();
$result = $stmt->get_result();
if (!$row = $result->fetch_assoc()) {
    echo "Error: Usuario no encontrado.";
    exit;
}
$nombre_UsuarioA = $row['nombre'];

// Obtener datos del encargado TIC
$sql = "SELECT nombre, puesto FROM usuarios WHERE planta = ? AND encargado_tic='SI'";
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
    function Header()
    {
        $this->SetFont('Arial', 'B', 20);
        $this->Image('Archivo_IMG/Logo Grupak JPG.jpg', 10, 6, 30);
        $this->Ln(20);
        $this->Cell(0, 10, 'Responsiva de Equipo', 0, 1, 'C');
        $this->Ln(10);
    }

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

// Creación del PDF
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetMargins(20, 20, 20);
$pdf->SetFont('Arial', '', 12);

// Texto descriptivo
$texto = "Por medio del presente, se hace constar que al usuario con numero de nomina: $usuario_asignado y nombre: $nombre_UsuarioA se le ha asignado el siguiente equipo: 

- Service Tag: $servicetag
- Modelo: $modelo
- Tipo: $tipo
- Estado: $estado
- Marca: $marca
- Planta: $planta

El usuario $nombre_UsuarioA se compromete a hacer uso adecuado del equipo asignado y es responsable de su cuidado y mantenimiento mientras se encuentre bajo su resguardo.

En caso de daño o pérdida, se deberá notificar inmediatamente al encargado TIC de la planta para las acciones correspondientes. 

Firmas de conformidad:";

$pdf->MultiCell(0, 5, utf8_decode($texto));
$pdf->Ln(20);

// Espacios para firmas
$pdf->Cell(0, 10, '______________________________', 0, 1, 'L');
$pdf->Cell(0, 10, "$nombre_UsuarioA", 0, 1, 'L');

$pdf->Ln(10);

$pdf->Cell(0, 10, '______________________________', 0, 1, 'L');
$pdf->Cell(0, 10, "$nombre_encargadoTIC", 0, 1, 'L');
$pdf->Cell(0, 10, "$puesto_encargadoTIC", 0, 1, 'L');

$pdf->Output();
?>
