<?php require_once 'clases/Matrix.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 5 - Matrix</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
<h1>Ejercicio 5 · Clase Matrix</h1>
<p>Las dimensiones (entre 2 y 3) y los valores son aleatorios: recarga la página
    para ver casos en los que se puede o no sumar/multiplicar.</p>
<?php
// Dos instancias con dimensiones y valores aleatorios
$m1 = new Matrix(rand(2, 3), rand(2, 3));
$m2 = new Matrix(rand(2, 3), rand(2, 3));
$m1->llenarAleatorio(0, 9);
$m2->llenarAleatorio(0, 9);

echo "<div class='fila'>";
echo $m1->mostrar("Matriz A");
echo $m2->mostrar("Matriz B");
echo "</div>";

echo "<p>A tiene {$m1->getFilas()} filas y {$m1->getColumnas()} columnas; ";
echo "B tiene {$m2->getFilas()} filas y {$m2->getColumnas()} columnas.</p>";

// Suma
echo "<h2>A + B</h2>";
$suma = $m1->sumar($m2);
echo $suma ? $suma->mostrar("Suma") : "<p class='error'>Arrays cannot be added</p>";

// Multiplicación
echo "<h2>A × B</h2>";
$producto = $m1->multiplicar($m2);
echo $producto ? $producto->mostrar("Producto") : "<p class='error'>Arrays cannot be multiplied</p>";

// Ejemplo de setElemento() y llenar() con valores elegidos
echo "<h2>Ejemplo con valores fijos</h2>";
$m3 = new Matrix(2, 2);
$m3->llenar([[1, 2], [3, 4]]);
$m3->setElemento(1, 1, 10); // cambia el 4 por 10
echo "<div class='fila'>" . $m3->mostrar("Matriz C (setElemento(1,1,10))") . "</div>";
?>
<p><a href="index.php">← Volver</a></p>
</body>
</html>
