<?php

require 'vendor/autoload.php';

use PhpOffice\PhpWord\TemplateProcessor;

function mayusculas($texto){
    return mb_strtoupper($texto ?? '', 'UTF-8');
}

$tipo_persona = $_POST['tipo_persona'] ?? 'fisica';

$tecnologia_generacion =
    ($_POST['tecnologia_generacion'] ?? '') === 'OTRO'
    ? ($_POST['otro_tecnologia'] ?? '')
    : ($_POST['tecnologia_generacion'] ?? '');

$datos = [

    // DATOS GENERALES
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
    'ciudad' => mayusculas($_POST['ciudad'] ?? ''),

    // FECHA INTERCONEXIÓN
    'dia' => mayusculas($_POST['dia'] ?? ''),
    'mes' => mayusculas($_POST['mes'] ?? ''),
    'anio' => mayusculas($_POST['anio'] ?? ''),

    // FECHA CONTRAPRESTACIÓN
    'dia1' => mayusculas($_POST['dia1'] ?? ''),
    'mes1' => mayusculas($_POST['mes1'] ?? ''),
    'anio1' => mayusculas($_POST['anio1'] ?? ''),

    // DATOS TÉCNICOS
    'medidor' => mayusculas($_POST['medidor'] ?? ''),
    'tipo_medidor' => mayusculas($_POST['tipo_medidor'] ?? ''),
    'capacidad_kw' => mayusculas($_POST['capacidad_kw'] ?? ''),
    'voltaje' => mayusculas($_POST['voltaje'] ?? ''),
    'fases' => mayusculas($_POST['fases'] ?? ''),
    'hilos' => mayusculas($_POST['hilos'] ?? ''),
    'tecnologia_generacion' => mayusculas($tecnologia_generacion),
    'elregimen' => mayusculas($_POST['elregimen'] ?? ''),
    'numero_interconexion' => mayusculas($_POST['numero_interconexion'] ?? ''),

    // DATOS LEGALES
    'domicilio_convencional' => mayusculas($_POST['domicilio_convencional'] ?? ''),
    'documento_legal' => mayusculas($_POST['documento_legal'] ?? ''),
    'fecha_escritura' => mayusculas($_POST['fecha_escritura'] ?? ''),
    'numero_escritura' => mayusculas($_POST['numero_escritura'] ?? ''),
    'notario' => mayusculas($_POST['notario'] ?? ''),
    'numero_notario' => mayusculas($_POST['numero_notario'] ?? ''),
    'ciudad_notario' => mayusculas($_POST['ciudad_notario'] ?? '')
];

if($tipo_persona == "fisica"){

    $archivos = [
        'templates/persona_fisica_interconexion.docx',
        'templates/persona_fisica_contraprestacion.docx'
    ];

}else{

    $archivos = [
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

<link rel="stylesheet" href="estilos.css">

</head>

<body>

<div class="contenedor">

<h1>DOCUMENTOS GENERADOS</h1>

<?php

foreach($archivos as $archivo){

    $template = new TemplateProcessor($archivo);

    foreach($datos as $campo => $valor){

        $template->setValue($campo, $valor);

    }

    $nombre = time() . "_" . basename($archivo);

    $ruta = "documentos_generados/" . $nombre;

    $template->saveAs($ruta);

    echo "

    <div style='margin-bottom:25px;
                padding:15px;
                border:1px solid #ccc;
                border-radius:8px;'>

        <h3>$nombre</h3>

        <a class='descarga'
           href='$ruta'
           download>

            📥 DESCARGAR

        </a>

        &nbsp;&nbsp;

        <form action='enviar.php'
              method='POST'
              style='display:inline;'>

            <input
                type='hidden'
                name='archivo'
                value='$ruta'>

            <input
                type='hidden'
                name='correo'
                value='{$datos['correo']}'>

            <button type='submit'>

                ✉️ ENVIAR GMAIL

            </button>

        </form>

    </div>

    ";

}

?>

<br>

<a href="index.php" class="descarga">

    GENERAR NUEVOS CONTRATOS

</a>

</div>

</body>
</html>