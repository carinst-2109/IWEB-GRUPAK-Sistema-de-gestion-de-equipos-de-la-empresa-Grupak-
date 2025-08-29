<?php
require('fpdf/fpdf.php');
session_start();
include 'conexion.php';

$servicetag = $_GET['servicetag'];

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

// Obtener datos del equipo
$sql = "SELECT modelo, tipo, estado, marca, planta, usuario_asignado, no_responsiva, procesador, rom, ram, version_office FROM equipos WHERE servicetag = ?";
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
$no_responsiva= $row['no_responsiva'];
$procesador= $row['procesador'];
$rom= $row['rom'];
$ram= $row['ram'];
$version_office= $row['version_office'];

// Obtener datos del usuario asignado
$sql = "SELECT nombre,puesto FROM usuarios WHERE nomina = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $usuario_asignado);
$stmt->execute();
$result = $stmt->get_result();
if (!$row = $result->fetch_assoc()) {
    echo "Error: Usuario no encontrado.";
    exit;
}
$nombre_UsuarioA = $row['nombre'];
$puesto_UsuarioA = $row['puesto'];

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
        global $no_responsiva;
        $this->SetFont('Arial', 'B', 12);
        $this->Image('Archivo_IMG/Logo Grupak JPG.jpg', 10, 6, 45);
        $this->Cell(0, 10, 'No.'.$no_responsiva, 0, 1, 'R');
        $this->Ln(10);
    }

    function Footer()
    {
        global $planta;

        $plant_images = [
            'CUERNAVACA' => 'PP_CUERNAVACA.jpg',
            'CORPORATIVO' => 'PP_CORPORATIVO.jpg',
            'TOLUCA' => 'PP_TOLUCA.jpg',
            'HIDALGO PAPEL' => 'PP_HIDALGO.jpg',
            'HIDALGO CORRUGADO' => 'PP_HIDALGO.jpg',
            'HIDALGO EMPAQUES DE VALOR' => 'PP_EMPVALOR.jpg',
            'ABASTECIMIENTO CUAUTITLAN' => 'PP_ABCUAUTITLAN.jpg',
            'ABASTECIMIENTO PUEBLA' => 'PP_ABPUEBLA.jpg',
            'ABASTECIMIENTO QUERETARO' => 'PP_ABQUERETARO.jpg',
            'ABASTECIMIENTO SAN LUIS' => 'PP_ABSANLUIS.jpg',
            'ABASTECIMIENTO SANTA CLARA' => 'PP_ABSATCLARA.jpg',
            'ABASTECIMIENTO TOLUCA' => 'PP_ABTOLUCA.jpg'
        ];

        if (isset($plant_images[$planta])) {
            $this->Image('Archivo_IMG/' . $plant_images[$planta], 0, 275, 210);
        }
    }
}

// Creación del PDF
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetMargins(25, 20, 25); // Márgenes ajustados a 25 px a cada lado
$pdf->SetFont('Arial', '', 12);
$pdf->SetAutoPageBreak(true, 20); // Ajuste de salto de página automático con margen inferior
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'FORMATO DE RESPONSIVA DE EQUIPO DE COMPUTO', 0, 1, 'L');
$pdf->Cell(0, 3, 'Atencion', 0, 1, 'L');


// Texto descriptivo con justificación
$texto = "Director de Tecnologias de Información y Comunicaciones.
Con fecha $fecha recibi como herramienta de trabajo, el equipo de cómputo con la siguiente descripción:";

$texto3 = "Recibo de conformidad el equipo referido en la presente responsiva de equipo de cómputo, el cual es herramienta de trabajo y propiedad de Grupak Operaciones S.A de CV obligándome hacia Grupak Operaciones S.A de CV a hacer buen uso de éste, y a guardarlo y a conservarlo en las mismas condiciones en que lo recibo, para restituirlo cuando Grupak Operaciones S.A de CV lo solicite. Asimismo, me obligo a responder de los menoscabos, daños y perjuicios que el equipo sufriere al tenerlo bajo mi guarda y custodia, y entiendo y acepto que no puedo retener el equipo en forma alguna, por ser éste propiedad de Grupak Operaciones S.A de CV, y estoy consciente que la ley considera como abuso de confianza el hecho de disponer del equipo, incluyendo la ilegítima posesión del mismo, a pesar de ser éste requerido formalmente por Grupak Operaciones S.A de C.V.
En este documento manifiesto que leí la Política de Equipo de Cómputo (G-TI-DT-001), que se encuentra disponible en Opentext; misma que se actualizara periódicamente sin previo aviso, por lo tanto, es mi responsabilidad ingresar al sistema para enterarme de nuevas actualizaciones de esta política y de todas aquellas que se vayan generando en el área TIC para hacer el mejor uso de la infraestructura que tenemos en la organización.
Una vez leida la presente carta responsiva, y enterado de su contenido y alcances legales frente a sanciones civiles y penales, así como a las responsabilidades que me pueden ser imputadas en los terminos de la Ley por el imcumplimiento a lo aqui acordado, lo firmo y acepto a mi entera satisfaccion y conformidad.

