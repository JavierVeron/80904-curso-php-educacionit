<?php 
// Arrays simple => Un array donde cada valor se puede acceder por medio de su posición del array
// Opción #1 => Utilizando corchetes "[]"
//$nombres = ["Felipe", "Andrea", "Juan", "Roberto"];
// Opción #2 => Utilizando la palabra reserva array()
//$nombres = array("Felipe", "Andrea", "Juan", "Andrés");
/* var_dump($nombres); */
// Obtengo el primer elemento de la lista
//echo $nombres[0];
// Obtengo el último elemento de la lista
//echo $nombres[count($nombres) - 1];
// Obtener total de elementos de un array
//echo count($nombres);

// Arrays asociativos con claves y valores ($clave => $valor)
/* $nombres2 = [
    "nombre" => "Andres",
    "apellido" => "Burbano",
    "edad" => 30,
    "email" => "andres.burbano@gmail.com"
]; */

// Otra forma de declarar
/* $nombres2 = array(
    "nombre" => "Andres",
    "apellido" => "Burbano",
    "edad" => 30,
    "email" => "andres.burbano@gmail.com"
); */

//var_dump($nombres2);
// Acceder al valor por medio de su clave
/* echo $nombres2["apellido"] .", " .$nombres2["nombre"] ." (" .$nombres2["edad"] .")"; */


// Creamos un array de productos
$productos = [
    [
        "id" => 1,
        "nombre" => "Coca Cola",
        "precio" => 3500,
        "stock" => 5
    ],
    [
        "id" => 2,
        "nombre" => "Pepsi",
        "precio" => 3300,
        "stock" => 4
    ],
    [
        "id" => 3,
        "nombre" => "Coca Cola Zero",
        "precio" => 3600,
        "stock" => 1
    ],
    [
        "id" => 4,
        "nombre" => "Pepsi Max",
        "precio" => 4500,
        "stock" => 2
    ],
    [
        "id" => 5,
        "nombre" => "Sprite",
        "precio" => 5500,
        "stock" => 0
    ],
];
//$productos = [];
$numeros = [22, 19, 14];
$nombres = ["Nicolas", "Laura", "Andres", "Juan", "Maria"];

/* // Ejemplo #0
//var_dump($productos);
// Como puedo agregar un nuevo elemento
array_push($numeros, 44);
var_dump($numeros); */

// Agregar un nuevo elemento a un array asociativo
/* $nuevoValor =  ["id" => 6, "nombre" => "Coca Cola", "precio" => 5500];
array_push($productos, $nuevoValor);
var_dump($productos); */

// Como validar si existe una determinada clave
/* if (isset($productos[2]["precio"])) {
    echo $productos[2]["nombre"] ." $" .$productos[2]["precio"];
} else {
    echo "No existe la propiedad/clave buscada!";
} */

// Equivalente al operador Nullish en JS (??)
/* $id = 4;
$producto = $productos[$id]["sarasa"] ?? $productos[$id]["sarasa2"] ?? "No tiene stock!";
echo $producto; */

// Para saber la cantidad de elementos que tiene mi array
/* if (count($productos)) {
    echo "Mi array productos tiene " .count($productos) ." productos!";
} else {
    echo "Mi array productos no tiene nada!";
} */

// in_array me permite buscar un elemento en un array simple o númerico (por posicion)
/* $pos = in_array(24, $numeros);
echo $pos ? "Existe!" : "No existe!"; */
/* $pos = in_array("Maria", $nombres);
echo ($pos ? "Existe!" : "No existe!"); */

// Operador ternario
// (condicion) ? parte verdadera : parte falsa

/* if ($pos) {
    echo "Existe";
} else {
    echo "No Existe;"
} */

/* echo in_array("Coca Cola", $productos) ? "Existe!" : "No existe!"; */

$peso = 30;

/* if ($peso < 50) {
    echo "Estas delgado";
} else if ($peso >= 50 && $peso <=90) {
    echo "Estas gordo";
} else {
    echo "Estas obeso!";
} */

/* echo ($peso < 50 ? "Estas delgado") ? ($peso >= 50 && $peso <=90) ? "Estas gordo" : "Estas obeso!"; */

// Cómo puedo buscar un valor en un array asociativo?
/* $resultado = array_search("Coca Cola", $productos[0]);
//$resultado = array_search("Juan", $nombres);
var_dump($resultado); */

// Para validar si existe una determinada clave
/* if (array_key_exists("nombre", $productos[2])) {
    echo "Existe";
} else {
    echo "No existe!";
} */

// Quita el último elemento del array
/* array_pop($productos);
array_shift($productos); // Quita el primer del elemento del array
echo "<pre>";
print_r($productos);
echo "</pre>"; */

// Convertir un array en texto (implode)
/* $nombres2 = implode(" | ", $nombres);
echo $nombres2; */

// Convertir un texto a un array (explode)
/* $texto = "Coca Cola; 4000; bebidas; Bebidas con azucares";
$arrayTexto = explode("; ", $texto);
print_r($arrayTexto); */

// Ordenamiento de Arrays
/* $array2 = ["Pedro", 20, "Juan", 10];

sort($nombres); // Ordena de forma ascendente
rsort($nombres); // Ordena de forma descendente
sort($array2);
print_r($nombres);
print_r($array2); */

// Ordenamiento de Arrys asociativos
/* asort($productos); // Ordena de forma ascendente
echo "<pre>";
print_r($productos);
echo "</pre>"; */

/* arsort($productos); // Ordena de forma descendente
echo "<pre>";
print_r($productos);
echo "</pre>";


echo $productos[0]["nombre"] ." $" .$productos[0]["precio"]; */