<?php
require_once 'Animal.php';

class Perro extends Animal
{
    public function __construct($nombre)
    {
        parent::__construct($nombre); // llamada al constructor padre
    }

    public function hacerSonido()
    {
        return "Guau";
    }

    public function presentacion()
    {
        // Reutilizamos el método del padre y cambiamos la parte propia
        return str_replace("un animal", "un perro", parent::presentacion());
    }
}
