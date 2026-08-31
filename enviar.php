<?php

require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if(
    !isset($_POST['archivo']) ||
    !isset($_POST['correo'])
){
    die("Datos incompletos");
}

$archivo = $_POST['archivo'];
$correo  = $_POST['correo'];

$mail = new PHPMailer(true);

try{

    // CONFIGURACIÓN SMTP DE GMAIL
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;

    // CAMBIAR POR TU CORREO
    $mail->Username   = 'elerror01@gmail.com';

    // CONTRASEÑA DE APLICACIÓN DE GOOGLE
    $mail->Password   = 'xxxxxxxxxxxxxxxx';

    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // REMITENTE
    $mail->setFrom(
        'elerror01@gmail.com',
        'GENERADOR CONTRATOS CFE'
    );

    // DESTINATARIO
    $mail->addAddress($correo);

    // ADJUNTAR CONTRATO
    if(file_exists($archivo)){
        $mail->addAttachment($archivo);
    }

    // MENSAJE
    $mail->isHTML(true);

    $mail->Subject =
        'Contrato generado CFE';

    $mail->Body =
        '<h3>Contrato generado correctamente</h3>
         <p>Se adjunta el contrato generado.</p>';

    $mail->send();

    echo "
    <!DOCTYPE html>
    <html>
    <head>
        <title>Correo enviado</title>
    </head>
    <body>

        <h2>
        CORREO ENVIADO CORRECTAMENTE
        </h2>

        <a href='index.php'>
            REGRESAR
        </a>

    </body>
    </html>";

}catch(Exception $e){

    echo "
    Error al enviar correo:<br><br>
    ".$mail->ErrorInfo;

}

?>