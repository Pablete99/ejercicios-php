<!--
17- Programa PHP sin entrada de datos con dos arrays numéricos (impares del 1 al 20
y múltiplos de 3 del 1 al 40) aplicando count, array_any, array_filter,
array_find, array_map, array_walk y array_intersect.
-->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 17</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 850px;">
        <div class="card shadow-sm p-4">
            <h2 class="mb-4">Operaciones con Dos Arrays (Impares y Múltiplos de 3)</h2>

            <?php
            // 1. Creamos los dos arrays usando range() y array_filter()
            // Impares entre 1 y 20 (también valdría: range(1, 20, 2))
            $impares = array_filter(range(1, 20), fn($n) => $n % 2 !== 0);

            // Múltiplos de 3 entre 1 y 40 (también valdría: range(3, 40, 3))
            $multiplosDeTres = array_filter(range(1, 40), fn($n) => $n % 3 === 0);

            // Función auxiliar para comprobar si un número es primo
            function esPrimo(int $num): bool {
                if ($num < 2) return false;
                for ($i = 2; $i <= sqrt($num); $i++) {
                    if ($num % $i === 0) return false;
                }
                return true;
            }

            // --- A) count(): Cuántos elementos tiene cada array (Devuelve int) ---
            $totalImpares   = count($impares);
            $totalMultiplos = count($multiplosDeTres);

            // --- B) array_any(): ¿Hay algún múltiplo de 5 en cada array? (Devuelve bool) ---
            $hayMult5Impares   = array_any($impares, fn($n) => $n % 5 === 0);
            $hayMult5Multiplos = array_any($multiplosDeTres, fn($n) => $n % 5 === 0);

            // --- C) array_filter(): Extraer los primos de cada array (Devuelve array) ---
            $primosImpares   = array_filter($impares, fn($n) => esPrimo($n));
            $primosMultiplos = array_filter($multiplosDeTres, fn($n) => esPrimo($n));

            // --- D) array_find(): Primera ocurrencia de 2 cifras idénticas (11, 22, 33...) ---
            $capicuaImpares   = array_find($impares, fn($n) => $n >= 10 && $n <= 99 && $n % 11 === 0);
            $capicuaMultiplos = array_find($multiplosDeTres, fn($n) => $n >= 10 && $n <= 99 && $n % 11 === 0);

            // --- E) array_map(): Obtener el cuadrado de cada valor (Devuelve array nuevo) ---
            $cuadradosImpares   = array_map(fn($n) => $n ** 2, $impares);
            $cuadradosMultiplos = array_map(fn($n) => $n ** 2, $multiplosDeTres);

            // --- F) array_walk(): Sustituir cada valor por su doble (Modifica por referencia &$n) ---
            $doblesImpares   = $impares;
            $doblesMultiplos = $multiplosDeTres;
            array_walk($doblesImpares, function (&$n) { $n *= 2; });
            array_walk($doblesMultiplos, function (&$n) { $n *= 2; });

            // --- G) array_intersect(): Valores comunes en AMBOS arrays (Devuelve array) ---
            $comunes = array_intersect($impares, $multiplosDeTres);
            ?>

            <!-- Arrays iniciales -->
            <div class="alert alert-light border">
                <strong>Array Impares (1-20):</strong> <?= implode(', ', $impares) ?><br>
                <strong>Array Múltiplos de 3 (1-40):</strong> <?= implode(', ', $multiplosDeTres) ?>
            </div>

            <!-- 1. Alert Primary: count() -->
            <div class="alert alert-primary">
                <strong>1. <code>count()</code> (Cantidad de elementos):</strong><br>
                Impares: <?= $totalImpares ?> elementos | Múltiplos de 3: <?= $totalMultiplos ?> elementos
            </div>

            <!-- 2. Alert Secondary: array_any() -->
            <div class="alert alert-secondary">
                <strong>2. <code>array_any()</code> (¿Hay algún múltiplo de 5?):</strong><br>
                En impares: <?= $hayMult5Impares ? 'SÍ (5, 15)' : 'NO' ?> |
                En múltiplos de 3: <?= $hayMult5Multiplos ? 'SÍ (15, 30)' : 'NO' ?>
            </div>

            <!-- 3. Alert Success: array_filter() -->
            <div class="alert alert-success">
                <strong>3. <code>array_filter()</code> (Números primos):</strong><br>
                En impares: <?= implode(', ', $primosImpares) ?><br>
                En múltiplos de 3: <?= implode(', ', $primosMultiplos) ?>
            </div>

            <!-- 4. Alert Warning: array_find() -->
            <div class="alert alert-warning">
                <strong>4. <code>array_find()</code> (Primer número de dos cifras idénticas):</strong><br>
                En impares: <?= $capicuaImpares ?? 'Ninguno' ?> |
                En múltiplos de 3: <?= $capicuaMultiplos ?? 'Ninguno' ?>
            </div>

            <!-- 5. Alert Info: array_map() -->
            <div class="alert alert-info">
                <strong>5. <code>array_map()</code> (Cuadrado de cada valor):</strong><br>
                <small><strong>Impares:</strong> <?= implode(', ', $cuadradosImpares) ?></small><br>
                <small><strong>Múltiplos de 3:</strong> <?= implode(', ', $cuadradosMultiplos) ?></small>
            </div>

            <!-- 6. Alert Dark: array_walk() -->
            <div class="alert alert-dark">
                <strong>6. <code>array_walk()</code> (Sustituido cada valor por su doble):</strong><br>
                <small><strong>Impares:</strong> <?= implode(', ', $doblesImpares) ?></small><br>
                <small><strong>Múltiplos de 3:</strong> <?= implode(', ', $doblesMultiplos) ?></small>
            </div>

            <!-- 7. Alert Danger: array_intersect() -->
            <div class="alert alert-danger mb-0">
                <strong>7. <code>array_intersect()</code> (Valores presentes en AMBOS arrays):</strong><br>
                <?= implode(', ', $comunes) ?>
            </div>
        </div>
    </div>
</body>
</html>