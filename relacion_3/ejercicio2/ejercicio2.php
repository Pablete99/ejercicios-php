<?php
/*
2- Retoma el ejercicio del cálculo del factorial, y conviértelo en una función.
Haz otra versión de esta función, pero esta vez utiliza recursividad
*/

// Versión 1: Iterativa (con bucle)
function factorialNumero(int $numero): int {
    $resultado = 1; // Hay que inicializarla en 1 antes de multiplicar
    for ($i = 1; $i <= $numero; $i++) {
        $resultado *= $i; // Es lo mismo que $resultado = $resultado * $i
    }
    return $resultado;
}

// Versión 2: Recursiva (la función se llama a sí misma)
function factorialRecursivo(int $numero): int {
    // Caso base: 0! = 1 y 1! = 1
    if ($numero <= 1) {
        return 1;
    }
    // Llamada recursiva
    return $numero * factorialRecursivo($numero - 1);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="card-title mb-4">Cálculo de factorial</h2>
                
                <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="mb-4">
                    <div class="mb-3">
                        <label for="numero" class="form-label">Introduce un número natural (0 o mayor):</label>
                        <input type="number" class="form-control" id="numero" name="numero" min="0" required 
                            value="<?php echo isset($_POST['numero']) ? htmlspecialchars($_POST['numero']) : ''; ?>">
                    </div>
                    <button type="submit" class="btn btn-primary">Calcular factorial</button>
                </form>

                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['numero'])) {
                    $limite = (int) $_POST['numero'];

                    if ($limite < 0) {
                        echo '<div class="alert alert-danger">No se puede calcular el factorial de un número negativo.</div>';
                    } else {
                        // Llamamos a las dos funciones y guardamos lo que devuelven
                        $factNormal = factorialNumero($limite);
                        $factRec = factorialRecursivo($limite);

                        echo '<div class="alert alert-success">';
                        echo "<strong>Factorial (bucle):</strong> El factorial de $limite es $factNormal.<br>";
                        echo "<strong>Factorial (recursivo):</strong> El factorial de $limite es $factRec.";
                        echo '</div>';
                    }
                }
                ?>
            </div>
        </div>
    </div>
</body>
</html>