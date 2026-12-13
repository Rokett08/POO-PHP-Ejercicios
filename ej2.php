<?php require_once 'clases/Average.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 2 - Average</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
<h1>Ejercicio 2 · Clase Average</h1>
<?php
$promedio1 = new Average(4, 8, 9);
$promedio1->imprimirPromedio();

$promedio2 = new Average(5.5, 7.25, 10);
$promedio2->imprimirPromedio();
?>
<p><a href="index.php">← Volver</a></p>
</body>
</html>
