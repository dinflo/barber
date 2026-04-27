<?php
    include '../config/conexion.php';

    // Traer reservas con join
    $sql = "SELECT r.id_reserva, 
                c.nombre AS cliente_nombre, 
                co.nombre AS corte_nombre, 
                co.imagen AS corte_imagen, 
                r.fecha_reserva, 
                r.hora_reserva, 
                r.estado
            FROM t_reservar r
            INNER JOIN t_clientes c ON r.id_cliente = c.id_cliente
            INNER JOIN cortes co ON r.id_corte = co.id_corte
            ORDER BY r.fecha_reserva DESC, r.hora_reserva DESC";

    $stmt = $conexion->query($sql);
    $reservas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Listado de Reservas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    </head>
    <body>
    <div class="container my-5">
    <h2 class="mb-4">Listado de Reservas</h2>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
        <thead class="table-dark">
            <tr>
            <th scope="col">#</th>
            <th scope="col">Cliente</th>
            <th scope="col">Corte</th>
            <th scope="col">Fecha</th>
            <th scope="col">Hora</th>
            <th scope="col">Estado</th>
            <th scope="col" class="text-center">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($reservas): ?>
            <?php foreach ($reservas as $res): ?>
                <tr>
                <th scope="row"><?= htmlspecialchars($res['id_reserva']) ?></th>
                <td><?= htmlspecialchars($res['cliente_nombre']) ?></td>
                <td>
                    <div class="d-flex align-items-center">
                    <img src="/proyectofinal/pages/crud/imgCortes/<?= htmlspecialchars($res['corte_imagen']) ?>" 
                        alt="<?= htmlspecialchars($res['corte_nombre']) ?>" 
                        class="me-2 rounded" 
                        style="width:50px; height:50px; object-fit:cover;">
                    <span><?= htmlspecialchars($res['corte_nombre']) ?></span>
                    </div>
                </td>
                <td><?= htmlspecialchars($res['fecha_reserva']) ?></td>
                <td><?= htmlspecialchars($res['hora_reserva']) ?></td>
                <td>
                    <span class="badge <?= $res['estado']=='pendiente' ? 'bg-warning' : 'bg-success' ?>">
                    <?= htmlspecialchars(ucfirst($res['estado'])) ?>
                    </span>
                </td>
                <td class="text-center">
                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditar<?= $res['id_reserva'] ?>">
                    <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-sm btn-danger">
                    <i class="bi bi-trash"></i>
                    </button>
                </td>
                </tr>

                <div class="modal fade" id="modalEditar<?= $res['id_reserva'] ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Editar Reserva #<?= $res['id_reserva'] ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        Aquí puedes poner el formulario de edición (fecha, hora, estado, etc.)
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary">Guardar cambios</button>
                    </div>
                    </div>
                </div>
                </div>
            <?php endforeach; ?>
            <?php else: ?>
            <tr>
                <td colspan="7" class="text-center">No hay reservas registradas</td>
            </tr>
            <?php endif; ?>
        </tbody>
        </table>
    </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
