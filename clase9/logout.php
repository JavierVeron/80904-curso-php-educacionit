<?php
session_start();
session_destroy(); // Eliminamos la sesión

header('Location: index.php?mensaje=La sesión se ha cerrado correctamente!');
?>