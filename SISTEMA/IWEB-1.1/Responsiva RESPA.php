<?php
require('fpdf/fpdf.php');
session_start();
include 'conexion.php';

$servicetag = $_GET['servicetag'];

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

// Consultas para obtener datos del equipo y usuario
$sql = "SELECT modelo, tipo, ubicacion, marca, planta, usuario_asignado, no_responsiva, procesador, rom, ram, version_office, fecha_asignacion FROM equipos WHERE servicetag = ?";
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
$ubicacion = $row['ubicacion'];
$marca = $row['marca'];
$planta = $row['planta'];
$usuario_asignado = $row['usuario_asignado'];
$no_responsiva = $row['no_responsiva'];
$procesador = $row['procesador'];
$rom = $row['rom'];
$ram = $row['ram'];
$version_office = $row['version_office'];
$fecha_asignacion = $row['fecha_asignacion'];

// Convertir la fecha de asignación a un objeto DateTime
$fecha_datetime = new DateTime($fecha_asignacion);
$dia = $fecha_datetime->format('j');
$mes = $meses[$fecha_datetime->format('F')];
$anio = $fecha_datetime->format('Y');

// Construir el formato de fecha personalizado
$fecha_formateada = $dia . ' de ' . $mes . ' del ' . $anio;

$sql = "SELECT nombre, puesto FROM usuarios_iweb WHERE nomina = ?";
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

$sql = "SELECT nombre, puesto FROM usuarios_sistema WHERE planta = ? AND encargado_tic='SI'";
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

$sql = "SELECT encabezado, piepagina, texto FROM documentosnc WHERE id != ?";
$stmt = $conn->prepare($sql);

// Define una variable para el valor que deseas pasar
$id = 0;

// Enlaza la variable en lugar de un valor literal
$stmt->bind_param("s", $id);
$stmt->execute();
$result = $stmt->get_result();

if (!$row = $result->fetch_assoc()) {
    echo "Error: Encabezado o Pie de pagina no encontrado.";
    exit;
}

$encabezado = $row['encabezado'];
$piepagina = $row['piepagina'];
$texto_documento = $row['texto'];



//ACCESORIOS OBTENER DATOS

//COMPROBANDO QUE TENGA MONITOR
$sql = "SELECT nserie FROM accesorios WHERE tipo = 'MONITOR' AND equipo_asignado = '$servicetag'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {

    $sql = "SELECT nserie, marca, modelo FROM accesorios WHERE tipo = 'MONITOR' AND equipo_asignado = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $servicetag);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $monitorNserie  = $row['nserie'];
    $monitorMarca  = $row['marca'];
    $monitorModelo  = $row['modelo'];
} else {
    $monitorNserie = 'NO';
}

//COMPROBANDO QUE TENGA TECLADO
$sql = "SELECT nserie FROM accesorios WHERE tipo = 'TECLADO' AND equipo_asignado = '$servicetag'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {

    $sql = "SELECT nserie, marca, modelo FROM accesorios WHERE tipo = 'TECLADO' AND equipo_asignado = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $servicetag);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $tecladoNserie  = $row['nserie'];
    $tecladoMarca  = $row['marca'];
    $tecladoModelo  = $row['modelo'];
} else {
    $tecladoNserie = 'NO';
}

//COMPROBANDO QUE TENGA MOUSE
$sql = "SELECT nserie FROM accesorios WHERE tipo = 'MOUSE' AND equipo_asignado = '$servicetag'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {

    $sql = "SELECT nserie, marca, modelo FROM accesorios WHERE tipo = 'MOUSE' AND equipo_asignado = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $servicetag);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $mouseNserie  = $row['nserie'];
    $mouseMarca  = $row['marca'];
    $mouseModelo  = $row['modelo'];
} else {
    $mouseNserie = 'NO';
}



//COMPROBANDO QUE TENGA MOUSE
$sql = "SELECT nserie FROM accesorios WHERE tipo = 'MALETIN' AND equipo_asignado = '$servicetag'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {

    $sql = "SELECT nserie, marca, modelo FROM accesorios WHERE tipo = 'MALETIN' AND equipo_asignado = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $servicetag);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $maletinNserie  = $row['nserie'];
    $maletinMarca  = $row['marca'];
    $maletinModelo  = $row['modelo'];
} else {
    $maletinNserie = 'NO';
}

