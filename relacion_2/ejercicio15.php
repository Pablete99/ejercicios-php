<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 15 - Pablo González González</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary">

    <div class="container my-5" style="max-width: 520px;">
        <div class="card shadow border-0 rounded-4">
            <div class="card-header bg-primary text-white text-center py-3 rounded-top-4">
                <h2 class="h4 mb-0 fw-bold">Factorial de un número</h2>
            </div>

            <div class="card-body p-4">
                <form id="formFactorial" action="" method="POST" novalidate>
                    <div class="mb-3">
                        <label for="numero" class="form-label fw-semibold">Introduce un número entero (≥ 0)</label>
                        <input type="text" class="form-control form-control-lg" id="numero" name="numero"
                               value="<?= htmlspecialchars($_POST['numero'] ?? '') ?>" placeholder="Ej: 6">
                        <div class="invalid-feedback">No se puede realizar factorial para un número menor de cero o no entero.</div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary fw-bold">Calcular Factorial</button>
                        <a href="index.html" class="btn btn-outline-secondary btn-sm">Volver al índice</a>
                    </div>
                </form>

                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['numero'])) {
                    $numero = (int)$_POST['numero'];
                    $resultado = 1;

                    echo '<hr class="my-4">';
                    if ($numero < 0) {
                        echo '<div class="alert alert-danger mb-0">No se puede realizar factorial para un número menor de cero.</div>';
                    } else {
                        for ($i = 1; $i <= $numero; $i++) {
                            $resultado = $resultado * $i;
                        }
                        echo '<div class="alert alert-success text-center fs-5 mb-0">';
                        echo "El factorial de <strong>$numero</strong> es <strong>$resultado</strong>";
                        echo '</div>';
                    }
                }
                ?>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('formFactorial');
            const inputNum = document.getElementById('numero');

            function validar() {
                const val = inputNum.value.trim();
                const ok = /^\d+$/.test(val);
                inputNum.classList.toggle('is-valid', ok);
                inputNum.classList.toggle('is-invalid', !ok);
                return ok;
            }

            inputNum.addEventListener('input', validar);
            form.addEventListener('submit', (e) => {
                if (!validar()) e.preventDefault();
            });
        });
    </script>

</body>
</html>