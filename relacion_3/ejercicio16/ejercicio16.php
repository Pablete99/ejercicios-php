<!--
16- Programa PHP sin entrada de datos, con un array numérico definido con range(1, 100)
y aplicación de funciones de array con callbacks:
array_all, array_any, array_filter, array_find, array_map y array_walk.
-->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 16</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 850px;">
        <div class="card shadow-sm p-4">
            <h2 class="mb-4">Funciones de Array con Callbacks (1 al 100)</h2>

            <?php
            // 1. Creamos el array numérico del 1 al 100 con range()
            $numeros = range(1, 100);

            // Función auxiliar del Ej. 1 para saber si un número es primo (la usaremos en array_filter)
            function esPrimo(int $num): bool {
                if ($num < 2) return false;
                for ($i = 2; $i <= sqrt($num); $i++) {
                    if ($num % $i === 0) return false;
                }
                return true;
            }

            // --- A) array_all: ¿Son TODOS positivos? (Devuelve bool) ---
            $todosPositivos = array_all($numeros, fn($n) => $n > 0);

            // --- B) array_any: ¿Hay ALGÚN múltiplo de 5? (Devuelve bool) ---
            $hayMultiplo5 = array_any($numeros, fn($n) => $n % 5 === 0);

            // --- C) array_filter: Extraer los números PRIMOS (Devuelve array) ---
            $primos = array_filter($numeros, fn($n) => esPrimo($n));
            // (También se puede pasar el nombre directo como string: array_filter($numeros, 'esPrimo'))

            // --- D) array_find: Primera ocurrencia de número de 2 cifras idénticas (11, 22, 33...) ---
            $primerCapicua2 = array_find($numeros, fn($n) => $n >= 10 && $n <= 99 && $n % 11 === 0);

            // --- E) array_map: Obtener el CUADRADO de cada valor (Devuelve array nuevo) ---
            // ¡OJO AL ORDEN! Aquí va PRIMERO el callback y SEGUNDO el array
            $cuadrados = array_map(fn($n) => $n ** 2, $numeros);

            // --- F) array_walk: Sustituir cada valor por su DOBLE (Modifica el array original) ---
            // ¡OJO! Lleva "&" en &$n para modificar el propio array, y devuelve true/false
            $dobles = $numeros; // Hacemos copia para no machacar $numeros si queremos conservarlo
            array_walk($dobles, function (&$n) {
                $n = $n * 2;
            });
            ?>

            <!-- 1. Alert Primary: array_all -->
            <div class="alert alert-primary">
                <strong>1. <code>array_all</code> (¿Todos son positivos?):</strong>
                <?= $todosPositivos ? 'SÍ, todos son positivos (true)' : 'NO (false)' ?>
            </div>

            <!-- 2. Alert Secondary: array_any -->
            <div class="alert alert-secondary">
                <strong>2. <code>array_any</code> (¿Hay algún múltiplo de 5?):</strong>
                <?= $hayMultiplo5 ? 'SÍ, hay múltiplos de 5 (true)' : 'NO (false)' ?>
            </div>

            <!-- 3. Alert Success: array_filter -->
            <div class="alert alert-success">
                <strong>3. <code>array_filter</code> (Números primos entre 1 y 100):</strong><br>
                <?= implode(', ', $primos) ?>
            </div>

            <!-- 4. Alert Warning: array_find -->
            <div class="alert alert-warning">
                <strong>4. <code>array_find</code> (Primer número de dos cifras idénticas):</strong>
                <?= $primerCapicua2 ?>
            </div>

            <!-- 5. Alert Info: array_map -->
            <div class="alert alert-info">
                <strong>5. <code>array_map</code> (Cuadrado de cada valor):</strong><br>
                <small><?= implode(', ', $cuadrados) ?></small>
            </div>

            <!-- 6. Alert Dark: array_walk -->
            <div class="alert alert-dark mb-0">
                <strong>6. <code>array_walk</code> (Cada valor sustituido por su doble):</strong><br>
                <small><?= implode(', ', $dobles) ?></small>
            </div>
        </div>
    </div>
</body>
</html>

<!--
La condición que pones dentro de la flecha (fn($n) => ...) la inventas tú según lo que te pida el examen en cada momento; lo que cambia de una función a otra es qué hace con el array cuando evalúa esa condición:

array_all: "¿Cumplen TODOS la condición que yo diga?" (Devuelve true o false).

array_any: "¿Cumple ALGUNO (al menos uno) la condición que yo diga?" (Devuelve true o false).

array_filter: "Sácame una lista nueva solo con TODOS LOS QUE CUMPLAN mi condición" (Devuelve un array).

array_find: "Dame EL PRIMERO que cumpla mi condición y deja de buscar" (Devuelve 1 solo dato).

array_map: "Aplícale esta fórmula a cada elemento y dame un array nuevo transformado" (Devuelve un array del mismo tamaño).

array_walk: "Entra dentro del array original y modifica cada casilla con esta operación" (Modifica el original usando &$n).
-->