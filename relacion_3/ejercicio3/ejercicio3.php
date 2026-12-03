<?php
/*
3- Retoma el ejercicio del cálculo del MCD y de la división por los dos
algoritmos de Euclides, y cambia la operativa por dos funciones en el mismo
programa. Haz una versión recursiva de estas funciones
*/

// ==========================================
// 1. MÁXIMO COMÚN DIVISOR (EUCLIDES RESTAS)
// ==========================================

// Versión iterativa (bucle)
function mcdEuclides(int $a, int $b): int {
    while ($a !== $b) {
        if ($a > $b) {
            $a = $a - $b;
        } else {
            $b = $b - $a;
        }
    }
    return $a;
}

// Versión recursiva
function mcdEuclidesRecursivo(int $a, int $b): int {
    // Caso base: cuando ambos son iguales, ese es el MCD
    if ($a === $b) {
        return $a;
    }
    // Llamadas recursivas restando el menor al mayor
    if ($a > $b) {
        return mcdEuclidesRecursivo($a - $b, $b);
    } else {
        return mcdEuclidesRecursivo($a, $b - $a);
    }
}

// ==========================================
// 2. DIVISIÓN POR RESTAS SUCESIVAS
// ==========================================

// Versión iterativa (bucle) - Devuelve array con cociente y resto
function divisionEuclides(int $dividendo, int $divisor): array {
    $cociente = 0;
    $resto = $dividendo;

    while ($resto >= $divisor) {
        $resto = $resto - $divisor;
        $cociente++;
    }

    return [
        'cociente' => $cociente,
        'resto' => $resto
    ];
}

// Versión recursiva - Devuelve array con cociente y resto
function divisionEuclidesRecursiva(int $dividendo, int $divisor): array {
    // Caso base: ya no se puede restar más
    if ($dividendo < $divisor) {
        return [
            'cociente' => 0,
            'resto' => $dividendo
        ];
    }

    // Llamada recursiva restando una vez el divisor
    $resultadoParcial = divisionEuclidesRecursiva($dividendo - $divisor, $divisor);

    // Sumamos 1 al cociente por la resta que acabamos de hacer
    return [
        'cociente' => 1 + $resultadoParcial['cociente'],
        'resto' => $resultadoParcial['resto']
    ];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 3 - Algoritmos de Euclides</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="card-title mb-4">MCD y División por Algoritmos de Euclides</h2>
                
                <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="mb-4">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="num1" class="form-label">Primer número (Dividendo para división):</label>
                            <input type="number" class="form-control" id="num1" name="num1" min="1" required 
                                value="<?php echo isset($_POST['num1']) ? htmlspecialchars($_POST['num1']) : '54'; ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="num2" class="form-label">Segundo número (Divisor para división):</label>
                            <input type="number" class="form-control" id="num2" name="num2" min="1" required 
                                value="<?php echo isset($_POST['num2']) ? htmlspecialchars($_POST['num2']) : '24'; ?>">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Calcular MCD y División</button>
                </form>

                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['num1'], $_POST['num2'])) {
                    $n1 = (int) $_POST['num1'];
                    $n2 = (int) $_POST['num2'];

                    if ($n1 <= 0 || $n2 <= 0) {
                        echo '<div class="alert alert-danger">Por favor, introduce enteros positivos mayores que cero.</div>';
                    } else {
                        // Ejecutamos las 4 funciones
                        $mcdNormal = mcdEuclides($n1, $n2);
                        $mcdRec = mcdEuclidesRecursivo($n1, $n2);

                        $divNormal = divisionEuclides($n1, $n2);
                        $divRec = divisionEuclidesRecursiva($n1, $n2);

                        echo '<div class="alert alert-success">';
                        echo "<h5>Resultados para $n1 y $n2:</h5>";
                        echo "<strong>MCD (bucle):</strong> $mcdNormal | <strong>MCD (recursivo):</strong> $mcdRec<br>";
                        echo "<strong>División $n1 / $n2 (bucle):</strong> Cociente = {$divNormal['cociente']}, Resto = {$divNormal['resto']}<br>";
                        echo "<strong>División $n1 / $n2 (recursivo):</strong> Cociente = {$divRec['cociente']}, Resto = {$divRec['resto']}";
                        echo '</div>';
                    }
                }
                ?>
            </div>
        </div>
    </div>
</body>
</html>