<?php
require_once 'Animal.php';

class Perro extends Animal
{
    // Sobrescritura (override) del método del padre
    public function hacerSonido()
    {
        return "Guau";
    }
}
