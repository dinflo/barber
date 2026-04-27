<?php
    include './config/conexion.php';

    // recibir id_corte desde index.php
    $id_corte = $_GET['id'] ?? null;
    if (!$id_corte) {
        header("Location: index.php");
        exit;
    }

    $error = null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // crecupera datos del POST incluyendo id_corte oculto
        $id_corte = $_POST['id_corte'] ?? $id_corte;
        $nombre   = trim($_POST['txtNombreC'] ?? '');
        $telefono = trim($_POST['txtTelC'] ?? '');
        $email    = trim($_POST['txtEmailC'] ?? '');
        $naci     = $_POST['txtFechaNCliente'] ?? null;

        // validar simple
        if ($nombre === '' || $telefono === '' || $email === '' || $naci === '') {
            $error = "Completa todos los campos.";
        } else {
            try {
                $stmt = $conexion->prepare("
                    INSERT INTO t_clientes (nombre, telefono, email, fecha_nacimiento, puntos)
                    VALUES (?, ?, ?, ?, 0)
                ");
                $stmt->execute([$nombre, $telefono, $email, $naci]);

                // obtener id del cliente recien creado
                $id_cliente = $conexion->lastInsertId();

                // redirigir a guardarReserva pasando id_corte e id_cliente
                header("Location: guardarReserva.php?id_corte=" . urlencode($id_corte) . "&id_cliente=" . urlencode($id_cliente));
                exit;
            } catch (Exception $e) {
                $error = "Error al guardar cliente: " . $e->getMessage();
            }
        }
    }
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrar Cliente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
    <div class="container my-5">
        <h2 class="mb-4">Registrar Cliente Nuevo</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <!-- id_corte como hidden para mantenerlo -->
            <input type="hidden" name="id_corte" value="<?= htmlspecialchars($id_corte) ?>">

            <div class="mb-3">
                <label for="txtNombreC" class="form-label">Nombre</label>
                <input type="text" class="form-control" name="txtNombreC" id="txtNombreC" required>
            </div>

            <div class="mb-3">
                <label for="txtTelC" class="form-label">Teléfono</label>
                <input type="tel" class="form-control" name="txtTelC" id="txtTelC" required>
            </div>

            <div class="mb-3">
                <label for="txtEmailC" class="form-label">Email</label>
                <input type="email" class="form-control" name="txtEmailC" id="txtEmailC" required>
            </div>

            <div class="mb-3">
                <label for="txtFechaNCliente" class="form-label">Fecha de Nacimiento</label>
                <input type="date" class="form-control" name="txtFechaNCliente" id="txtFechaNCliente" required>
            </div>

            <div class="d-flex justify-content-end">
                <a href="index.php" class="btn btn-secondary me-2">Cancelar</a>
                <button type="submit" class="btn btn-primary">Siguiente</button>
            </div>
        </form>
    </div>
    </body>
</html>
