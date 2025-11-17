<?php
/* include_once("archivo1.php");
//include("archivo2.php"); */

//echo $numero1;
/* $suma = $numero1 + $numero2;
echo "Resultado: " . $suma; */
/* echo "Suma: " .suma($numero1, $numero2); */

// Encabezados de mi Página
/* $encabezados = apache_request_headers();
echo "<pre>";
print_r($encabezados);
echo "</pre>"; */


// Convertir la salida en formato texto plano
/* header('Content-Type: text/plain; charset=utf-8');

$salida = "<div style='color:blue; font-size:48px; font-weight:bold;'>educación <span style='color:white; background-color:blue; padding:5px; border-radius:16px 16px 32px 16px'>IT</span></div>";
echo $salida; */

// Convertir la salida en formato texto html
/* header('Content-Type: text/html; charset=utf-8');

$salida = "<div style='color:blue; font-size:48px; font-weight:bold;'>educación <span style='color:white; background-color:blue; padding:5px; border-radius:16px 16px 32px 16px'>IT</span></div>";
echo $salida; */

// Convertir la salida en formato texto json
/* header('Content-Type: application/json;');

$productos = [
    [
        "id" => 1,
        "nombre" => "Coca Cola",
        "precio" => 3500,
        "categoria" => "Bebidas con Azúcar"
    ], 
    [
        "id" => 2,
        "nombre" => "Coca Cola Zero",
        "precio" => 3600,
        "categoria" => "Bebidas sin Azúcar"
    ],
    [
        "id" => 3,
        "nombre" => "Pepsi",
        "precio" => 3400,
        "categoria" => "Bebidas con Azúcar"
    ],
    [
        "id" => 4,
        "nombre" => "Pepsi Max",
        "precio" => 3800,
        "categoria" => "Bebidas sin Azúcar"
    ]
];

echo json_encode($productos); */

// Convertir la salida en formato PDF
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="documento.pdf"');
readfile('c:/xampp/htdocs/educacionit/80904/clase4/documento.pdf');

$salida = "<div style='color:blue; font-size:48px; font-weight:bold;'>educación <span style='color:white; background-color:blue; padding:5px; border-radius:16px 16px 32px 16px'>IT</span></div>";
echo $salida;