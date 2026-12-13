<?php
/**
 * Ejercicio 4 - Clase Complex
 * Representa un número complejo A + Bj y permite sumar, restar y multiplicar.
 *
 *  (a + bj) + (c + dj) = (a + c) + (b + d)j
 *  (a + bj) - (c + dj) = (a - c) + (b - d)j
 *  (a + bj) · (c + dj) = (ac - bd) + (ad + bc)j
 */
class Complex
{
    private float $real;
    private float $imaginaria;

    public function __construct(float $real, float $imaginaria)
    {
        $this->real = $real;
        $this->imaginaria = $imaginaria;
    }

    public function getReal(): float { return $this->real; }
    public function getImaginaria(): float { return $this->imaginaria; }

    public function sumar(Complex $otro): Complex
    {
        return new Complex(
            $this->real + $otro->real,
            $this->imaginaria + $otro->imaginaria
        );
    }

    public function restar(Complex $otro): Complex
    {
        return new Complex(
            $this->real - $otro->real,
            $this->imaginaria - $otro->imaginaria
        );
    }

    public function multiplicar(Complex $otro): Complex
    {
        return new Complex(
            $this->real * $otro->real - $this->imaginaria * $otro->imaginaria,
            $this->real * $otro->imaginaria + $this->imaginaria * $otro->real
        );
    }

    /**
     * Devuelve el número con el formato A + Bj (o A - Bj si B es negativo).
     */
    public function formatear(): string
    {
        $signo = $this->imaginaria < 0 ? '-' : '+';
        return $this->num($this->real) . " $signo " . $this->num(abs($this->imaginaria)) . "j";
    }

    public function __toString(): string
    {
        return $this->formatear();
    }

    /** Quita los decimales innecesarios (3.0 -> 3, 2.50 -> 2.5) */
    private function num(float $n): string
    {
        $n = round($n, 4);
        if ($n == 0) {
            $n = 0; // evita mostrar "-0"
        }
        return rtrim(rtrim(number_format($n, 4, '.', ''), '0'), '.');
    }
}
