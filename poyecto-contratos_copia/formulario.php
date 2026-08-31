```php
<?php

if(!isset($_POST['contrato'])){
    header("Location:index.php");
    exit;
}

$contrato = $_POST['contrato'];

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Formulario</title>

    <link rel="stylesheet" href="estilos.css">

    <style>

    #otro_tecnologia{
        display:none;
    }

    </style>

</head>

<body>

<div class="contenedor">

<h1>CAPTURA DE DATOS</h1>

<form action="generar.php" method="POST">

<input type="hidden" name="contrato" value="<?= $contrato ?>">

<h2>DATOS GENERALES</h2>

<input type="text" name="nombre_cliente" placeholder="NOMBRE CLIENTE">

<input type="text" name="razon_social" placeholder="RAZON SOCIAL">

<input type="text" name="representante_legal" placeholder="REPRESENTANTE LEGAL">

<input type="text" name="ine" placeholder="INE">

<label>TENSIÓN</label>

<select name="tn">
    <option value="">SELECCIONE</option>
    <option value="BAJA">BAJA</option>
    <option value="MEDIA">MEDIA</option>
</select>

<input type="text" name="rpu" placeholder="RPU">

<input type="text" name="rmu" placeholder="RMU">

<input type="text" name="cuenta" placeholder="CUENTA">

<input type="text" name="direccion" placeholder="DIRECCION">

<label>TARIFA</label>

<select name="tarifa">
    <option value="1C">1C</option>
            <option value="GDMTO">GDMTO</option>
            <option value="GDMTH">GDMTH</option>
            <option value="02">02</option>
            <option value="1A">1A</option>
            <option value="1B">1B</option>
            <option value="1D">1D</option>
            <option value="1E">1E</option>
            <option value="1F">1F</option>
            <option value="PDBT">PDBT</option>
            <option value="DAC">DAC</option>
            <option value="DIST">DIST</option>
            <option value="DIT">DIT</option>
            <option value="RABT">RABT</option>
            <option value="RAMT">RAMT</option>
            <option value="APBT">APBT</option>
            <option value="APMT">APMT</option>
</select>

<input type="text" name="telefono" placeholder="TELEFONO">

<input type="email" name="correo" placeholder="CORREO">

<input type="text" name="ciudad" placeholder="CIUDAD">

<h2>FECHA CONTRATO DE CONTRAPRESTACION</h2>

<input type="text" name="dia1" placeholder="DIA">

<input type="text" name="mes1" placeholder="MES">

<input type="text" name="anio1" placeholder="AÑO">

<h2>FECHA CONTRATO DE INTERCONEXION</h2>

<input type="text" name="dia" placeholder="DIA">

<input type="text" name="mes" placeholder="MES">

<input type="text" name="anio" placeholder="AÑO">

<h2>DATOS TECNICOS</h2>

<input type="text" name="medidor" placeholder="MEDIDOR">

<label>TIPO DE MEDIDOR</label>

<select name="tipo_medidor">
    <option value="">SELECCIONE</option>
    <option value="ELECTROMECANICO">ELECTROMECANICO</option>
    <option value="DIGITAL">DIGITAL</option>
</select>

<input type="text" name="capacidad_kw" placeholder="CAPACIDAD KW">

<input type="text" name="voltaje" placeholder="VOLTAJE">

<input type="text" name="fases" placeholder="FASES">

<input type="text" name="hilos" placeholder="HILOS">

<label>TECNOLOGÍA DE GENERACIÓN</label>

<select name="tecnologia_generacion" id="tecnologia_generacion">

    <option value="">SELECCIONE</option>
    <option value="SOLAR">SOLAR</option>
    <option value="EOLICO">EOLICO</option>
    <option value="BIOMASA">BIOMASA</option>
    <option value="COGENERACION">COGENERACION</option>
    <option value="OTRO">OTRO</option>

</select>

<input
    type="text"
    name="otro_tecnologia"
    id="otro_tecnologia"
    placeholder="ESPECIFIQUE OTRA TECNOLOGÍA"
>

<label>RÉGIMEN</label>

<select name="elregimen">

    <option value="">SELECCIONE</option>

    <option value="NET METERING">
        NET METERING
    </option>

    <option value="NET BILLING">
        NET BILLING
    </option>

    <option value="VENTA TOTAL DE ENERGIA">
        VENTA TOTAL DE ENERGIA
    </option>

    <option value="SUMINISTRADOR DE SERVICIOS CALIFICADOS">
        SUMINISTRADOR DE SERVICIOS CALIFICADOS
    </option>

    <option value="LIBRE ACUERDO">
        LIBRE ACUERDO
    </option>

    <option value="GENERADOR">
        GENERADOR
    </option>

</select>

<input type="text"
       name="numero_interconexion"
       placeholder="NUMERO INTERCONEXION">

<h2>DATOS LEGALES</h2>

<input type="text"
       name="fecha_escritura"
       placeholder="FECHA ESCRITURA">

<input type="text"
       name="numero_escritura"
       placeholder="NUMERO ESCRITURA">

<input type="text"
       name="notario"
       placeholder="NOTARIO">

<input type="text"
       name="numero_notario"
       placeholder="NUMERO NOTARIO">

<input type="text"
       name="ciudad_notario"
       placeholder="CIUDAD NOTARIO">

<button type="submit">
GENERAR DOCUMENTO
</button>

</form>

</div>

<script>

const tecnologia = document.getElementById("tecnologia_generacion");
const otro = document.getElementById("otro_tecnologia");

tecnologia.addEventListener("change", function(){

    if(this.value === "OTRO"){

        otro.style.display = "block";

    }else{

        otro.style.display = "none";
        otro.value = "";

    }

});

</script>

</body>
</html>