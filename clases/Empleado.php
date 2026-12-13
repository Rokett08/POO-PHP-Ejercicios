<?php
/**
 * Ejercicio 3 - Clase Empleado
 * Calcula el salario mensual a partir del salario por hora y las horas diarias.
 */
class Empleado
{
    /** Días laborables que se consideran en un mes */
    public const DIAS_MES = 20;

    private string $nombre;
    private float $salarioHora;
    private int $horasDia;

    public function __construct(string $nombre, float $salarioHora, int $horasDia)
    {
        $this->nombre = $nombre;
        $this->salarioHora = $salarioHora;
        $this->horasDia = $horasDia;
    }

    public function getNombre(): string { return $this->nombre; }
    public function getSalarioHora(): float { return $this->salarioHora; }
    public function getHorasDia(): int { return $this->horasDia; }

    /**
     * Recibe el salario por hora y las horas de trabajo diarias
     * y devuelve el salario mensual.
     */
    public function getInfo(float $salarioHora, int $horasDia): float
    {
        return $salarioHora * $horasDia * self::DIAS_MES;
    }

    /**
     * Añade 10 € al salario por hora si el salario mensual es inferior a 500 €.
     */
    public function AddSal(): void
    {
        if ($this->getInfo($this->salarioHora, $this->horasDia) < 500) {
            $this->salarioHora += 10;
        }
    }

    /**
     * Añade 5 € al salario por hora si trabaja más de 6 horas al día.
     */
    public function AddWork(): void
    {
        if ($this->horasDia > 6) {
            $this->salarioHora += 5;
        }
    }

    public function imprimirSalarioFinal(): void
    {
        $inicial = $this->getInfo($this->salarioHora, $this->horasDia);
        $hInicial = $this->salarioHora;

        $this->AddSal();
        $this->AddWork();

        $final = $this->getInfo($this->salarioHora, $this->horasDia);

        echo "<tr>";
        echo "<td>{$this->nombre}</td>";
        echo "<td>{$this->horasDia} h</td>";
        echo "<td>" . number_format($hInicial, 2, ',', '.') . " €</td>";
        echo "<td>" . number_format($inicial, 2, ',', '.') . " €</td>";
        echo "<td>" . number_format($this->salarioHora, 2, ',', '.') . " €</td>";
        echo "<td><strong>" . number_format($final, 2, ',', '.') . " €</strong></td>";
        echo "</tr>";
    }
}
