<?php

require 'vendor/autoload.php';
require 'conexion.php';

use PhpOffice\PhpWord\TemplateProcessor;

/*====================================
CONVERTIR WORD A PDF
====================================*/
function convertirWordAPdf($archivoWord, $directorioSalida){

    $archivoWord = realpath($archivoWord);
    $directorioSalida = realpath($directorioSalida);

    if(!$archivoWord || !$directorioSalida){
        return false;
    }

    // Buscar LibreOffice en Windows y Linux.
    $comando = '';

    if(strtoupper(substr(PHP_OS, 0, 3)) === 'WIN'){
        $posibles = [
            'C:\\Program Files\\LibreOffice\\program\\soffice.exe',
            'C:\\Program Files (x86)\\LibreOffice\\program\\soffice.exe'
        ];

        foreach($posibles as $posible){
            if(file_exists($posible)){
                $comando = escapeshellarg($posible);
                break;
            }
        }

        if($comando === ''){
            $comando = 'soffice';
        }
    }else{
        $comando = 'libreoffice';
    }

    $cmd = $comando
        . ' --headless --convert-to pdf --outdir '
        . escapeshellarg($directorioSalida)
        . ' '
        . escapeshellarg($archivoWord)
        . ' 2>&1';

    @shell_exec($cmd);

    $pdf = $directorioSalida . DIRECTORY_SEPARATOR
        . pathinfo($archivoWord, PATHINFO_FILENAME) . '.pdf';

    return file_exists($pdf) ? $pdf : false;
}

function mayusculas($texto){
    return mb_strtoupper($texto ?? '', 'UTF-8');
}

$tipo_persona = $_POST['tipo_persona'] ?? 'fisica';

$tecnologia_generacion =
($_POST['tecnologia_generacion'] ?? '') == 'OTRO'
?
($_POST['otro_tecnologia'] ?? '')
:
($_POST['tecnologia_generacion'] ?? '');

$datos = [

'nombre_cliente' => mayusculas($_POST['nombre_cliente'] ?? ''),
'razon_social' => mayusculas($_POST['razon_social'] ?? ''),
'representante_legal' => mayusculas($_POST['representante_legal'] ?? ''),
'ine' => mayusculas($_POST['ine'] ?? ''),
'tn' => mayusculas($_POST['tn'] ?? ''),
'rpu' => mayusculas($_POST['rpu'] ?? ''),
'rmu' => mayusculas($_POST['rmu'] ?? ''),
'cuenta' => mayusculas($_POST['cuenta'] ?? ''),
'direccion' => mayusculas($_POST['direccion'] ?? ''),
'tarifa' => mayusculas($_POST['tarifa'] ?? ''),
'telefono' => mayusculas($_POST['telefono'] ?? ''),
'correo' => $_POST['correo'] ?? '',
'medidor' => mayusculas($_POST['medidor'] ?? ''),
'capacidad_kw' => mayusculas($_POST['capacidad_kw'] ?? ''),
'voltaje' => mayusculas($_POST['voltaje'] ?? ''),
'fases' => mayusculas($_POST['fases'] ?? ''),
'hilos' => mayusculas($_POST['hilos'] ?? ''),
'tipo_persona' => mayusculas($tipo_persona),
'ciudad' => mayusculas($_POST['ciudad'] ?? ''),
'tipo_medidor' => mayusculas($_POST['tipo_medidor'] ?? ''),
'tecnologia_generacion' => mayusculas($tecnologia_generacion),
'elregimen' => mayusculas($_POST['elregimen'] ?? ''),
'numero_interconexion' => mayusculas($_POST['numero_interconexion'] ?? ''),
'fecha_escritura' => mayusculas($_POST['fecha_escritura'] ?? ''),
'numero_escritura' => mayusculas($_POST['numero_escritura'] ?? ''),
'notario' => mayusculas($_POST['notario'] ?? ''),
'numero_notario' => mayusculas($_POST['numero_notario'] ?? ''),
'ciudad_notario' => mayusculas($_POST['ciudad_notario'] ?? ''),
'dia' => mayusculas($_POST['dia'] ?? ''),
'mes' => mayusculas($_POST['mes'] ?? ''),
'anio' => mayusculas($_POST['anio'] ?? ''),
'dia1' => mayusculas($_POST['dia1'] ?? ''),
'mes1' => mayusculas($_POST['mes1'] ?? ''),
'anio1' => mayusculas($_POST['anio1'] ?? ''),
'domicilio_convencional' => mayusculas($_POST['domicilio_convencional'] ?? ''),
'documento_legal' => mayusculas($_POST['documento_legal'] ?? '')

];

/*====================================
GUARDAR O ACTUALIZAR EN BASE DE DATOS
====================================*/

/*
 * GUARDA TODOS los campos que llegan del formulario y que existen en la tabla
 * clientes. Si el RPU ya existe se actualiza el registro completo; si no existe
 * se inserta uno nuevo.
 */
$columnasBD = [
    'rpu', 'nombre_cliente', 'razon_social', 'representante_legal', 'ine', 'tn',
    'rmu', 'cuenta', 'direccion', 'tarifa', 'telefono', 'correo', 'medidor',
    'capacidad_kw', 'voltaje', 'fases', 'hilos', 'tipo_persona', 'ciudad',
    'tipo_medidor', 'tecnologia_generacion', 'elregimen', 'numero_interconexion',
    'fecha_escritura', 'numero_escritura', 'notario', 'numero_notario',
    'ciudad_notario', 'dia', 'mes', 'anio', 'dia1', 'mes1', 'anio1',
    'domicilio_convencional', 'documento_legal'
];

