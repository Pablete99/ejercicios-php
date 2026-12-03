<?php
/*
1- Haz una función PHP esPrimo($num) que devuelva un booleano que indique
si el número pasado como parámetro es primo o no. Haz un programa que
pida un número natural, e incluyendo esta función, la utilice para mostrar
todos los números primos entre 1 y el introducido. Todo en el mismo archivo
php
*/

function esPrimo(int $num): bool {
    // Los números menores o iguales a 1 no son primos
    if ($num <= 1) {
        return false;
    }
    
    // Comprobamos divisores desde 2 hasta la raíz cuadrada del número
    // Si tiene algún divisor en ese rango, ya no es primo
    for ($i = 2; $i <= sqrt($num); $i++) {
        if ($num % $i === 0) {
            return false;
        }
    }
    
    return true;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 1</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="card-title mb-4">Buscador de Números Primos</h2>
                
                <!-- Formulario que se envía a este mismo archivo -->
                <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="mb-4">
                    <div class="mb-3">
                        <label for="numero" class="form-label">Introduce un número natural:</label>
                        <input type="number" class="form-control" id="numero" name="numero" min="1" required 
                            value="<?php echo isset($_POST['numero']) ? htmlspecialchars($_POST['numero']) : ''; ?>">
                    </div>
                    <button type="submit" class="btn btn-primary">Calcular primos</button>
                </form>

                <?php
                // Procesamos el formulario cuando se envía
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['numero'])) {
                    $limite = (int) $_POST['numero'];

                    if ($limite < 1) {
                        echo '<div class="alert alert-danger">Por favor, introduce un número natural (mayor o igual a 1).</div>';
                    } else {
                        $primos = [];
                        // Recorremos desde 1 hasta el número introducido usando nuestra función
                        for ($i = 1; $i <= $limite; $i++) {
                            if (esPrimo($i)) {
                                $primos[] = $i;
                            }
                        }

                        echo '<div class="alert alert-success">';
                        if (empty($primos)) {
                            echo "No hay números primos entre 1 y $limite.";
                        } else {
                            echo "<strong>Números primos entre 1 y $limite:</strong><br>";
                            echo implode(', ', $primos);
                        }
                        echo '</div>';
                    }
                }
                ?>
            </div>
        </div>
    </div>
</body>
</html>