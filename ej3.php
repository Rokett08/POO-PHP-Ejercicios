<?php require_once 'clases/Empleado.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 3 - Empleado</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
<h1>Ejercicio 3 · Clase Empleado</h1>
<p>Salario mensual = salario/hora × horas/día × <?= Empleado::DIAS_MES ?> días laborables.</p>
<ul>
    <li><code>AddSal()</code>: +10 €/hora si el salario mensual es inferior a 500 €.</li>
    <li><code>AddWork()</code>: +5 €/hora si trabaja más de 6 horas al día.</li>
</ul>

<table>
    <tr>
        <th>Nombre</th><th>Horas/día</th><th>€/hora inicial</th>
        <th>Salario inicial</th><th>€/hora final</th><th>Salario final</th>
    </tr>
    <?php
    $empleados = [
        new Empleado("Ana", 3, 5),     // 300 € -> AddSal
        new Empleado("Luis", 12, 8),   // > 6 h -> AddWork
        new Empleado("Marta", 2, 8),   // 320 € y > 6 h -> ambos
        new Empleado("Pedro", 10, 6),  // ninguno
    ];

    foreach ($empleados as $empleado) {
        $empleado->imprimirSalarioFinal();
    }
    ?>
</table>
<p><a href="index.php">← Volver</a></p>
</body>
</html>
