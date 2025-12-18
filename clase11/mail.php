<?php
$email = "javier.veron@gmail.com";
$asunto = "Curso de PHP y MySQL";

// Versión #1 -> Email en texto plano
/* $mensaje = "Desarrolla soluciones web con PHP, el lenguaje de código abierto más utilizado por la comunidad.";
mail($email, $asunto, $mensaje); */

// Versión #2 -> Email en formato html
$headers = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=UTF-8' . "\r\n"; // Sets the content type to HTML
$headers .= 'From: Loading Webs <info@loadingwebs.com>' . "\r\n"; // Sender's address
$mensaje = '<html>
<head>
<title>HTML Email</title>
</head>
<body>
    <h1>Cursos de PHP</h1>
    <h3>Desarrolla soluciones web con PHP, el lenguaje de código abierto más utilizado por la comunidad.</h3>
    <p><img src="https://www.loadingwebs.com/test/php.png" border="0" width="240" /></p>
</body>
</html>';
mail($email, $asunto, $mensaje, $headers);

echo "El mensaje se ha enviado correctamente!";