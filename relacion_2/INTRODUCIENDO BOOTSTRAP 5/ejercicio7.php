<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 7 Formulario 2 Números - Pablo González</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container my-5" style="max-width: 500px;">
        <div class="card shadow border-0 rounded-4">
            <div class="card-header bg-primary text-white text-center py-3 rounded-top-4">
                <h2 class="h4 mb-0 fw-bold">Introducir Dos Números</h2>
            </div>

            <div class="card-body p-4">
                <form action="" method="POST">
                    <!-- Campo 1 con Floating Label -->
                    <div class="form-floating mb-3">
                        <input 
                            type="number" 
                            step="any" 
                            class="form-control" 
                            id="numero1" 
                            name="numero1" 
                            placeholder="Primer número"
                            value="<?= isset($_POST['numero1']) ? htmlspecialchars($_POST['numero1']) : '' ?>"
                            required>
                        <label for="numero1">Primer número</label>
                    </div>

                    <!-- Campo 2 con Floating Label -->
                    <div class="form-floating mb-4">
                        <input 
                            type="number" 
                            step="any" 
                            class="form-control" 
                            id="numero2" 
                            name="numero2" 
                            placeholder="Segundo número"
                            value="<?= isset($_POST['numero2']) ? htmlspecialchars($_POST['numero2']) : '' ?>"
                            required>
                        <label for="numero2">Segundo número</label>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg fw-semibold">
                            Enviar Números
                        </button>
                        <a href="ejercicio7.php" class="btn btn-outline-secondary btn-sm">
                            Limpiar formulario
                        </a>
                        <a href="index.html" class="btn btn-link btn-sm text-decoration-none">
                            ← Volver al índice
                        </a>
                    </div>
                </form>

                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['numero1'], $_POST['numero2'])) {
                    $n1 = (float)$_POST['numero1'];
                    $n2 = (float)$_POST['numero2'];

                    echo '<div class="alert alert-success mt-4 mb-0" role="alert">';
                    echo '  <h6 class="alert-heading fw-bold">Números recibidos correctamente:</h6>';
                    echo '  <ul class="mb-0">';
                    echo '      <li>Primer número: <strong>' . $n1 . '</strong></li>';
                    echo '      <li>Segundo número: <strong>' . $n2 . '</strong></li>';
                    echo '  </ul>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </div>

</body>
</html>