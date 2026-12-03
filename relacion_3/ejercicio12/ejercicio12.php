<!--
12- Implementa en PHP una función que ordene los componentes de una array
de strings en desorden utilizando el famoso algoritmo de “ascenso de
burbujas” y haz un programa que la incluya. Vamos a utilizar el envío de
parámetros por referencia: el resultado de la ordenación, se verá reflejado en
el propio parámetro array.
-->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 12 - Ordenación Burbuja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 700px;">
        <div class="card shadow-sm p-4">
            <h2 class="mb-4">Ordenación por Ascenso de Burbujas</h2>

            <?php
            // Incluimos nuestra librería donde ya está la función swap(&$n1, &$n2)
            require_once 'functionsRel3.php';

            // Función de ordenación burbuja por referencia (&$arr)
            function ordenarBurbuja(&$lista): void {
    $total = count($lista);

    for ($i = 0; $i < $total - 1; $i++) {
        for ($j = 0; $j < $total - 1 - $i; $j++) {
            if ($lista[$j] > $lista[$j + 1]) {
                swap($lista[$j], $lista[$j + 1]);
            }
        }
    }
}

            // --- Prueba 1: Array de strings del enunciado ---
            $datos = ['Pérez', 'García', 'López', 'Márquez', 'Álvarez', 'Domínguez', 'Ruíz', 'Díaz'];
            echo "<div class='alert alert-secondary'><strong>Strings desordenados:</strong> " . implode(', ', $datos) . "</div>";

            ordenarBurbuja($datos);
            echo "<div class='alert alert-success'><strong>Strings ordenados:</strong> " . implode(', ', $datos) . "</div>";

            // --- Prueba 2: Misma función con un array de números ---
            $numeros = [45, 12, 89, 3, 27, 1];
            echo "<div class='alert alert-secondary'><strong>Números desordenados:</strong> " . implode(', ', $numeros) . "</div>";

            ordenarBurbuja($numeros);
            echo "<div class='alert alert-info'><strong>Números ordenados:</strong> " . implode(', ', $numeros) . "</div>";
            ?>
        </div>
    </div>
</body>
</html>