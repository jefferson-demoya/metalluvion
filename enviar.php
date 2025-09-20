<?php 
require("classs.phpmailer.php");
require("classs.smtp.php");

//valores enviados desde el formulario
if( !isset($_POST['nombre']) || !isset($_POST['email']) || !isset($_POST['telefono']) || !isset($_POST['asunto']) || !isset($_POST['mensaje']) ) {
    die ("Es necesario completar todos los datos del formulario");
}
$nombre = $_POST['nombre'];
$email = $_POST['email'];
$asunto = $_POST['asunto'];
$mensaje = $_POST['mensaje'];
$destinatario = "INFO@metalluvion.com";

//datos de la cuenta correo electronico para enviar via smtp
$smtpHost = "mail.metalluvion.com";
$smtpUsuario= "jeferson-demoya@hotmailcom";
$smtpClave = "";

$mail =  new PHPMailer();
$mail->IsSMTP();
$mail->SMTPAuth = true;
$mail->Port = 587;
$mail->IsHTML(true);
$mail->CharSet = "utf-8";

$mail->Host = $smtHost;
$mail->Username = $smtpUsuario;
$mail->Password = $smtpClave;

$mail->From = $email;
$mail->FromName = $nombre;
$mail->AddAddress($destinatario);

$mail->Subjetc = "Formulario desde el Sitio Web";
$mensajeHtml = nl2br($mensaje);
$mail->Body = "
<html>
<body>
<h1>Correo desde el contacto Metalluvion</h1>
<p>Información del envio</p>
<p>nombre: ${$nombre}, ${$email}, ${$telefono} ,${$asunto}, ${$mensaje}</p>
</body>
</html>
";//Texto del email formato HTML
$mail->AltBody = "{$mensaje} \n\n"; //Texto sin formato HTML


?>

    <!-- <form method='POST' action='php/enviar.php'>
<div class="form-group">
<label for="nombre">Nombre</label>
<input type="text" class="form-control" name='nombre' id="nombre" placeholder="nombre...">
</div>
<div class="form-group">
<label for="email">Email</label>
<input type="email" class="form-control" name='email' id="email" placeholder="email...">
</div>
<div class="form-group">
<label for="exampleTextarea">Mensaje</label>
<textarea class="form-control" name='mensaje' id="mensaje" rows="3"></textarea>
</div>
<div class="form-group">
<input type="checkbox" required> Acepto la política de privacidad.
</div>
<button class="btn btn-primary" type="submit">Enviar</button>
</form> -->