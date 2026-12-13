# Ejercicios de POO en PHP

Cinco ejercicios de Programación Orientada a Objetos en PHP.

| Ejercicio | Clase | Página |
|---|---|---|
| 1. Área (fórmula de Herón) y perímetro de un triángulo | `clases/Triangle.php` | `ej1.php` |
| 2. Promedio de tres números | `clases/Average.php` | `ej2.php` |
| 3. Salario final de un empleado (`getInfo`, `AddSal`, `AddWork`) | `clases/Empleado.php` | `ej3.php` |
| 4. Suma, diferencia y producto de números complejos (formulario) | `clases/Complex.php` | `ej4.php` |
| 5. Suma y multiplicación de matrices con salida en tabla HTML | `clases/Matrix.php` | `ej5.php` |

## Cómo ejecutarlo

Con PHP 8 instalado, desde la carpeta del proyecto:

```bash
php -S localhost:8000
```

y abre <http://localhost:8000> en el navegador. También funciona copiando la carpeta en `htdocs` de XAMPP.

## Notas

- **Ejercicio 3:** el salario mensual se calcula como `salarioHora × horasDia × 20` días laborables (constante `Empleado::DIAS_MES`).
- **Ejercicio 4:** fórmulas usadas:
  - (a + bj) + (c + dj) = (a + c) + (b + d)j
  - (a + bj) − (c + dj) = (a − c) + (b − d)j
  - (a + bj) · (c + dj) = (ac − bd) + (ad + bc)j
- **Ejercicio 5:** las dimensiones de las matrices son aleatorias (2 o 3), así que al recargar aparecen casos en los que no se pueden sumar o multiplicar.