//COMPROBANDO QUE TENGA CARGADOR
$sql = "SELECT nserie FROM accesorios WHERE tipo = 'CARGADOR' AND equipo_asignado = '$servicetag'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {

    $sql = "SELECT nserie, marca, modelo FROM accesorios WHERE tipo = 'CARGADOR' AND equipo_asignado = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $servicetag);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $cargadorNserie  = $row['nserie'];
    $cargadorMarca  = $row['marca'];
    $cargadorModelo  = $row['modelo'];
} else {
    $cargadorNserie = 'N/A';
}

//COMPROBANDO QUE TENGA AUDIFONOS
$sql = "SELECT nserie FROM accesorios WHERE tipo = 'AUDIFONOS' AND equipo_asignado = '$servicetag'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {

    $sql = "SELECT nserie, marca, modelo FROM accesorios WHERE tipo = 'AUDIFONOS' AND equipo_asignado = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $servicetag);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $audifonosNserie  = $row['nserie'];
    $audifonosMarca  = $row['marca'];
    $audifonosModelo  = $row['modelo'];
} else {
    $audifonosNserie = 'N/A';
}

//COMPROBANDO QUE TENGA DISCO DURO EXTERNO
$sql = "SELECT nserie FROM accesorios WHERE tipo = 'DISCO DURO EXTERNO' AND equipo_asignado = '$servicetag'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {

    $sql = "SELECT nserie, marca, modelo FROM accesorios WHERE tipo = 'DISCO DURO EXTERNO' AND equipo_asignado = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $servicetag);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $discoNserie  = $row['nserie'];
    $discoMarca  = $row['marca'];
    $discoModelo  = $row['modelo'];
} else {
    $discoNserie = 'N/A';
}

//COMPROBANDO QUE TENGA ADAPTADOR
$sql = "SELECT nserie FROM accesorios WHERE tipo = 'ADAPTADOR' AND equipo_asignado = '$servicetag'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {

    $sql = "SELECT nserie, marca, modelo FROM accesorios WHERE tipo = 'ADAPTADOR' AND equipo_asignado = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $servicetag);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $adaptadorNserie  = $row['nserie'];
    $adaptadorMarca  = $row['marca'];
    $adaptadorModelo  = $row['modelo'];
} else {
    $adaptadorNserie = 'N/A';
}

//COMPROBANDO QUE TENGA OTRO ACCESORIO
$sql = "SELECT nserie FROM accesorios WHERE tipo = 'OTRO' AND equipo_asignado = '$servicetag'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {

    $sql = "SELECT nserie, marca, modelo FROM accesorios WHERE tipo = 'OTRO' AND equipo_asignado = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $servicetag);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $otroNserie  = $row['nserie'];
    $otroMarca  = $row['marca'];
    $otroModelo  = $row['modelo'];
} else {
    $otroNserie = 'N/A';
}



// Creación de la clase PDF personalizada
class PDF extends FPDF
{
    function Header()
{
    global $no_responsiva;
    global $encabezado;
    
    // Establece la posición para la imagen del encabezado
    $this->Image('Archivo_IMG/Logo Grupak JPG.jpg', 20, 6, 45);
    
    // Configura la fuente para el resto del encabezado
    $this->SetFont('Arial', '', 12);
    
    // Establece una posición absoluta para el texto de referencia
    $this->SetXY(33, 10); // Ajusta el X e Y según sea necesario
    $this->Cell(0, 1,$encabezado, 0, 1, 'L');
    
    $this->SetMargins(20, 20, 25);
    // Muestra el número de responsiva en la esquina superior derecha
    $this->SetFont('Arial', 'B', 12);
    $this->SetXY(-50, 10); // Posiciona hacia la derecha
    $this->Cell(0, 10, 'No. ' . $no_responsiva, 0, 0, 'R');
    $this->Ln(20);
}

function Footer()
{
   
    global $piepagina;
    
    // Posiciona el pie de página cerca de la parte inferior
    $this->SetY(-20); // Espacio en relación al borde inferior
    
    // Configura la fuente y el contenido del pie de página
    $this->SetFont('Arial', '', 12);
    $this->Cell(0, 10,$piepagina, 0, 0, 'R');

    // Opcional: agregar imagen de fondo según la planta (asegúrate de que el código esté dentro de una condición válida)
    /*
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
    */
}

}

