<?php
# Ejemplo Clase sin constructor
/* class Coche {
    public $marca; // Estas son las propiedaes (variables)
    public $modelo;
    public $color;
    public $velocidad = 0; // Valor por defecto

    function acelerar() {
        $this->velocidad += 10;
    }

    function frenar() {
        $this->velocidad -= 10;
    }
} */

# Ejemplo Clase sin constructor
class Coche {
    private $marca;
    private $modelo;
    public $color;
    public $velocidad;

    public function __construct($marca, $modelo, $color) {
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->color = $color;
        $this->velocidad = 0;
    }
    // Getters
    function getMarca() {
        return $this->marca;
    }

    function getModelo() {
        return $this->modelo;
    }
    // Setters
    function setMarca($valor) {
        $this->marca = $valor;
    }

    function setModelo($valor) {
        $this->modelo = $valor;
    }


    function acelerar() {
        $this->velocidad += 10;
    }

    function frenar() {
        $this->velocidad -= 10;
    }

    function getMarcaModeloColor() {
        return $this->marca ." " .$this->modelo ." (" .$this->color .")";
    }
}

// Ejemplo #1
/* $coche1 = new Coche(); // declare una nueva instancia de la clase Coche
$coche2 = new Coche();
$coche1->marca = "Audi";
$coche1->modelo = "A3";
$coche1->color = "Negro";
$coche1->acelerar();
$coche1->acelerar();
$coche1->acelerar();
$coche1->acelerar();
$coche2->acelerar();
$coche1->frenar();
$coche2->frenar(); */

// Ejemplo #2
$coche1 = new Coche("Audi", "A3", "Negro"); // declare una nueva instancia de la clase Coche
$coche2 = new Coche("Fiat", "Cronos", "Blanco");
//$coche1->marca = "BMW";
$coche1->setMarca("BMW");
//$coche1->modelo = "A3";
$coche1->color = "Negro";
//echo $coche1->marca;
/* $coche1->acelerar();
$coche1->acelerar();
$coche1->acelerar();
$coche1->acelerar();
$coche2->acelerar();
$coche1->frenar();
$coche2->frenar(); */


echo "<p>Coche #1, Marca: <b>" .$coche1->getMarca() . "</b>, Modelo: <b>" .$coche1->getModelo() ."</b></p>";
echo "<p>Coche #1, Marca: " .$coche1->getMarca() . " km/h</p>";
//echo "<p>Coche #2, velocidad: " .$coche2->velocidad . " km/h</p>";
echo "<p>" .$coche1->getMarcaModeloColor() ."</p>";

?>