<?php 
require("classs.phpmailer.php");
require("classs.smtp.php");

if ($_POST){//si existen datos
    $destino = "INFO@metalluvion.com";
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $asunto = $_POST['asunto'];
    $mensaje = $_POST['mensaje'];

    //datos de la cuenta correo electronico para enviar via smtp
    $smtpHost = "mail.metalluvion.com";
    $smtpUsuario= "INFO@metalluvion.com";
    $smtpClave = "";



    $mail =  new PHPMailer();
    $mail->IsSMTP();
    $mail->SMTPAuth = true;
    $mail->Port = 587;
    $mail->IsHTML(true);
    $mail->CharSet = "utf-8";


    $mail->Host = $smtpHost;
    $mail->Username = $smtpUsuario;
    $mail->Password = $smtpClave;

    $mail->From = $email;
    $mail->FromName = $nombre;
    $mail->AddAddress($destino);
    
    $mail->Subjetc = "Formulario desde el Sitio Web";
    $mensajeHtml = nl2br($mensaje);
    $mail->Subjetc = "Formulario desde el Sitio Web";
    $mensajeHtml = nl2br($mensaje);

    $mail->Body = "
    <html>
    <body>
    <h1>Correo desde el contacto Metalluvion</h1>
    <p>Información del envio</p>
    <p>nombre: ${$nombre}, ${$email}, ${$asunto}, ${$mensaje}</p>
    </body>
    </html>
    ";//Texto del email formato HTML
    $mail->AltBody = "{$mensaje} \n\n"; //Texto sin formato HTML

    $mail->SMTPOptions = array(
        'ssl' => array(
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        )
    );

$estadoEnvio = $mail->Send();
    if ($envio) {
        header("location:http://metalluvion.com/"); // echo "El correo fue enviado corrrectamente.";
    } 
    else {
        echo "Ocurrió un error inesperado.";
    }
}
else{
    echo "no hay datos que procesar";
    exit();
    }
?>


<!--Cabeceras adicionles
    $cabeceras = 'MIME-version: 1.0' . "\r\n";
    $cabeceras .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
    $cabeceras .= 'To: $destino' . "\r\n";
    $cabeceras .= 'From: $email' . "\r\n"; -->