<?php
require_once 'Animal.php';

class Gato extends Animal
{
    public function __construct($nombre)
    {
        parent::__construct($nombre);
    }

    public function hacerSonido()
    {
        return "Miau";
    }

    public function presentacion()
    {
        return str_replace("un animal", "un gato", parent::presentacion());
    }
}
