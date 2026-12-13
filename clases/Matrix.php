<?php
/**
 * Ejercicio 5 - Clase Matrix
 * Matriz bidimensional con operaciones de suma y multiplicación.
 */
class Matrix
{
    private int $filas;
    private int $columnas;
    private array $elementos;

    /**
     * Inicializa la matriz filas x columnas con todos los elementos a 0.
     */
    public function __construct(int $filas, int $columnas)
    {
        if ($filas <= 0 || $columnas <= 0) {
            throw new InvalidArgumentException("Las dimensiones deben ser mayores que 0.");
        }
        $this->filas = $filas;
        $this->columnas = $columnas;
        $this->elementos = array_fill(0, $filas, array_fill(0, $columnas, 0));
    }

    public function getFilas(): int
    {
        return $this->filas;
    }

    public function getColumnas(): int
    {
        return $this->columnas;
    }

    public function getElemento(int $i, int $j): float
    {
        $this->comprobarPosicion($i, $j);
        return $this->elementos[$i][$j];
    }

    /**
     * Establece el elemento de la posición (i, j).
     */
    public function setElemento(int $i, int $j, float $valor): void
    {
        $this->comprobarPosicion($i, $j);
        $this->elementos[$i][$j] = $valor;
    }

    /**
     * Llena todos los elementos con valores aleatorios entre $min y $max.
     */
    public function llenarAleatorio(int $min = 0, int $max = 9): void
    {
        for ($i = 0; $i < $this->filas; $i++) {
            for ($j = 0; $j < $this->columnas; $j++) {
                $this->elementos[$i][$j] = rand($min, $max);
            }
        }
    }

    /**
     * Llena todos los elementos con los valores de un array 2D del mismo tamaño.
     */
    public function llenar(array $valores): void
    {
        if (count($valores) != $this->filas) {
            throw new InvalidArgumentException("El número de filas no coincide.");
        }
        foreach ($valores as $i => $fila) {
            if (count($fila) != $this->columnas) {
                throw new InvalidArgumentException("El número de columnas no coincide.");
            }
            foreach (array_values($fila) as $j => $valor) {
                $this->elementos[$i][$j] = $valor;
            }
        }
    }

    /**
     * Devuelve la matriz en formato tabla HTML.
     */
    public function mostrar(string $titulo = ''): string
    {
        $html = "<table class='matriz'>";
        if ($titulo !== '') {
            $html .= "<caption>$titulo ({$this->filas}×{$this->columnas})</caption>";
        }
        foreach ($this->elementos as $fila) {
            $html .= "<tr>";
            foreach ($fila as $valor) {
                $html .= "<td>$valor</td>";
            }
            $html .= "</tr>";
        }
        $html .= "</table>";
        return $html;
    }

    /**
     * Suma esta matriz con otra. Devuelve null si no se pueden sumar
     * (deben tener las mismas dimensiones).
     */
    public function sumar(Matrix $otra): ?Matrix
    {
        if ($this->filas != $otra->filas || $this->columnas != $otra->columnas) {
            return null;
        }
        $resultado = new Matrix($this->filas, $this->columnas);
        for ($i = 0; $i < $this->filas; $i++) {
            for ($j = 0; $j < $this->columnas; $j++) {
                $resultado->setElemento($i, $j, $this->elementos[$i][$j] + $otra->elementos[$i][$j]);
            }
        }
        return $resultado;
    }

    /**
     * Multiplica esta matriz por otra. Devuelve null si no se pueden multiplicar
     * (las columnas de la primera deben coincidir con las filas de la segunda).
     */
    public function multiplicar(Matrix $otra): ?Matrix
    {
        if ($this->columnas != $otra->filas) {
            return null;
        }
        $resultado = new Matrix($this->filas, $otra->columnas);
        for ($i = 0; $i < $this->filas; $i++) {
            for ($j = 0; $j < $otra->columnas; $j++) {
                $suma = 0;
                for ($k = 0; $k < $this->columnas; $k++) {
                    $suma += $this->elementos[$i][$k] * $otra->elementos[$k][$j];
                }
                $resultado->setElemento($i, $j, $suma);
            }
        }
        return $resultado;
    }

    private function comprobarPosicion(int $i, int $j): void
    {
        if ($i < 0 || $i >= $this->filas || $j < 0 || $j >= $this->columnas) {
            throw new OutOfRangeException("La posición ($i, $j) está fuera de la matriz.");
        }
    }
}
