<?php
class Animal
{
    protected $nombre;

    public function __construct($nombre)
    {
        $this->nombre = $nombre;
    }

    public function hacerSonido()
    {
        return "Sonido genérico";
    }

    public function presentacion()
    {
        return "Soy un animal llamado " . $this->nombre;
    }

    /*
     * "Sobrecarga" en PHP: PHP no permite declarar dos métodos con el mismo
     * nombre y distintos parámetros. La sobrecarga se simula con el método
     * mágico __call(), que se ejecuta al llamar a un método que no existe.
     */
    public function __call($metodo, $argumentos)
    {
        if ($metodo === 'saludar') {
            if (count($argumentos) === 0) {
                return "Hola, soy " . $this->nombre;
            }
            return "Hola " . $argumentos[0] . ", soy " . $this->nombre;
        }
        return "El método $metodo no existe";
    }
}
