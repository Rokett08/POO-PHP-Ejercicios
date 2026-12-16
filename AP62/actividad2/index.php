<?php
require_once 'Perro.php';
require_once 'Gato.php';

$animal = new Animal("Genérico");
$perro  = new Perro("Toby");
$gato   = new Gato("Uñitas");

echo $animal->presentacion() . ": " . $animal->hacerSonido() . "<br>\n";
echo $perro->presentacion()  . ": " . $perro->hacerSonido()  . "<br>\n";
echo $gato->presentacion()   . ": " . $gato->hacerSonido()   . "<br>\n";
