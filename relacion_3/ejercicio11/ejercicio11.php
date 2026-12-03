<!--
11- Haz un programa PHP que incluya una función swap(n1, n2) que
intercambie los valores de los dos parámetros. Haz también una función que
invierta el orden de los componentes de un array usando swap. Luego, pasa
estas dos funciones a la librería functionsRel3.php.
-->

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 11</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow-sm p-4">
            <h2 class="mb-4">Paso por referencia: Swap e Invertir Array</h2>

            <?php
            // Incluimos nuestra librería de funciones
            require_once 'functionsRel3.php';

            // --- Prueba 1: swap() con dos variables ---
            $a = 10;
            $b = 99;
            echo "<div class='alert alert-secondary'>Antes del swap: <strong>\$a = $a</strong>, <strong>\$b = $b</strong></div>";

            swap($a, $b); // Al llevar &, modifica directamente $a y $b
            echo "<div class='alert alert-success'>Después del swap: <strong>\$a = $a</strong>, <strong>\$b = $b</strong></div>";

            // --- Prueba 2: invertirArray() usando swap() ---
            $lista = ['Primero', 'Segundo', 'Tercero', 'Cuarto', 'Quinto'];
            echo "<div class='alert alert-secondary'>Array original: <strong>" . implode(', ', $lista) . "</strong></div>";

            invertirArray($lista);
            echo "<div class='alert alert-info'>Array invertido: <strong>" . implode(', ', $lista) . "</strong></div>";
            ?>
        </div>
    </div>
</body>
</html>