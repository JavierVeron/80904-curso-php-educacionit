<?php
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader (created by composer, not included with PHPMailer)
require 'vendor/autoload.php';

//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    /* $mail->Host       = 'smtp.example.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'user@example.com';                     //SMTP username
    $mail->Password   = 'secret';                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->Port       = 465; */                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom('info@loadingwebs.com', 'Loading Webs');
    $mail->addAddress('javier.veron@gmail.com', 'Javier Verón');     //Add a recipient
    //$mail->addAddress('ellen@example.com');               //Name is optional
    $mail->addReplyTo('no-reply@loadingwebs.com', 'Loading Webs');
    //$mail->addCC('cc@example.com');
    //$mail->addBCC('bcc@example.com');

    //Attachments
    //$mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
    //$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'Curso de PHP y MySQL';
    $mail->Body    = '<html>
<head>
<title>HTML Email</title>
</head>
<body>
    <h1>Cursos de PHP</h1>
    <h3>Desarrolla soluciones web con PHP, el lenguaje de código abierto más utilizado por la comunidad.</h3>
    <p><img src="https://www.loadingwebs.com/test/php.png" border="0" width="240" /></p>
</body>
</html>';
    $mail->AltBody = 'Desarrolla soluciones web con PHP, el lenguaje de código abierto más utilizado por la comunidad.';

    $mail->send();
    echo 'El mensaje se ha enviado correctamente!';
} catch (Exception $e) {
    echo "Error! El mensaje no se ha enviado correctamente!";
}