<?php
include '../config/conexion.php';

$totalClientes = $conexion->query("SELECT COUNT(*) FROM t_clientes")->fetchColumn();
$totalCortes   = $conexion->query("SELECT COUNT(*) FROM cortes")->fetchColumn();
$totalReservas = $conexion->query("SELECT COUNT(*) FROM t_reservar")->fetchColumn();
?>
<!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    </head>
    <body>
    <div class="container my-5">

    <div class="text-center mb-5">
        <h1 class="fw-bold">Bienvenido al Panel de Administración</h1>
        <p class="text-muted">Aquí puedes gestionar clientes, cortes y reservas de la barbería.</p>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
            <i class="bi bi-people-fill display-4 text-primary"></i>
            <h5 class="card-title mt-3">Clientes</h5>
            <p class="card-text fs-4"><?= $totalClientes ?></p>
            </div>
        </div>
        </div>
        <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
            <i class="bi bi-scissors display-4 text-success"></i>
            <h5 class="card-title mt-3">Cortes</h5>
            <p class="card-text fs-4"><?= $totalCortes ?></p>
            </div>
        </div>
        </div>
        <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
            <i class="bi bi-calendar-check display-4 text-warning"></i>
            <h5 class="card-title mt-3">Reservas</h5>
            <p class="card-text fs-4"><?= $totalReservas ?></p>
            </div>
        </div>
        </div>
    </div>

    

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