// Creación del PDF
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetMargins(20, 20, 25);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 3, '', 0, 1, 'L');
$pdf->Cell(0, 10, 'FORMATO DE RESPONSIVA DE EQUIPO DE COMPUTO', 0, 1, 'L');
$pdf->Cell(0, 3, utf8_decode('Atención'), 0, 1, 'L');

// Texto de introducción
$texto = "Director de Tecnologías de Información y Comunicaciones.
Con fecha $fecha_formateada recibí como herramienta de trabajo el equipo de cómputo con la siguiente descripción:";

$texto3 = "Recibo de conformidad el equipo referido en la presente responsiva de equipo de cómputo, el cual es herramienta de trabajo y propiedad de Grupak Operaciones S.A de CV obligándome hacia Grupak Operaciones S.A de CV a hacer buen uso de éste, y a guardarlo y a conservarlo en las mismas condiciones en que lo recibo, para restituirlo cuando Grupak Operaciones S.A de CV lo solicite. Asimismo, me obligo a responder de los menoscabos, daños y perjuicios que el equipo sufriere al tenerlo bajo mi guarda y custodia, y entiendo y acepto que no puedo retener el equipo en forma alguna, por ser éste propiedad de Grupak Operaciones S.A de CV, y estoy consciente que la ley considera como abuso de confianza el hecho de disponer del equipo, incluyendo la ilegítima posesión del mismo, a pesar de ser éste requerido formalmente por Grupak Operaciones S.A de C.V.

En este documento manifiesto que leí la Política de Equipo de Cómputo (G-TI-DT-001), que se encuentra disponible en Opentext; misma que se actualizara periódicamente sin previo aviso, por lo tanto, es mi responsabilidad ingresar al sistema para enterarme de nuevas actualizaciones de esta política y de todas aquellas que se vayan generando en el área TIC para hacer el mejor uso de la infraestructura que tenemos en la organización.

Una vez leida la presente carta responsiva, y enterado de su contenido y alcances legales frente a sanciones civiles y penales, así como a las responsabilidades que me pueden ser imputadas en los terminos de la Ley por el imcumplimiento a lo aqui acordado, lo firmo y acepto a mi entera satisfaccion y conformidad.

En caso de presentar algun problema con el equipo tendra que reportarlo inmediatamente al Area TIC para dictaminar un diagnostico.
";

$pdf->SetFont('Arial', '', 11);
$pdf->MultiCell(0, 6, utf8_decode($texto), 0, 'J');
$pdf->Ln(5);

// Tabla de especificaciones del equipo
$pdf->SetFont('Arial', 'B', 11);
$pdf->SetFillColor(0, 0, 0);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(0, 6, 'EQUIPO DE COMPUTO', 0, 1, 'L', true);
$pdf->SetTextColor(0, 0, 0);

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(60, 6, 'SERVICE TAG:', 'LTB', 0, 'L'); // Sin borde derecho
$pdf->SetFont('Arial', '', 11);
$pdf->Cell(0, 6, $servicetag, 'RTB', 1, 'L'); // Sin borde izquierdo

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(60, 6, 'MARCA Y MODELO:', 'LTB', 0, 'L'); // Sin borde derecho
$pdf->SetFont('Arial', '', 11);
$pdf->Cell(0, 6, $marca . ' ' . $modelo, 'RTB', 1, 'L'); // Sin borde izquierdo

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(60, 6, 'PROCESADOR:', 'LTB', 0, 'L'); // Sin borde derecho
$pdf->SetFont('Arial', '', 11);
$pdf->Cell(0, 6, $procesador, 'RTB', 1, 'L'); // Sin borde izquierdo

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(60, 6, 'MEMORIA:', 'LTB', 0, 'L'); // Sin borde derecho
$pdf->SetFont('Arial', '', 11);
$pdf->Cell(0, 6, $ram, 'RTB', 1, 'L'); // Sin borde izquierdo

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(60, 6, 'DISCO DURO:', 'LTB', 0, 'L'); // Sin borde derecho
$pdf->SetFont('Arial', '', 11);
$pdf->Cell(0, 6, $rom, 'RTB', 1, 'L'); // Sin borde izquierdo

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(60, 6, 'TIPO DE M. OFFICE:', 'LTB', 0, 'L'); // Sin borde derecho
$pdf->SetFont('Arial', '', 11);
$pdf->Cell(0, 6, $version_office, 'RTB', 1, 'L'); // Sin borde izquierdo

