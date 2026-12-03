<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 6 Listado Personas - Pablo González</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <?php
    // Array multidimensional simulando datos generados con Mockaroo
    $personas = [
        [
            "id" => 1,
            "nombre" => "Lucía",
            "apellido" => "Mendoza Rivas",
            "email" => "lmendoza0@elpais.com",
            "telefono" => "+34 612 345 678",
            "ciudad" => "Málaga",
            "departamento" => "Desarrollo",
            "activo" => true
        ],
        [
            "id" => 2,
            "nombre" => "Carlos",
            "apellido" => "Navarro Soto",
            "email" => "cnavarro1@telegraph.co.uk",
            "telefono" => "+34 654 987 321",
            "ciudad" => "Sevilla",
            "departamento" => "Sistemas",
            "activo" => true
        ],
        [
            "id" => 3,
            "nombre" => "Elena",
            "apellido" => "Garrido Ortiz",
            "email" => "egarrido2@github.io",
            "telefono" => "+34 689 112 233",
            "ciudad" => "Granada",
            "departamento" => "Diseño UX",
            "activo" => false
        ],
        [
            "id" => 4,
            "nombre" => "Javier",
            "apellido" => "Paredes Luna",
            "email" => "jparedes3@mozilla.org",
            "telefono" => "+34 600 445 566",
            "ciudad" => "Córdoba",
            "departamento" => "Ciberseguridad",
            "activo" => true
        ],
        [
            "id" => 5,
            "nombre" => "Sofía",
            "apellido" => "Beltrán Cruz",
            "email" => "sbeltran4@apache.org",
            "telefono" => "+34 677 889 900",
            "ciudad" => "Cádiz",
            "departamento" => "Bases de Datos",
            "activo" => false
        ],
        [
            "id" => 6,
            "nombre" => "Alejandro",
            "apellido" => "Vega Morales",
            "email" => "avega5@harvard.edu",
            "telefono" => "+34 633 221 144",
            "ciudad" => "Torremolinos",
            "departamento" => "Desarrollo",
            "activo" => true
        ]
    ];
    ?>

    <div class="container my-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <div>
                <h1 class="h3 fw-bold mb-0">Directorio de Personas</h1>
                <small class="text-muted">Datos simulados estilo Mockaroo renderizados en PHP</small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary fs-6">Total: <?= count($personas) ?> registros</span>
                <a href="index.html" class="btn btn-outline-dark btn-sm">Volver al índice</a>
            </div>
        </div>

        <!-- Estilo elegido tras experimentar: Cabecera oscura + filas limpias con hover -->
        <div class="card shadow border-0 rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col" class="ps-4">#ID</th>
                            <th scope="col">Nombre Completo</th>
                            <th scope="col">Correo Electrónico</th>
                            <th scope="col">Teléfono</th>
                            <th scope="col">Ciudad</th>
                            <th scope="col">Departamento</th>
                            <th scope="col" class="text-center">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($personas as $persona): ?>
                            <tr>
                                <td class="ps-4 fw-bold text-muted"><?= $persona['id'] ?></td>
                                <td class="fw-semibold">
                                    <?= $persona['nombre'] . ' ' . $persona['apellido'] ?>
                                </td>
                                <td>
                                    <a href="mailto:<?= $persona['email'] ?>" class="text-decoration-none">
                                        <?= $persona['email'] ?>
                                    </a>
                                </td>
                                <td class="text-nowrap"><?= $persona['telefono'] ?></td>
                                <td><?= $persona['ciudad'] ?></td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle">
                                        <?= $persona['departamento'] ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <?php if ($persona['activo']): ?>
                                        <span class="badge rounded-pill text-bg-success">Activo</span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill text-bg-danger">Baja</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>