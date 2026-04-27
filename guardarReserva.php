<?php
include './config/conexion.php';

$id_corte   = $_GET['id_corte'] ?? null;
$id_cliente = $_GET['id_cliente'] ?? null;

if (!$id_corte || !$id_cliente) {
    die("Falta id_corte o id_cliente en la URL. Vuelve a iniciar desde la selección del corte.");
}

$stmt = $conexion->prepare("SELECT * FROM cortes WHERE id_corte = ?");
$stmt->execute([$id_corte]);
$corte = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt2 = $conexion->prepare("SELECT * FROM t_clientes WHERE id_cliente = ?");
$stmt2->execute([$id_cliente]);
$cliente = $stmt2->fetch(PDO::FETCH_ASSOC);

$error = null;
$ok = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fecha = $_POST['fecha_reserva'] ?? null;
    $hora  = $_POST['hora_reserva'] ?? null;
    $id_corte   = $_POST['id_corte'] ?? $id_corte;
    $id_cliente = $_POST['id_cliente'] ?? $id_cliente;

    if (!$fecha || !$hora) {
        $error = "Selecciona fecha y hora.";
    } else {
        try {
            $ins = $conexion->prepare("
                INSERT INTO t_reservar (id_cliente, id_corte, fecha_reserva, hora_reserva, estado)
                VALUES (?, ?, ?, ?, ?)
            ");
            $ins->execute([$id_cliente, $id_corte, $fecha, $hora, 'pendiente']);

            $id_reserva = $conexion->lastInsertId();
            $ok = "Reserva registrada correctamente. ID reserva: " . $id_reserva;
        } catch (Exception $e) {
            $error = "Error al guardar la reserva: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Confirmar Reserva</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <h2 class="mb-4">Confirmar Reserva</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($ok): ?>
        <div class="alert alert-success"><?= htmlspecialchars($ok) ?></div>
        <a href="index.php" class="btn btn-primary">Volver al inicio</a>
    <?php else: ?>

        <?php if ($corte): ?>
            <div class="card mb-4" style="width: 20rem;">
                <img src="/proyectofinal/pages/crud/imgCortes/<?= htmlspecialchars($corte['imagen']) ?>" class="card-img-top" alt="<?= htmlspecialchars($corte['nombre']) ?>">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($corte['nombre']) ?></h5>
                    <p class="card-text"><?= htmlspecialchars($corte['descripcion']) ?></p>
                    <p class="fw-bold">Precio: S/ <?= htmlspecialchars($corte['precio']) ?></p>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($cliente): ?>
            <div class="mb-3">
                <h5>Cliente</h5>
                <p><strong><?= htmlspecialchars($cliente['nombre']) ?></strong></p>
                <p><?= htmlspecialchars($cliente['telefono']) ?> — <?= htmlspecialchars($cliente['email']) ?></p>
            </div>
        <?php endif; ?>

        <form method="post" action="?id_corte=<?= urlencode($id_corte) ?>&id_cliente=<?= urlencode($id_cliente) ?>">
            <input type="hidden" name="id_corte" value="<?= htmlspecialchars($id_corte) ?>">
            <input type="hidden" name="id_cliente" value="<?= htmlspecialchars($id_cliente) ?>">

            <div class="mb-3">
                <label class="form-label">Fecha de la reserva</label>
                <input type="date" name="fecha_reserva" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Hora de la reserva</label>
                <input type="time" name="hora_reserva" class="form-control" required>
            </div>

            <div class="d-flex justify-content-end">
                <a href="reservarC.php?id=<?= urlencode($id_corte) ?>" class="btn btn-secondary me-2">Volver</a>
                <button type="submit" class="btn btn-success">Confirmar Reserva</button>
            </div>
        </form>
    <?php endif; ?>
</div>
</body>
</html>
