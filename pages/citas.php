<?php
    include 'boostrap.php';
?>
<link rel="stylesheet" href="style/menus.css">
<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Usuarios</h3>
        <!-- boton para abrir el modeal de agregar -->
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
                <tr>
                    <th scope="row">1</th>
                    <td>Mark</td>
                    <td>Otto</td>
                    <td>Admin</td>
                    <td>Activo</td>
                    <td class="text-center">
                        <!-- boton editar -->
                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditar">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <!-- boton eliminar-->
                        <button class="btn btn-sm btn-danger">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- modal agregar-->
<div class="modal fade" id="modalAgregar" tabindex="-1" aria-labelledby="modalAgregarLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <form method="post" action="">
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
                    <input type="text" class="form-control" name="txtRol" id="txtRol">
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

    <!-- modal editar -->
    <div class="modal fade" id="modalEditar" tabindex="-1" aria-labelledby="modalEditarLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <form method="post" action="">
            <div class="modal-header">
            <h5 class="modal-title" id="modalEditarLabel">Editar Usuario</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="editUsu" class="form-label">Nombre usuario</label>
                    <input type="text" class="form-control" name="editUsu" id="editUsu" value="Mark">
                </div>
                <div class="mb-3">
                    <label for="editPass" class="form-label">Contraseña</label>
                    <input type="password" class="form-control" name="editPass" id="editPass" value="Otto">
                </div>
                <div class="mb-3">
                    <label for="editRol" class="form-label">Rol</label>
                    <input type="text" class="form-control" name="editRol" id="editRol" value="Admin">
                </div>
                <div class="mb-3">
                    <label for="editEstado" class="form-label">Estado</label>
                    <input type="text" class="form-control" name="editEstado" id="editEstado" value="Activo">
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