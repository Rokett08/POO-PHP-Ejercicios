<?php
/**
 * Ejercicio 1 - Clase Triangle
 * Calcula el área (fórmula de Herón) y el perímetro de un triángulo.
 */
class Triangle
{
    private float $ladoA;
    private float $ladoB;
    private float $ladoC;

    public function __construct(float $ladoA, float $ladoB, float $ladoC)
    {
        if ($ladoA <= 0 || $ladoB <= 0 || $ladoC <= 0) {
            throw new InvalidArgumentException("Los lados deben ser mayores que 0.");
        }
        // Desigualdad triangular: cada lado debe ser menor que la suma de los otros dos
        if ($ladoA + $ladoB <= $ladoC || $ladoA + $ladoC <= $ladoB || $ladoB + $ladoC <= $ladoA) {
            throw new InvalidArgumentException("Los lados $ladoA, $ladoB y $ladoC no forman un triángulo.");
        }
        $this->ladoA = $ladoA;
        $this->ladoB = $ladoB;
        $this->ladoC = $ladoC;
    }

    public function getLadoA(): float { return $this->ladoA; }
    public function getLadoB(): float { return $this->ladoB; }
    public function getLadoC(): float { return $this->ladoC; }

    public function perimetro(): float
    {
        return $this->ladoA + $this->ladoB + $this->ladoC;
    }

    /**
     * Fórmula de Herón: s = (a + b + c) / 2 ; área = √(s·(s−a)·(s−b)·(s−c))
     */
    public function area(): float
    {
        $s = $this->perimetro() / 2;
        return sqrt($s * ($s - $this->ladoA) * ($s - $this->ladoB) * ($s - $this->ladoC));
    }

    public function imprimir(): void
    {
        echo "<p>Triángulo de lados <strong>{$this->ladoA}</strong>, <strong>{$this->ladoB}</strong> y <strong>{$this->ladoC}</strong></p>";
        echo "<ul>";
        echo "<li>Perímetro: " . round($this->perimetro(), 2) . "</li>";
        echo "<li>Área (Herón): " . round($this->area(), 2) . "</li>";
        echo "</ul>";
    }
}
