<?php
    include 'boostrap.php';
?>
<link rel="stylesheet" href="style/menus.css">
<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Servicios</h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAgregar">
            <i class="bi bi-person-plus"></i> Agregar Servicio
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Nombre</th>
                    <th scope="col">Decripcion</th>
                    <th scope="col">Precio</th>
                    <th scope="col">Duracion</th>
                    <th scope="col" class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                include '../config/conexion.php';
                include 'funciones.php';
                $servicios =listarServicio($conexion);
                foreach ($servicios as $servicio => $value){
                ?>
                <tr>
                    <th scope="row"><?= $value['id_servicio']; ?></th>
                    <td><?= $value['nom_servicio']; ?></td>
                    <td><?= $value['descripcion']; ?></td>
                    <td><?= $value['precio']; ?></td>
                    <td><?= $value['duracion']; ?></td>
                    <td class="text-center">
                        <a class="btn btn-sm btn-warning btnEditar" 
                            data-bs-toggle="modal" 
                            data-bs-target="#modalEditar"
                            data-id="<?= $value['id_servicio'];?>"
                            data-nombre="<?= $value['nom_servicio'];?>"
                            data-descripcion="<?= $value['descripcion'];?>"
                            data-precio="<?= $value['precio'];?>"
                            data-duracion="<?= $value['duracion'];?>">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a class="btn btn-sm btn-danger" href="eliminarEditar/eliminarServicio.php?id=<?= $value['id_servicio'];?>">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalAgregar" tabindex="-1" aria-labelledby="modalAgregarLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <form method="post" action="./crud/agregarServicio.php">
            <div class="modal-header">
            <h5 class="modal-title" id="modalAgregarLabel">Servicio</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="txtUsu" class="form-label">Nombre</label>
                    <input type="text" class="form-control" name="txtNombreS" id="txtUsu">
                </div>
                <div class="mb-3">
                    <label for="txtUsu" class="form-label">Descripcion</label>
                    <input type="text" class="form-control" name="txtDescripcionS" id="txtUsu">
                </div>
                <div class="mb-3">
                    <label for="txtPass" class="form-label">precio</label>
                    <input type="number" class="form-control" name="txtPrecioS" id="txtPass">
                </div>
                <div class="mb-3">
                    <label for="txtRol" class="form-label">Duracion</label>
                    <input type="text" class="form-control" name="txtDuracionS" id="txtRol">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
        </div>
    </div>
    </div>

    <div class="modal fade" id="modalEditar" tabindex="-1" aria-labelledby="modalEditarLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="post" action="./eliminarEditar/editarServicio.php">
                    <div class="modal-header">
                    <h5 class="modal-title" id="modalEditarLabel">Editar Servicio</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                    <input type="hidden" name="id_servicio" id="editId">

                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" class="form-control" name="txtNombreS" id="editNombre">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <input type="text" class="form-control" name="txtDescripcionS" id="editDescripcion">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Precio</label>
                        <input type="number" class="form-control" name="txtPrecioS" id="editPrecio">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Duración</label>
                        <input type="text" class="form-control" name="txtDuracionS" id="editDuracion">
                    </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <?php if (isset($_GET['msg'])): ?>
        <div class="toast-container position-fixed top-0 end-0 p-3">
            <?php if ($_GET['msg'] === 'ok'): ?>
                <div class="toast align-items-center text-white bg-success border-0 show" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="d-flex">
                        <div class="toast-body">
                            Servicio actualizado correctamente.
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                    </div>
                </div>
            <?php elseif ($_GET['msg'] === 'error'): ?>
                <div class="toast align-items-center text-white bg-danger border-0 show" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="d-flex">
                        <div class="toast-body">
                            Error al actualizar el servicio.
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

</div>



<script>
    $(document).on("click", ".btnEditar", function () {
    let id          = $(this).data("id");
    let nombreS     = $(this).data("nombre");
    let descripcion = $(this).data("descripcion");
    let precio      = $(this).data("precio");
    let duracion    = $(this).data("duracion");

    // Llenamos los inputs del modal
    $("#editId").val(id);
    $("#editNombre").val(nombreS);
    $("#editDescripcion").val(descripcion);   
    $("#editPrecio").val(precio);
    $("#editDuracion").val(duracion);
});

</script>

