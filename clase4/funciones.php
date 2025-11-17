<?php
// Declarando una función (con return => que va a devolver un resultado) ** BUENA PRÁCTICA **
function sumarDosNumerosAplicar10 ($valor1, $valor2) {
    $suma = $valor1 + $valor2;
    $incremento = 10;

    return (($suma * $incremento) / 100) + $suma;
}

// Declarando una función (sin return => realiza una salida pero no devuelve un valor) ** MALA PRÁCTICA **
function sumarDosNumerosAplicar10v2 ($valor1, $valor2) {
    $suma = $valor1 + $valor2;
    $incremento = 10;

    echo (($suma * $incremento) / 100) + $suma;
}

// Declarar una función que no posee parámetros
function saludar() {
    return "<div style='color:white; background-color:black; padding:10; font-weight:bold; text-transform:uppercase;'>Hola a <b>TODOS!</div>";
}


$resultado = sumarDosNumerosAplicar10(50, 50);
$resultado2 = sumarDosNumerosAplicar10v2(80, 80);

echo "<p>Resultado #1: " .$resultado ."</p>"; //OK
echo "<p>El resultado de la primera operación es: <b>" .$resultado ."</b></p>";
echo "<p>Resultado #2: " .$resultado2 ."</p>";
echo "<p>El resultado de la primera operación es: <b>" .$resultado2 ."</b></p>";
echo saludar();

// Funciones flecha en PHP (versión simplificada de la función tradicional)
$saludarArrow = fn($texto) => "<div style='color:white; background-color:blue; padding:10; font-weight:bold; text-transform:uppercase;'>" .$texto ."</div>";

echo $saludarArrow("Estamos cursando PHP y MySQL!");