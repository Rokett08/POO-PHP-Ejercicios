<?php
require_once 'clases/Complex.php';

// Valores del formulario (se mantienen tras enviar)
$campos = ['a', 'b', 'c', 'd'];
$valores = [];
$errores = [];
$enviado = $_SERVER['REQUEST_METHOD'] === 'POST';

foreach ($campos as $campo) {
    $valores[$campo] = $_POST[$campo] ?? '';
    if ($enviado && !is_numeric($valores[$campo])) {
        $errores[] = "El campo <strong>$campo</strong> debe ser un número.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 4 - Complex</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
<h1>Ejercicio 4 · Clase Complex</h1>

<form method="post">
    <fieldset>
        <legend>Primer número: a + bj</legend>
        <label>Parte real (a) <input type="text" name="a" value="<?= htmlspecialchars($valores['a']) ?>" required></label>
        <label>Parte imaginaria (b) <input type="text" name="b" value="<?= htmlspecialchars($valores['b']) ?>" required></label>
    </fieldset>
    <fieldset>
        <legend>Segundo número: c + dj</legend>
        <label>Parte real (c) <input type="text" name="c" value="<?= htmlspecialchars($valores['c']) ?>" required></label>
        <label>Parte imaginaria (d) <input type="text" name="d" value="<?= htmlspecialchars($valores['d']) ?>" required></label>
    </fieldset>
    <button type="submit">Calcular</button>
</form>

<?php
if ($enviado) {
    if ($errores) {
        foreach ($errores as $error) {
            echo "<p class='error'>$error</p>";
        }
    } else {
        $z1 = new Complex((float)$valores['a'], (float)$valores['b']);
        $z2 = new Complex((float)$valores['c'], (float)$valores['d']);

        echo "<h2>Resultados</h2>";
        echo "<p>z1 = " . $z1->formatear() . "</p>";
        echo "<p>z2 = " . $z2->formatear() . "</p>";
        echo "<ul>";
        echo "<li>Suma: (" . $z1->formatear() . ") + (" . $z2->formatear() . ") = <strong>" . $z1->sumar($z2)->formatear() . "</strong></li>";
        echo "<li>Diferencia: (" . $z1->formatear() . ") − (" . $z2->formatear() . ") = <strong>" . $z1->restar($z2)->formatear() . "</strong></li>";
        echo "<li>Producto: (" . $z1->formatear() . ") · (" . $z2->formatear() . ") = <strong>" . $z1->multiplicar($z2)->formatear() . "</strong></li>";
        echo "</ul>";
    }
}
?>
<p><a href="index.php">← Volver</a></p>
</body>
</html>