$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 11);
$pdf->SetFillColor(0, 0, 0);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(0, 6, 'EQUIPO ADICIONAL', 0, 1, 'L', true);
$pdf->SetTextColor(0, 0, 0);

// FILA 1: MONITOR
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(20, 6, 'MONITOR:', 'L:TBD', 0, 'L');
if ($monitorNserie == 'NO') {
    // Columna 3: Cuadro sin sombreado y texto "No" sin bordes izquierdo y derecho
    $pdf->Cell(10, 6, '', 'RTB', 0, 'L'); // Cuadro sin sombreado
    // Columna 2: Cuadro sombreado y texto "Sí" sin borde izquierdo
    $pdf->SetFont('Arial', '', 9);
    $pdf->Cell(4, 6, '', 1, 0, 'L'); // Cuadro sin sombreado
    $pdf->Cell(6, 6, 'Si', 'TBD', 0); // Texto "Sí" sin borde derecho
    // Columna 3: Cuadro sin sombreado y texto "No" sin bordes izquierdo y derecho

    $pdf->Cell(4, 6, 'X', 1, 0, 'C'); // Cuadro sombreado
    $pdf->Cell(10, 6, 'No', 'TBD', 0); // Texto "Sí" sin borde derecho
    // Columna 4: Marca y Modelo sin bordes
    $pdf->Cell(55, 6, "Marca/Modelo: N/A", 'TBD', 0, 'L');
    // Columna 5: Número de serie sin borde izquierdo
    $pdf->Cell(0, 6, "# de Serie: N/A", 'RTB', 1, 'L');
} else {

    // Columna 3: Cuadro sin sombreado y texto "No" sin bordes izquierdo y derecho
    $pdf->Cell(10, 6, '', 'RTB', 0, 'L'); // Cuadro sin sombreado
    // Columna 2: Cuadro sombreado y texto "Sí" sin borde izquierdo
    $pdf->SetFont('Arial', '', 9);
    $pdf->Cell(4, 6, 'X', 1, 0, 'C'); // Cuadro sombreado
    $pdf->Cell(6, 6, 'Si', 'TBD', 0); // Texto "Sí" sin borde derecho
    // Columna 3: Cuadro sin sombreado y texto "No" sin bordes izquierdo y derecho
    $pdf->Cell(4, 6, '', 1, 0, 'L'); // Cuadro sin sombreado
    $pdf->Cell(10, 6, 'No', 'TBD', 0); // Texto "Sí" sin borde derecho
    // Columna 4: Marca y Modelo sin bordes
    $pdf->Cell(55, 6, "Marca/Modelo: " . $monitorMarca . " " . $monitorModelo, 'TBD', 0, 'L');
    // Columna 5: Número de serie sin borde izquierdo
    $pdf->Cell(0, 6, "# de Serie: " . $monitorNserie, 'RTB', 1, 'L');
}

// FILA 2: TECLADO
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(20, 6, 'TECLADO:', 'L:TBD', 0, 'L');
if ($tecladoNserie == 'NO') {
    // Columna 3: Cuadro sin sombreado y texto "No" sin bordes izquierdo y derecho
    $pdf->Cell(10, 6, '', 'RTB', 0, 'L'); // Cuadro sin sombreado
    // Columna 2: Cuadro sombreado y texto "Sí" sin borde izquierdo
    $pdf->SetFont('Arial', '', 9);
    $pdf->Cell(4, 6, '', 1, 0, 'L'); // Cuadro sin sombreado
    $pdf->Cell(6, 6, 'Si', 'TBD', 0); // Texto "Sí" sin borde derecho
    // Columna 3: Cuadro sin sombreado y texto "No" sin bordes izquierdo y derecho

    $pdf->Cell(4, 6, 'X', 1, 0, 'C'); // Cuadro sombreado
    $pdf->Cell(10, 6, 'No', 'TBD', 0); // Texto "Sí" sin borde derecho
    // Columna 4: Marca y Modelo sin bordes
    $pdf->Cell(55, 6, "Marca/Modelo: N/A", 'TBD', 0, 'L');
    // Columna 5: Número de serie sin borde izquierdo
    $pdf->Cell(0, 6, "# de Serie: N/A", 'RTB', 1, 'L');
} else {

    // Columna 3: Cuadro sin sombreado y texto "No" sin bordes izquierdo y derecho
    $pdf->Cell(10, 6, '', 'RTB', 0, 'L'); // Cuadro sin sombreado
    // Columna 2: Cuadro sombreado y texto "Sí" sin borde izquierdo
    $pdf->SetFont('Arial', '', 9);
    $pdf->Cell(4, 6, 'X', 1, 0, 'C'); // Cuadro sombreado
    $pdf->Cell(6, 6, 'Si', 'TBD', 0); // Texto "Sí" sin borde derecho
    // Columna 3: Cuadro sin sombreado y texto "No" sin bordes izquierdo y derecho
    $pdf->Cell(4, 6, '', 1, 0, 'L'); // Cuadro sin sombreado
    $pdf->Cell(10, 6, 'No', 'TBD', 0); // Texto "Sí" sin borde derecho
    // Columna 4: Marca y Modelo sin bordes
    $pdf->Cell(55, 6, "Marca/Modelo: " . $tecladoMarca . " " . $tecladoModelo, 'TBD', 0, 'L');
    // Columna 5: Número de serie sin borde izquierdo
    $pdf->Cell(0, 6, "# de Serie: " . $tecladoNserie, 'RTB', 1, 'L');
}

