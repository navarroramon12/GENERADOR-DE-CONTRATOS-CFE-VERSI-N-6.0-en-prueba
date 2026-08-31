<!DOCTYPE html>
<html lang="es">

<head>
<meta charset="UTF-8">
<title>GENERADOR DE CONTRATOS CFE</title>

<link rel="stylesheet" href="css/estilos.css?v=20">


</head>
<body>

    <div class="titulo">
    <img src="images/gm.png" alt="logo">
    <h1>GENERADOR DE CONTRATOS CFE VERSIÓN 6.0
       
    </h1>
  
    <form action="generar.php" method="POST">
    <img src="images/im.png" alt="logo2">
</div>


<div class="contenedor">
     <select name="tipo_persona" id="tipo_persona" required>
            <option value="">SELECCIONE EL TIPO DE PERSONA</option>
            <option value="fisica">PERSONA FÍSICA</option>
            <option value="moral">PERSONA MORAL</option>
        </select> 
  
    <form action="generar.php" method="POST">

    

        <h2>DATOS GENERALES</h2>

        <input type="text" id="nombre_cliente" name="nombre_cliente" placeholder="NOMBRE CLIENTE">

        <input type="text" id="razon_social" name="razon_social" placeholder="RAZÓN SOCIAL">

        <input type="text" id="representante_legal" name="representante_legal" placeholder="REPRESENTANTE LEGAL">

        <input type="text" id="ine" name="ine" placeholder="INE">

        <select name="tn">
            <option value="">SELECCIONE EL TIPO DE TENSIÓN</option>  
            <option value="BAJA">BAJA</option>
            <option value="MEDIA">MEDIA</option>
        </select>

        <div>
            <input type="text" id="rpu" name="rpu" placeholder="RPU">

            <button type="button" id="buscar_rpu">
                BUSCAR RPU
            </button>
        </div>

        <input type="text" id="rmu" name="rmu" placeholder="RMU">

        <input type="text" id="cuenta" name="cuenta" placeholder="CUENTA">

        <input type="text" id="direccion" name="direccion" placeholder="DIRECCIÓN">

        <select name="tarifa">
            <option value="">SELECCIONE TIPO DE TARIFA</option>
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

        <input type="text" id="telefono" name="telefono" placeholder="TELÉFONO">

        <input type="email" id="correo" name="correo" placeholder="CORREO">

        <h2>DONDE SE CELEBRA EL CONTRATO</h2>

        <input type="text" name="ciudad" placeholder="CIUDAD">

        <h2>CONTRATO DE INTERCONEXIÓN FECHA</h2>

        <input type="text" name="dia" placeholder="DÍA">
        <input type="text" name="mes" placeholder="MES">
        <input type="text" name="anio" placeholder="AÑO">

        <h2>CONTRATO DE CONTRAPRESTACIÓN FECHA</h2>

        <input type="text" name="dia1" placeholder="DÍA">
        <input type="text" name="mes1" placeholder="MES">
        <input type="text" name="anio1" placeholder="AÑO">

        <h2>DATOS TÉCNICOS</h2>

        <input type="text" id="medidor" name="medidor" placeholder="NÚMERO MEDIDOR">

        <select name="tipo_medidor">
            <option value="">SELECCIONE TIPO DE MEDIDOR</option>
            <option value="ELECTROMECANICO">ELECTROMECANICO</option>
            <option value="DIGITAL">DIGITAL</option>
        </select>

        <input type="text" id="capacidad_kw" name="capacidad_kw" placeholder="CAPACIDAD KW">

        <input type="text" id="voltaje" name="voltaje" placeholder="VOLTAJE">

        <input type="text" id="fases" name="fases" placeholder="NÚMERO DE FASES">

        <input type="text" id="hilos" name="hilos" placeholder="NÚMERO DE HILOS">

        <select name="tecnologia_generacion" id="tecnologia_generacion">
            <option value="">SELECCIONE TIPO DE TECNOLOGÍA DE GENERACIÓN</option>
            <option value="SOLAR">SOLAR</option>
            <option value="EOLICO">EÓLICO</option>
            <option value="BIOMASA">BIOMASA</option>
            <option value="COGENERACION">COGENERACIÓN</option>
            <option value="OTRO">OTRO</option>
        </select>

        <input
            type="text"
            id="otro_tecnologia"
            name="otro_tecnologia"
            placeholder="ESPECIFIQUE OTRA TECNOLOGÍA">

        <select name="elregimen" id="elregimen">
            <option value="">SELECCIONE EL TIPO DE RÉGIMEN</option>
            <option value="NET METERING">NET METERING</option>
            <option value="NET BILLING">NET BILLING</option>
            <option value="VENTA TOTAL DE ENERGIA">VENTA TOTAL DE ENERGÍA</option>
            <option value="SUMINISTRADOR DE SERVICIOS CALIFICADOS">
                SUMINISTRADOR DE SERVICIOS CALIFICADOS
            </option>
        </select>

        <input
            type="text"
            name="numero_interconexion"
            placeholder="NÚMERO DE INTERCONEXIÓN">

        <div id="datos_legales">

            <h2>DATOS LEGALES</h2>

            <input type="text"
                   name="fecha_escritura"
                   placeholder="FECHA ESCRITURA">

            <input type="text"
                   name="numero_escritura"
                   placeholder="NÚMERO ESCRITURA">

            <input type="text"
                   name="notario"
                   placeholder="NOTARIO">

            <input type="text"
                   name="numero_notario"
                   placeholder="NÚMERO NOTARIO">

            <input type="text"
                   name="ciudad_notario"
                   placeholder="CIUDAD NOTARIO">

            <input type="text"
                   name="domicilio_convencional"
                   placeholder="DOMICILIO CONVENCIONAL">

            <input type="text"
                   name="documento_legal"
                   placeholder="DOCUMENTO LEGAL">

        </div>

        <button type="submit">
            GENERAR CONTRATOS
        </button>

    </form>

