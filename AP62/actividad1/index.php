<?php
require_once 'Perro.php';
require_once 'Gato.php';

$perro = new Perro();
$perro->nombre = "Toby";

$gato = new Gato();
$gato->nombre = "Uñitas";

// Polimorfismo: mismo método, distinto comportamiento según la clase
$animales = [$perro, $gato];
foreach ($animales as $animal) {
    echo $animal->nombre . " dice: " . $animal->hacerSonido() . "<br>\n";
}