// FILA 3: MOUSE
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(20, 6, 'MOUSE:', 'L:TBD', 0, 'L');
if ($mouseNserie == 'NO') {
    // Columna 3: Cuadro sin sombreado y texto "No" sin bordes izquierdo y derecho
    $pdf->Cell(10, 6, '', 'RTB', 0, 'L'); // Cuadro sin sombreado
    // Columna 2: Cuadro sombreado y texto "Sí" sin borde izquierdo
    $pdf->SetFont('Arial', '', 9);
    $pdf->Cell(4, 6, '', 1, 0, 'L'); // Cuadro sin sombreado
    $pdf->Cell(6, 6, 'Si', 'TBD', 0); // Texto "Sí" sin borde derecho
    // Columna 3: Cuadro sin sombreado y texto "No" sin bordes izquierdo y derecho

    $pdf->Cell(4, 6, 'X', 1, 0, 'C'); // Cuadro sombreado
    $pdf->Cell(10, 6, 'No', 'TBD', 0); // Texto "Sí" sin borde derecho
    // Columna 4: Marca y Modelo sin bordes
    $pdf->Cell(55, 6, "Marca/Modelo: N/A", 'TBD', 0, 'L');
    // Columna 5: Número de serie sin borde izquierdo
    $pdf->Cell(0, 6, "# de Serie: N/A", 'RTB', 1, 'L');
} else {

    // Columna 3: Cuadro sin sombreado y texto "No" sin bordes izquierdo y derecho
    $pdf->Cell(10, 6, '', 'RTB', 0, 'L'); // Cuadro sin sombreado
    // Columna 2: Cuadro sombreado y texto "Sí" sin borde izquierdo
    $pdf->SetFont('Arial', '', 9);
    $pdf->Cell(4, 6, 'X', 1, 0, 'C'); // Cuadro sombreado
    $pdf->Cell(6, 6, 'Si', 'TBD', 0); // Texto "Sí" sin borde derecho
    // Columna 3: Cuadro sin sombreado y texto "No" sin bordes izquierdo y derecho
    $pdf->Cell(4, 6, '', 1, 0, 'L'); // Cuadro sin sombreado
    $pdf->Cell(10, 6, 'No', 'TBD', 0); // Texto "Sí" sin borde derecho
    // Columna 4: Marca y Modelo sin bordes
    $pdf->Cell(55, 6, "Marca/Modelo: " . $mouseMarca . " " . $mouseModelo, 'TBD', 0, 'L');
    // Columna 5: Número de serie sin borde izquierdo
    $pdf->Cell(0, 6, "# de Serie: " . $mouseNserie, 'RTB', 1, 'L');
}

