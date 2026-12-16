<?php
require 'autoload.php';

// Sin require manuales: el autoloader carga Perro.php, Gato.php y Animal.php
$perro = new Perro("Toby");
$gato  = new Gato("Uñitas");

echo $perro->presentacion() . ": " . $perro->hacerSonido() . "<br>\n";
echo $gato->presentacion()  . ": " . $gato->hacerSonido()  . "<br>\n";

// Ejemplo de "sobrecarga" con __call
echo $perro->saludar() . "<br>\n";
echo $gato->saludar("Ana") . "<br>\n";
