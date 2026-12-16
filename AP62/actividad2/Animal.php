<?php
class Animal
{
    protected $nombre;

    public function __construct($nombre)
    {
        $this->nombre = $nombre;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function hacerSonido()
    {
        return "Sonido genérico";
    }

    public function presentacion()
    {
        return "Soy un animal llamado " . $this->nombre;
    }
}
