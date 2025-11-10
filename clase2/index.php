<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Clase 2 - Educación IT</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
<h1>Clase 2</h1>
<?php
// Condicionales
$numero1 = 20;
$numero2 = 20;
$compania = "sarasa"; // personal movistar tuenti
$descuento;

// Estructura IF
/* if ($numero1 > $numero2) {
    echo "<p>El valor de número1 es mayor que número2!</p>";
} */

// Estructura IF..ELSE
/* if ($numero1 > $numero2) {
    echo "<p>El valor de número1 es mayor que número2!</p>";
} else {
    echo "<p>El valor de número2 es mayor que número1!</p>";
} */


// Estructura ELSE..IF
/* if ($numero1 > $numero2) {
    echo "<p>El valor de número1 es mayor que número2!</p>";
} elseif ($numero1 < $numero2) {
    echo "<p>El valor de número2 es mayor que número1!</p>";
} else {
    echo "<p>El valor de número1 es igual que número2!</p>";
} */

/* if ($compania == "claro") {
    $descuento = 10;
} elseif ($compania == "personal") {
    $descuento = 11;
} elseif ($compania == "movistar") {
    $descuento = 12;
} else {
    $descuento = 15;
}

echo "<p>Por tener <b>" .$compania ."</b>, tenes un descuento de <b>" .$descuento ."%</b>"; */

// Representamos la misma validación pero con el operador switch
switch($compania) {
    case "claro":
        $descuento = 10;
        break;
    case "personal":
        $descuento = 11;
        break;
    case "movistar":
        $descuento = 12;
        break;
    case "tuenti":
        $descuento = 15;
        break;
    default:
        $descuento = 10;
        break;
}

echo "<p>Por tener <b>" .$compania ."</b>, tenes un descuento de <b>" .$descuento ."%</b>";

// Funciona!!!
/* switch($numero1) {
    case $numero1 > $numero2:
        $mensaje = "<p>El valor de número1 es mayor que número2!</p>";
        break;
    case $numero1 < $numero2:
        $mensaje = "<p>El valor de número1 es menor que número2!</p>";
        break;
    default:
        $mensaje = "<p>El valor de número1 es igual que número2!</p>";
        break;
}

echo $mensaje; */

// Bucles
// While (es necesario definir una condición de corte)
/* $cantidad = 5;

while ($cantidad > 0) {
    echo "<p>Estoy realizando el Curso de PHP #" .$cantidad ."</p>";
    //$cantidad = $cantidad - 1;
    $cantidad -= 1;
} */

// Este código entraría en loop (no corta nunca). Utilizar "break" para cortar el while
/* $cantidad = 1;

while ($cantidad > 0) { 
    echo "<p>Estoy realizando el Curso de PHP #" .$cantidad ."</p>";
    
    if ($cantidad == 5) {
        echo "<p>Detengo la ejecución del While!</p>";
        break; // Cortar la ejecución del While
    }

    $cantidad += 1;
} */

// Este código entraría en loop (no corta nunca). Utilizar "continue" para continuar la siguiente interación el while
/* $cantidad = 0;

while ($cantidad >= 0) {
    $cantidad += 1;

    if ($cantidad == 3) {
        echo "<p>Salta a la siguiente ejecución del While!</p>";
        continue; // Salta a la siguiente iteración del While
    }

    echo "<p>Estoy realizando el Curso de PHP #" .$cantidad ."</p>";
    
    if ($cantidad == 5) {
        echo "<p>Detengo la ejecución del While!</p>";
        break; // Cortar la ejecución del While
    }
}

echo "Fin del programa"; */

// Do .. While (Similar al While pero se ejecuta al menos 1 vez)
/* $contador = 10;

do {
    echo "<p>Se ejecuta al menos 1 vez... </p>";
} while ($contador < 10);

echo "Bucle terminado!"; */


// Bucle For
// Incremento del 1 al 10 (ascendente)
/* for ($i=1; $i<=10; $i++) {
    echo "<p>El valor de la variable 'i' es #" .$i ."</p>";
} */
// Decremento del 10 al 1 (descendente)
/* for ($i=10; $i>0; $i--) {
    echo "<p>El valor de la variable 'i' es #" .$i ."</p>";
} */
// Incremento del 1 al 10 en 2 posiciones
/* for ($i=0; $i<=10; $i+=2) {
    echo "<p>El valor de la variable 'i' es #" .$i ."</p>";
} */

?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>