<?php
/*
4- Introduce todas las funciones de los ejercicios del 1 al 3 de esta relación en
una librería denominada relacion3.php y prueba a incluirla e invocarla desde
una nueva versión de alguno de los ejercicios anteriores, anulando con
comentarios la declaración
*/

// Incluimos la librería externa con todas las funciones
require_once 'relacion3.php';

/*
// DECLARACIONES ANULADAS CON COMENTARIOS PARA USAR LAS DE relacion3.php

function mcdRestas(int $a, int $b): int {
    while ($a !== $b) {
        if ($a > $b) {
            $a = $a - $b;
        } else {
            $b = $b - $a;
        }
    }
    return $a;
}

function mcdRestasRecursivo(int $a, int $b): int {
    if ($a === $b) {
        return $a;
    }
    return ($a > $b) 
        ? mcdRestasRecursivo($a - $b, $b) 
        : mcdRestasRecursivo($a, $b - $a);
}

function mcdEuclides(int $a, int $b): int {
    while ($b !== 0) {
        $resto = $a % $b;
        $a = $b;
        $b = $resto;
    }
    return $a;
}

function mcdEuclidesRecursivo(int $a, int $b): int {
    if ($b === 0) {
        return $a;
    }
    return mcdEuclidesRecursivo($b, $a % $b);
}
*/
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 4 - Librería relacion3.php</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="card-title mb-4">Cálculo del MCD (usando librería relacion3.php)</h2>
                
                <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="mb-4">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="num1" class="form-label">Primer número:</label>
                            <input type="number" class="form-control" id="num1" name="num1" min="1" required 
                                value="<?php echo isset($_POST['num1']) ? htmlspecialchars($_POST['num1']) : '54'; ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="num2" class="form-label">Segundo número:</label>
                            <input type="number" class="form-control" id="num2" name="num2" min="1" required 
                                value="<?php echo isset($_POST['num2']) ? htmlspecialchars($_POST['num2']) : '24'; ?>">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Calcular MCD</button>
                </form>

                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['num1'], $_POST['num2'])) {
                    $n1 = (int) $_POST['num1'];
                    $n2 = (int) $_POST['num2'];

                    if ($n1 <= 0 || $n2 <= 0) {
                        echo '<div class="alert alert-danger">Introduce enteros positivos mayores que cero.</div>';
                    } else {
                        echo '<div class="alert alert-success">';
                        echo "<h5>Resultados para $n1 y $n2 (invocando relacion3.php):</h5>";
                        echo "<strong>MCD por restas:</strong> Normal = " . mcdRestas($n1, $n2) . " | Recursivo = " . mcdRestasRecursivo($n1, $n2) . "<br>";
                        echo "<strong>MCD por división (Euclides):</strong> Normal = " . mcdEuclides($n1, $n2) . " | Recursivo = " . mcdEuclidesRecursivo($n1, $n2);
                        echo '</div>';
                    }
                }
                ?>
            </div>
        </div>
    </div>
</body>
</html>