/* Verificar que la tabla tenga las columnas nuevas antes de guardar. */
$columnasExistentes = [];
$resColumnas = $conn->query("SHOW COLUMNS FROM clientes");
if($resColumnas){
    while($col = $resColumnas->fetch_assoc()){
        $columnasExistentes[] = $col['Field'];
    }
}

// Solo se utilizan columnas que realmente existen en la BD.
$columnasGuardar = array_values(array_filter($columnasBD, function($col) use ($columnasExistentes){
    return in_array($col, $columnasExistentes, true);
}));

if(empty($columnasGuardar)){
    die('No se encontraron columnas compatibles en la tabla clientes.');
}

if($datos['rpu'] === ''){
    die('El RPU es obligatorio para guardar el cliente.');
}

$consulta = $conn->prepare("SELECT id FROM clientes WHERE rpu=? LIMIT 1");
if(!$consulta){
    die('Error al preparar la consulta: ' . $conn->error);
}
$consulta->bind_param("s", $datos['rpu']);
$consulta->execute();
$resultado = $consulta->get_result();

if($resultado->num_rows > 0){

    $fila = $resultado->fetch_assoc();
    $idCliente = (int)$fila['id'];

    $sets = [];
    $valores = [];
    foreach($columnasGuardar as $columna){
        if($columna !== 'rpu'){
            $sets[] = "`$columna`=?";
            $valores[] = $datos[$columna] ?? '';
        }
    }

    if(!empty($sets)){
        $sql = "UPDATE clientes SET " . implode(', ', $sets) . " WHERE id=?";
        $valores[] = $idCliente;
        $stmt = $conn->prepare($sql);
        if(!$stmt){
            die('Error al preparar la actualización: ' . $conn->error);
        }
        $tipos = str_repeat('s', count($valores)-1) . 'i';
        $stmt->bind_param($tipos, ...$valores);
        if(!$stmt->execute()){
            die('Error al actualizar el cliente: ' . $stmt->error);
        }
        $stmt->close();
    }

}else{

    $nombres = '`' . implode('`,`', $columnasGuardar) . '`';
    $marcadores = implode(',', array_fill(0, count($columnasGuardar), '?'));
    $valores = [];
    foreach($columnasGuardar as $columna){
        $valores[] = $datos[$columna] ?? '';
    }

    $stmt = $conn->prepare("INSERT INTO clientes ($nombres) VALUES ($marcadores)");
    if(!$stmt){
        die('Error al preparar la inserción: ' . $conn->error);
    }
    $tipos = str_repeat('s', count($valores));
    $stmt->bind_param($tipos, ...$valores);
    if(!$stmt->execute()){
        die('Error al guardar el cliente: ' . $stmt->error);
    }
    $stmt->close();
}

$consulta->close();

if($tipo_persona=="fisica"){

$archivos=[

'templates/persona_fisica_interconexion.docx',
'templates/persona_fisica_contraprestacion.docx'

];

}else{

$archivos=[

'templates/persona_moral_interconexion.docx',
'templates/persona_moral_contraprestacion.docx'

];

}

?>
<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>DOCUMENTOS GENERADOS</title>

<link rel="stylesheet" href="css/estilos.css">

</head>

<body>

<div class="contenedor">

<h1>DOCUMENTOS GENERADOS</h1>

<?php

foreach($archivos as $archivo){

    $template = new TemplateProcessor($archivo);

    foreach($datos as $campo => $valor){

        $template->setValue($campo,$valor);

    }

    $nombre = date("Ymd_His")."_".basename($archivo);

    $ruta = "documentos_generados/".$nombre;

    $template->saveAs($ruta);

    // Generar también la versión PDF conservando el documento Word original.
    $rutaPdfFisica = convertirWordAPdf($ruta, dirname($ruta));
    $rutaPdf = $rutaPdfFisica ? 'documentos_generados/' . basename($rutaPdfFisica) : '';

?>

<div style="border:1px solid #ccc;padding:20px;margin-bottom:20px;border-radius:10px;">

<h3><?php echo $nombre; ?></h3>

<div style="display:flex;gap:10px;flex-wrap:wrap;">

<a
class="descarga"
href="<?php echo $ruta; ?>"
download
style="flex:1;">

 📄 WORD

</a>

<?php if($rutaPdf !== ''){ ?>

<a
class="descarga"
href="<?php echo $rutaPdf; ?>"
download
style="flex:1;background:#b71c1c;color:white;">

 📕 PDF

</a>

<button
type="button"
style="flex:1;"
onclick="imprimirPDF('<?php echo htmlspecialchars($rutaPdf, ENT_QUOTES, 'UTF-8'); ?>')">

 🖨️ IMPRIMIR

</button>

<?php } else { ?>

<p style="width:100%;color:#b71c1c;">
No fue posible generar el PDF. Verifique que LibreOffice esté instalado en el servidor.
</p>

<?php } ?>

</div>

<br>

<form
action="enviar.php"
method="POST"
style="display:inline;">

<input
type="hidden"
name="archivo"
value="<?php echo $ruta; ?>">

<input
type="hidden"
name="correo"
value="<?php echo $datos['correo']; ?>">

<button type="submit">

 ENVIAR GMAIL

</button>

</form>

</div>

<?php

}

$conn->close();

?>

<script>
function imprimirPDF(ruta){
    const ventana = window.open(ruta, '_blank');

    if(!ventana){
        alert('El navegador bloqueó la ventana de impresión. Permita ventanas emergentes para este sitio.');
        return;
    }

    setTimeout(function(){
        ventana.focus();
        ventana.print();
    }, 1000);
}
</script>

<br>

<a
href="index.php"
class="descarga">

GENERAR NUEVOS CONTRATOS

</a>

</div>

</body>
</html>