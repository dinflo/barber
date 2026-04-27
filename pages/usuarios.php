<?php
    include 'boostrap.php';
?>
<link rel="stylesheet" href="style/menus.css">
<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Usuarios</h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAgregar">
            <i class="bi bi-person-plus"></i> Agregar Usuario
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Usuario</th>
                    <th scope="col">Contraseña</th>
                    <th scope="col">Rol</th>
                    <th scope="col">Estado</th>
                    <th scope="col" class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    include '../config/conexion.php';
                    include 'funciones.php';
                    $usuarios = listarUsuarios($conexion);
                    foreach($usuarios  as $usuario => $value){
                ?>
                <tr>
                    <th scope="row"><?= $value['id_usuario'];?></th>
                    <td><?= $value['usu'];?></td>
                    <td><?= $value['pass'];?></td>
                    <td><?= $value['rol'];?></td>
                    <td><?= $value['estado'];?></td>
                    <td class="text-center">
                        <a class="btn btn-sm btn-warning btnEditar" 
                            data-bs-toggle="modal" 
                            data-bs-target="#modalEditar"
                            data-id="<?= $value['id_usuario'];?>"
                            data-nombre="<?= $value['usu'];?>"
                            data-descripcion="<?= $value['pass'];?>"
                            data-precio="<?= $value['rol'];?>"
                            data-duracion="<?= $value['estado'];?>">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a class="btn btn-sm btn-danger" href="eliminarEditar/eliminarUsu.php?id=<?= $value['id_usuario'];?>">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php }?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalAgregar" tabindex="-1" aria-labelledby="modalAgregarLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <form method="post" action="crud/agregarUsuario.php">
            <div class="modal-header">
            <h5 class="modal-title" id="modalAgregarLabel">Agregar Usuario</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="txtUsu" class="form-label">Nombre usuario</label>
                    <input type="text" class="form-control" name="txtUsu" id="txtUsu">
                </div>
                <div class="mb-3">
                    <label for="txtPass" class="form-label">Contraseña</label>
                    <input type="password" class="form-control" name="txtPass" id="txtPass">
                </div>
                <div class="mb-3">
                    <label for="txtRol" class="form-label">Rol</label>
                    <input type="password" class="form-control" name="txtRol" id="txtRol">
                </div>
                <div class="mb-3">
                    <label for="txtEstado" class="form-label">Estado</label>
                    <input type="text" class="form-control" name="txtEstado" id="txtEstado">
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
                <form method="post" action="crud/editarUsuario.php">
                    <div class="modal-header">
                    <h5 class="modal-title" id="modalEditarLabel">Editar Usuario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                    <input type="hidden" name="editId" id="editId">

                    <div class="mb-3">
                        <label for="editUsu" class="form-label">Nombre usuario</label>
                        <input type="text" class="form-control" name="editUsu" id="editUsu">
                    </div>
                    <div class="mb-3">
                        <label for="editPass" class="form-label">Contraseña</label>
                        <input type="text" class="form-control" name="editPass" id="editPass">
                    </div>
                    <div class="mb-3">
                        <label for="editRol" class="form-label">Rol</label>
                        <input type="text" class="form-control" name="editRol" id="editRol">
                    </div>
                    <div class="mb-3">
                        <label for="editEstado" class="form-label">Estado</label>
                        <input type="text" class="form-control" name="editEstado" id="editEstado">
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

<script>
    $(document).on("click", ".btnEditar", function () {
        let id       = $(this).data("id");
        let usuario  = $(this).data("nombre");
        let pass     = $(this).data("descripcion");
        let rol      = $(this).data("precio");
        let estado   = $(this).data("duracion");

        // Asignar los valores al modal
        $("#editId").val(id);
        $("#editUsu").val(usuario);
        $("#editPass").val(pass);
        $("#editRol").val(rol);
        $("#editEstado").val(estado);
    });
</script>