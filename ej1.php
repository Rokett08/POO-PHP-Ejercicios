<?php require_once 'clases/Triangle.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 1 - Triangle</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
<h1>Ejercicio 1 · Clase Triangle</h1>
<?php
$triangulos = [
    [3, 4, 5],
    [6, 6, 6],
    [7, 8, 10],
    [1, 2, 10], // no es un triángulo válido
];

foreach ($triangulos as [$a, $b, $c]) {
    try {
        $t = new Triangle($a, $b, $c);
        $t->imprimir();
    } catch (InvalidArgumentException $e) {
        echo "<p class='error'>" . $e->getMessage() . "</p>";
    }
}
?>
<p><a href="index.php">← Volver</a></p>
</body>
</html>