// FILA 4: MALETIN
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(20, 6, 'MALETIN:', 'L:TBD', 0, 'L');
if ($maletinNserie == 'NO') {
    // Columna 3: Cuadro sin sombreado y texto "No" sin bordes izquierdo y derecho
    $pdf->Cell(10, 6, '', 'RTB', 0, 'L'); // Cuadro sin sombreado
    // Columna 2: Cuadro sombreado y texto "Sí" sin borde izquierdo
    $pdf->SetFont('Arial', '', 9);
    $pdf->Cell(4, 6, '', 1, 0, 'L'); // Cuadro sin sombreado
    $pdf->Cell(6, 6, 'Si', 'TBD', 0); // Texto "Sí" sin borde derecho
    // Columna 3: Cuadro sin sombreado y texto "No" sin bordes izquierdo y derecho

    $pdf->Cell(4, 6, 'X', 1, 0, 'C'); // Cuadro sombreado
    $pdf->Cell(10, 6, 'No', 'TBD', 0); // Texto "Sí" sin borde derecho
    // Columna 4: Marca y Modelo sin bordes
    $pdf->Cell(55, 6, "Marca/Modelo: N/A", 'TBD', 0, 'L');
    // Columna 5: Número de serie sin borde izquierdo
    $pdf->Cell(0, 6, "# de Serie: N/A", 'RTB', 1, 'L');
} else {

    // Columna 3: Cuadro sin sombreado y texto "No" sin bordes izquierdo y derecho
    $pdf->Cell(10, 6, '', 'RTB', 0, 'L'); // Cuadro sin sombreado
    // Columna 2: Cuadro sombreado y texto "Sí" sin borde izquierdo
    $pdf->SetFont('Arial', '', 9);
    $pdf->Cell(4, 6, 'X', 1, 0, 'C'); // Cuadro sombreado
    $pdf->Cell(6, 6, 'Si', 'TBD', 0); // Texto "Sí" sin borde derecho
    // Columna 3: Cuadro sin sombreado y texto "No" sin bordes izquierdo y derecho
    $pdf->Cell(4, 6, '', 1, 0, 'L'); // Cuadro sin sombreado
    $pdf->Cell(10, 6, 'No', 'TBD', 0); // Texto "Sí" sin borde derecho
    // Columna 4: Marca y Modelo sin bordes
    $pdf->Cell(55, 6, "Marca/Modelo: " . $maletinMarca . " " . $maletinModelo, 'TBD', 0, 'L');
    // Columna 5: Número de serie sin borde izquierdo
    $pdf->Cell(0, 6, "# de Serie: " . $maletinNserie, 'RTB', 1, 'L');
}

// FILA 5: ACCESORIOS
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(30, 6, 'ACCESORIOS:', 'LTR', 0, 'L');

if ($cargadorNserie == 'N/A' and $discoNserie == 'N/A' and $audifonosNserie == 'N/A' and $adaptadorNserie == 'N/A' and $otroNserie == 'N/A') {

     // Columna 2: Cuadro sombreado y texto "Sí" sin borde izquierdo
     $pdf->SetFont('Arial', '', 9);
     $pdf->Cell(4, 6, '', 1, 0, 'L'); // Cuadro sombreado
     $pdf->Cell(6, 6, 'Si', 'L', 0, 'C'); // Texto "Sí" sin borde derecho
     // Columna 3: Cuadro sin sombreado y texto "No" sin bordes izquierdo y derecho
 
     $pdf->Cell(4, 6, 'X', 1, 0, 'C'); // Cuadro sin sombreado
     $pdf->Cell(10, 7, 'No', '', 0); // Texto "Sí" sin borde derecho
     // Columna 4: Marca y Modelo sin bordes
     $pdf->Cell(55, 6, "Cargador: " . $cargadorNserie, '', 0);
     // Columna 5: Número de serie sin borde izquierdo
     $pdf->Cell(0, 6, "DiscoExt: " . $discoNserie, 'R', 1, 'L');

} else if ($cargadorNserie || $discoNserie || $audifonosNserie || $adaptadorNserie || $otroNserie <> 'N/A') {

    // Columna 2: Cuadro sombreado y texto "Sí" sin borde izquierdo
    $pdf->SetFont('Arial', '', 9);
    $pdf->Cell(4, 6, 'X', 1, 0, 'C'); // Cuadro sombreado
    $pdf->Cell(6, 6, 'Si', 'L', 0, 'C'); // Texto "Sí" sin borde derecho
    // Columna 3: Cuadro sin sombreado y texto "No" sin bordes izquierdo y derecho

    $pdf->Cell(4, 6, '', 1, 0, 'L'); // Cuadro sin sombreado
    $pdf->Cell(10, 7, 'No', '', 0); // Texto "Sí" sin borde derecho
    // Columna 4: Marca y Modelo sin bordes
    $pdf->Cell(55, 6, "Cargador: " . $cargadorNserie, '', 0);
    // Columna 5: Número de serie sin borde izquierdo
    $pdf->Cell(0, 6, "DiscoExt: " . $discoNserie, 'R', 1, 'L');
}

