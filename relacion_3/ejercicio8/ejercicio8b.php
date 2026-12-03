<!--
8- Haz un programa PHP que pida un texto por formulario y las opciones de
mostrarlo en mayúsculas y/o en minúsculas. Haz otra versión del formulario,
para que sea una verdadera disyunción (o una u otra) y compruebe que se
elija alguna de ellas validando con JS en ambos casos. Cada uno de ellos en un
mismo archivo (uno para cada uno)
-->

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 8B</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow-sm p-4">
            <h2 class="mb-4">Transformación de texto v.2 (O una u otra)</h2>

            <form id="formTexto" method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                <div class="mb-3">
                    <label for="cadena" class="form-label">Introduzca una cadena:</label>
                    <input type="text" class="form-control" id="cadena" name="cadena" required>
                </div>

                <!-- Ambos radio buttons comparten name="opcion" para que sean excluyentes -->
                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" id="radMayus" name="opcion" value="mayus">
                        <label class="form-check-label" for="radMayus">En MAYÚSCULAS</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" id="radMinus" name="opcion" value="minus">
                        <label class="form-check-label" for="radMinus">En minúsculas</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary mb-3">Transformar texto</button>
            </form>

            <?php
            // Comprobamos si se ha enviado el formulario
            if (isset($_POST['cadena'])) {
                $cadena = trim($_POST['cadena']);
                $opcion = $_POST['opcion'] ?? ''; // Recoge 'mayus' o 'minus'

                if ($opcion === 'mayus') {
                    echo '<div class="alert alert-success">' . htmlspecialchars(mb_strtoupper($cadena, 'UTF-8')) . '</div>';
                } elseif ($opcion === 'minus') {
                    echo '<div class="alert alert-info">' . htmlspecialchars(mb_strtolower($cadena, 'UTF-8')) . '</div>';
                } else {
                    echo '<div class="alert alert-warning">Debes seleccionar una opción.</div>';
                }
            }
            ?>
        </div>
    </div>

    <script>
        // Validación en JS antes de enviar el formulario
        document.getElementById('formTexto').addEventListener('submit', function(e) {
            let mayus = document.getElementById('radMayus').checked;
            let minus = document.getElementById('radMinus').checked;

            // Si ninguno de los dos radio buttons está marcado, frenamos el envío
            if (!mayus && !minus) {
                alert("Error: debes elegir Mayúsculas o Minúsculas.");
                e.preventDefault();
            }
        });
    </script>
</body>
</html>