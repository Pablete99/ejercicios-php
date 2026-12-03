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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 8A - Mayúsculas y/o Minúsculas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 700px;">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="card-title mb-4">Transformación de texto v.1 (Checkboxes: y/o)</h2>

                <!-- Alerta oculta para el error de JavaScript -->
                <div id="alertaJS" class="alert alert-danger d-none"></div>

                <form id="formTexto" method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="mb-4">
                    <div class="mb-3">
                        <label for="cadena" class="form-label fw-semibold">Introduzca una cadena:</label>
                        <input type="text" class="form-control" id="cadena" name="cadena" required 
                            value="<?php echo isset($_POST['cadena']) ? htmlspecialchars($_POST['cadena']) : 'Hola soy Paco'; ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold d-block">Elige una o ambas opciones:</label>
                        
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="chkMayus" name="opciones[]" value="mayus"
                                <?php if (isset($_POST['opciones']) && in_array('mayus', $_POST['opciones'])) echo 'checked'; ?>>
                            <label class="form-check-label" for="chkMayus">En MAYÚSCULAS</label>
                        </div>

                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="chkMinus" name="opciones[]" value="minus"
                                <?php if (isset($_POST['opciones']) && in_array('minus', $_POST['opciones'])) echo 'checked'; ?>>
                            <label class="form-check-label" for="chkMinus">En minúsculas</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Transformar texto</button>
                </form>

                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cadena'])) {
                    $cadena = trim($_POST['cadena']);
                    $opciones = $_POST['opciones'] ?? []; // Si no llega nada, array vacío

                    if (empty($opciones)) {
                        echo '<div class="alert alert-warning">Debes marcar al menos una opción.</div>';
                    } else {
                        if (in_array('mayus', $opciones)) {
                            $mayus = htmlspecialchars(mb_strtoupper($cadena, 'UTF-8'));
                            echo "<div class='alert alert-success'><strong>En mayúsculas:</strong> $mayus</div>";
                        }

                        if (in_array('minus', $opciones)) {
                            $minus = htmlspecialchars(mb_strtolower($cadena, 'UTF-8'));
                            echo "<div class='alert alert-info'><strong>En minúsculas:</strong> $minus</div>";
                        }
                    }
                }
                ?>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('formTexto').addEventListener('submit', function(e) {
            const chkMayus = document.getElementById('chkMayus').checked;
            const chkMinus = document.getElementById('chkMinus').checked;
            const alertaJS = document.getElementById('alertaJS');

            // Comprobamos que al menos uno de los dos checkboxes esté marcado
            if (!chkMayus && !chkMinus) {
                e.preventDefault(); // Evita que se envíe el formulario a PHP
                alertaJS.textContent = 'Error: Debes seleccionar al menos una opción (Mayúsculas y/o Minúsculas).';
                alertaJS.classList.remove('d-none');
            } else {
                alertaJS.classList.add('d-none');
            }
        });
    </script>
</body>
</html>

<!--
VERSION SENCILLA Y MASA RESUMIDA
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 8A</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow-sm p-4">
            <h2 class="mb-4">Transformación de texto v.1</h2>

            <form id="formTexto" method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                <div class="mb-3">
                    <label for="cadena" class="form-label">Introduzca una cadena:</label>
                    <input type="text" class="form-control" id="cadena" name="cadena" required>
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="chkMayus" name="mayus">
                        <label class="form-check-label" for="chkMayus">En MAYÚSCULAS</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="chkMinus" name="minus">
                        <label class="form-check-label" for="chkMinus">En minúsculas</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary mb-3">Transformar texto</button>
            </form>

            <?php
            if (isset($_POST['cadena'])) {
                $cadena = trim($_POST['cadena']);

                if (isset($_POST['mayus'])) {
                    echo '<div class="alert alert-success">' . htmlspecialchars(mb_strtoupper($cadena, 'UTF-8')) . '</div>';
                }

                if (isset($_POST['minus'])) {
                    echo '<div class="alert alert-info">' . htmlspecialchars(mb_strtolower($cadena, 'UTF-8')) . '</div>';
                }
            }
            ?>
        </div>
    </div>

    <script>
        document.getElementById('formTexto').addEventListener('submit', function(e) {
            let mayus = document.getElementById('chkMayus').checked;
            let minus = document.getElementById('chkMinus').checked;

            if (!mayus && !minus) {
                alert("Error: marca al menos una opción.");
                e.preventDefault();
            }
        });
    </script>
</body>
</html>
-->