</div>

<script>

const tipoPersona =
document.getElementById("tipo_persona");

const datosLegales =
document.getElementById("datos_legales");

function actualizarFormulario(){

    datosLegales.style.display =
        tipoPersona.value === "moral"
        ? "block"
        : "none";

}

actualizarFormulario();

tipoPersona.addEventListener(
    "change",
    actualizarFormulario
);

const tecnologia =
document.getElementById(
    "tecnologia_generacion"
);

const otroTecnologia =
document.getElementById(
    "otro_tecnologia"
);

tecnologia.addEventListener(
    "change",
    function(){

        if(this.value==="OTRO"){

            otroTecnologia.style.display =
                "block";

        }else{

            otroTecnologia.style.display =
                "none";

            otroTecnologia.value="";

        }

    }
);

document
.getElementById("buscar_rpu")
.addEventListener(
"click",
function(){

    let rpu =
        document
        .getElementById("rpu")
        .value;

    if(rpu==""){
        alert(
            "Ingrese un RPU"
        );
        return;
    }

    fetch(
        "buscar_rpu.php?rpu="
        + encodeURIComponent(rpu)
    )
    .then(r=>r.json())
    .then(data=>{

        if(data.error){

            alert(
                "RPU no encontrado"
            );

            return;
        }

        /*
         * Cargar TODOS los campos guardados en la BD cuando se busca un RPU.
         * Los campos que no existan en registros antiguos simplemente quedan vacíos.
         */
        const camposFormulario = [
            "tipo_persona",
            "nombre_cliente",
            "razon_social",
            "representante_legal",
            "ine",
            "tn",
            "rpu",
            "rmu",
            "cuenta",
            "direccion",
            "tarifa",
            "telefono",
            "correo",
            "ciudad",
            "dia",
            "mes",
            "anio",
            "dia1",
            "mes1",
            "anio1",
            "medidor",
            "tipo_medidor",
            "capacidad_kw",
            "voltaje",
            "fases",
            "hilos",
            "elregimen",
            "numero_interconexion",
            "fecha_escritura",
            "numero_escritura",
            "notario",
            "numero_notario",
            "ciudad_notario",
            "domicilio_convencional",
            "documento_legal"
        ];

        camposFormulario.forEach(function(campo){
            const elemento = document.querySelector('[name="' + campo + '"]');
            if(elemento){
                elemento.value = data[campo] || "";
            }
        });

        /* La tecnología puede contener un valor personalizado cuando se eligió OTRO. */
        const tecnologiasPermitidas = [
            "SOLAR",
            "EOLICO",
            "BIOMASA",
            "COGENERACION",
            "OTRO",
            ""
        ];

        const tecnologiaGuardada = data.tecnologia_generacion || "";

        if(tecnologiasPermitidas.includes(tecnologiaGuardada)){
            tecnologia.value = tecnologiaGuardada;
            otroTecnologia.value = "";
            otroTecnologia.style.display =
                tecnologiaGuardada === "OTRO" ? "block" : "none";
        }else{
            tecnologia.value = "OTRO";
            otroTecnologia.value = tecnologiaGuardada;
            otroTecnologia.style.display = "block";
        }

        actualizarFormulario();

    })
    .catch(error=>{

        alert(
            "Error al consultar la base de datos"
        );

        console.log(error);

    });

});

</script>

</body>
</html>