En caso de presentar algun problema con el equipo tendra que reportarlo inmediatamente al Area TIC para dictaminar un diagnostico.
";

// Añadir el texto justificado
$pdf->SetFont('Arial', '', 12);
$pdf->MultiCell(0, 6, utf8_decode($texto), 0, 'J');
$pdf->Ln(5); // Espacio entre texto y la tabla

// Tabla de especificaciones del equipo
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetFillColor(0, 0, 0); // Color de fondo negro
$pdf->SetTextColor(255, 255, 255); // Color del texto blanco
$pdf->Cell(0, 10, 'EQUIPO DE COMPUTO', 0, 1, 'L', true); // Encabezado alineado a la izquierda

// Resetear color para las siguientes filas
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(0, 0, 0); // Texto en color negro

// Contenido de las filas
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(60, 10, 'SERVICE TAG:', 1, 0, 'L');
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, $servicetag, 1, 1, 'L');

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(60, 10, 'MARCA Y MODELO:', 1, 0, 'L');
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, $marca . ' ' . $modelo, 1, 1, 'L');

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(60, 10, 'PROCESADOR:', 1, 0, 'L');
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, $procesador, 1, 1, 'L');

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(60, 10, 'MEMORIA:', 1, 0, 'L');
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, $ram, 1, 1, 'L');

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(60, 10, 'DISCO DURO:', 1, 0, 'L');
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, $rom, 1, 1, 'L');

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(60, 10, 'TIPO DE M.OFFICE:', 1, 0, 'L');
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, $version_office, 1, 1, 'L');

$pdf->Ln(5); // Espacio entre la tabla y el siguiente texto

// Añadir el texto justificado
$pdf->SetFont('Arial', '', 12);
$pdf->MultiCell(0, 6, utf8_decode($texto3), 0, 'J');
$pdf->Ln(10);

// Continuar con el resto del código

$texto4 = "Recibi equipo y acepto los terminos que se mencionan.
Nombre: $nombre_UsuarioA
Puesto: $puesto_UsuarioA";

// Configuración de posiciones de bloques
$bloque1_x = 120; // Posición X para Bloque 1 alineado a la derecha
$bloque2_x = 20;  // Posición X para Bloque 2 alineado a la izquierda
$bloque_y = $pdf->GetY() + 10; // Ajuste de posición Y, ambos bloques en la misma fila

// BLOQUE 1 - Alineado a la derecha y centrado en su propio bloque
$pdf->SetXY($bloque2_x, $bloque_y); // Posición inicial del Bloque 1
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(70, 6, 'Entregue equipo', 0, 1, 'L'); // Centrado en el bloque
$pdf->Ln(8);

$pdf->SetX($bloque2_x); // Mantener alineado en la posición de Bloque 1
$pdf->Ln(10);
$pdf->Cell(70, 6,utf8_decode($nombre_encargadoTIC), 0, 1, 'L'); // Centrado
$pdf->SetX($bloque2_x);
$pdf->Cell(70, 6, '______________________________', 0, 1, 'C'); // Línea centrada
$pdf->SetX($bloque2_x);
$pdf->Cell(70, 6, 'Responsable TIC, equipo de computo', 0, 1, 'C'); // Centrado

// BLOQUE 2 - Alineado a la izquierda y centrado en su propio bloque
$pdf->SetXY($bloque1_x, $bloque_y); // Posición inicial del Bloque 2
$pdf->SetFont('Arial', '', 12);
$pdf->MultiCell(70, 6, utf8_decode($texto4), 0, 'L'); // Centrado en el bloque
$pdf->SetX($bloque1_x);
$pdf->Ln(6);
$pdf->SetX($bloque1_x);
$pdf->Cell(70, 6, '______________________________', 0, 1, 'C'); // Línea centrada
$pdf->SetX($bloque1_x);
$pdf->Cell(70, 6, 'Firma', 0, 1, 'C'); // Centrado





// Salida del PDF
$pdf->Output();
