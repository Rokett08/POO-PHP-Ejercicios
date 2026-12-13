<?php
/**
 * Ejercicio 2 - Clase Average
 * Calcula e imprime el promedio de tres números.
 */
class Average
{
    private float $num1;
    private float $num2;
    private float $num3;

    public function __construct(float $num1, float $num2, float $num3)
    {
        $this->num1 = $num1;
        $this->num2 = $num2;
        $this->num3 = $num3;
    }

    public function calcularPromedio(): float
    {
        return ($this->num1 + $this->num2 + $this->num3) / 3;
    }

    public function imprimirPromedio(): void
    {
        $promedio = round($this->calcularPromedio(), 2);
        echo "<p>El promedio de {$this->num1}, {$this->num2} y {$this->num3} es <strong>$promedio</strong></p>";
    }
}