// FILA 6: ACCESORIOS
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(30, 6, 'USB / OTROS', 'LR', 0, 'L');
if ($audifonosNserie || $adaptadorNserie == 'N/A') {
    $pdf->SetFont('Arial', '', 9);
    $pdf->Cell(24, 6, '', '', 0); // Texto "Sí" sin borde derecho
    // Columna 4: Marca y Modelo sin bordes
    $pdf->Cell(55, 6, "Audifonos: " . $audifonosNserie, '', 0, 'L');

    // Columna 5: Número de serie sin borde izquierdo
    $pdf->Cell(0, 6, "Adaptador: " . $adaptadorNserie, 'R', 1, 'L');
} else {

    $pdf->SetFont('Arial', '', 9);
    $pdf->Cell(24, 6, '', 'TBD', 0); // Texto "Sí" sin borde derecho
    // Columna 4: Marca y Modelo sin bordes
    $pdf->Cell(55, 6, "Audifonos: " . $audifonosNserie, '', 0, 'L');

    // Columna 5: Número de serie sin borde izquierdo
    $pdf->Cell(0, 6, "Adaptador: " . $adaptadorNserie, 'R', 1, 'L');
}

// FILA 7: ACCESORIOS
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(30, 6, '', 'LRB', 0);
if ($otroNserie == 'N/A') {
    $pdf->SetFont('Arial', '', 9);
    $pdf->Cell(24, 6, '', 'B', 0);
    // Columna 5: Número de serie sin borde izquierdo
    $pdf->Cell(0, 6, "Otro(s): " . $otroNserie, 'RB', 1, 'L');
} else {
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(24, 6, '', 'B', 0);
    // Columna 5: Número de serie sin borde izquierdo
    $pdf->Cell(0, 6, "Otro(s): " . $otroNserie, 'RB', 1, 'L');
}

$pdf->Ln(5);

// Texto adicional
$pdf->SetFont('Arial', '', 11);
$pdf->MultiCell(0, 6, utf8_decode($texto_documento), 0, 'J');
$pdf->Ln(10);

// Bloques de firma
$texto4 = "Recibí equipo y acepto los términos que se mencionan.\nNombre: $nombre_UsuarioA\nPuesto: $puesto_UsuarioA";

// Configuración de posiciones de bloques
$bloque1_x = 120; // Posición X para Bloque 1 alineado a la derecha
$bloque2_x = 20;  // Posición X para Bloque 2 alineado a la izquierda
$bloque_y = $pdf->GetY() + 10; // Ajuste de posición Y, ambos bloques en la misma fila

// BLOQUE 1 - Alineado a la derecha y centrado en su propio bloque
$pdf->SetXY($bloque2_x, $bloque_y); // Posición inicial del Bloque 1
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(70, 6, 'Entregue equipo', 0, 1, 'L'); // Centrado en el bloque
$pdf->Ln(9);

$pdf->SetX($bloque2_x); // Mantener alineado en la posición de Bloque 1
$pdf->Ln(10);
$pdf->SetX($bloque2_x); // Mantener alineado en la posición de Bloque 1
$pdf->Cell(70, 6, utf8_decode($nombre_encargadoTIC), 0, 1, 'C'); // Centrado
$pdf->SetX($bloque2_x);
$pdf->Cell(70, 6, '______________________________', 0, 1, 'C'); // Línea centrada
$pdf->SetX($bloque2_x);
$pdf->Cell(70, 6, utf8_decode('Responsable TIC, equipo de cómputo'), 0, 1, 'C'); // Centrado

// BLOQUE 2 - Alineado a la izquierda y centrado en su propio bloque
$pdf->SetXY($bloque1_x, $bloque_y); // Posición inicial del Bloque 2
$pdf->SetFont('Arial', '', 12);
$pdf->MultiCell(70, 6, utf8_decode($texto4), 0, 'L'); // Centrado en el bloque
$pdf->SetX($bloque1_x);
$pdf->Ln(7);
$pdf->SetX($bloque1_x);
$pdf->Cell(70, 6, '______________________________', 0, 1, 'C'); // Línea centrada
$pdf->SetX($bloque1_x);
$pdf->Cell(70, 6, 'Firma', 0, 1, 'C'); // Centrado

// Salida del PDF
$pdf->Output();
