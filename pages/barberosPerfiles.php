<?php
    include 'boostrap.php';
    session_start();

?>
<link rel="stylesheet" href="style/menus.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Barberos</h3>
        <!-- boton para abrir el modal de agregar -->
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAgregar">
            <i class="bi bi-person-plus"></i> Agregar Usuario
        </button>
    </div>


    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Nombre</th>
                    <th scope="col">Telefono</th>
                    <th scope="col">Email</th>
                    <th scope="col">Horario</th>
                    <th scope="col">Trabajo Actual</th>
                    <th scope="col">Facebook</th>
                    <th scope="col">Instagram</th>
                    <th scope="col">Estado</th>
                    <th scope="col">Imagen</th>
                    <th scope="col" class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                include 'funciones.php';
                include '../config/conexion.php';
                $barberos = listarBarberos($conexion);
                foreach($barberos as $barberos => $value){
                ?>
                <tr>
                    <th scope="row"><?= $value['id_barbero'] ;?></th>
                    <td><?= $value['nombre'] ;?></td>
                    <td><?= $value['telefono'] ;?></td>
                    <td><?= $value['email'] ;?></td>
                    <td><?= $value['horario'] ;?></td>
                    <td><?= $value['d_actual_trabajo'] ;?></td>
                    <td><a class="text text-primary" target="_blank" 
                    rel="noopener noreferrer" href="<?= $value['facebook'] ;?>"><i class="bi bi-facebook"></i></a></td>
                    <td><a class="text-primary" target="_blank" 
                    rel="noopener noreferrer" href="<?= $value['instagram'] ;?>"><i class="bi bi-instagram"></i></a></td>
                    <td><?= $value['estado'] ;?></td>
                    <td> <img src="/proyectofinal/pages/crud/imgBarberos/<?= $value['imagen'] ;?>" 
                        alt="Foto" 
                        class="rounded-circle img-fluid"
                        style="width:60px; height:60px; object-fit:cover;">
                    </td>
                    <td class="text-center">
                        <!-- boton editarr -->
                        <a class="btn btn-sm btn-warning btnEditar" 
                            data-bs-toggle="modal" 
                            data-bs-target="#modalEditar"
                            data-id="<?= $value['id_barbero'];?>"
                            data-nombre="<?= $value['nombre'];?>"
                            data-telefono="<?= $value['telefono'];?>"
                            data-email="<?= $value['email'];?>"
                            data-horario="<?= $value['horario'];?>"
                            data-dir="<?= $value['d_actual_trabajo'];?>"
                            data-facebook="<?= $value['facebook'];?>"
                            data-instagram="<?= $value['instagram'];?>"
                            data-estado="<?= $value['estado'];?>"
                            data-imagen="<?= $value['imagen'];?>">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <!-- botonn elimnar-->
                        <a class="btn btn-sm btn-danger" href="eliminarEditar/eliminarBarbe.php?id=<?= $value['id_barbero'];?>">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php };?>
            </tbody>

        </table>
    </div>
</div>

<!-- Modal Agregar -->
<div class="modal fade" id="modalAgregar" tabindex="-1" aria-labelledby="modalAgregarLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Agregamos action y corregimos enctype -->
            <form action="crud/crudBarbero.php" method="POST" enctype="multipart/form-data" id="formAgregarBarbero">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalAgregarLabel">Agregar Barbero</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" class="form-control" name="txtNombreBarbe" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Teléfono</label>
                        <input type="number" class="form-control" name="txtNumBarbe" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="txtEmailBarbe" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Horario</label>
                        <input type="text" class="form-control" name="txtHorarioBarbe" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Dirección de trabajo actual</label>
                        <input type="text" class="form-control" name="txtDirBarbe" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="bi bi-facebook"></i> URL Facebook</label>
                        <input type="text" class="form-control" name="txtFaceBarbe">
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="bi bi-instagram"></i> URL Instagram</label>
                        <input type="text" class="form-control" name="txtInstBarbe">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Estado</label>
                        <input type="text" class="form-control" name="txtEstadoBarbe">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Seleccionar Imagen</label>
                        <input type="file" class="form-control" name="imagenBarbe" accept="image/*" required>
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

    <!-- Modal Editar -->
    <!-- Modal Editar -->
    <div class="modal fade" id="modalEditar" tabindex="-1" aria-labelledby="modalEditarLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <!-- Enviamos al archivo que hará el update -->
                <form method="post" action="./eliminarEditar/editarBarbe.php" enctype="multipart/form-data">
                    
                    <!-- ID oculto -->
                    <input type="hidden" name="id_barbero" id="editId">

                    <div class="modal-header">
                        <h5 class="modal-title" id="modalEditarLabel">Editar Barbero</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nombre</label>
                            <input type="text" class="form-control" name="txtNombreBarbe" id="editNombre" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Teléfono</label>
                            <input type="number" class="form-control" name="txtNumBarbe" id="editTelefono" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="txtEmailBarbe" id="editEmail" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Horario</label>
                            <input type="text" class="form-control" name="txtHorarioBarbe" id="editHorario" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Dirección de trabajo actual</label>
                            <input type="text" class="form-control" name="txtDirBarbe" id="editDir" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><i class="bi bi-facebook"></i> URL Facebook</label>
                            <input type="text" class="form-control" name="txtFaceBarbe" id="editFacebook">
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><i class="bi bi-instagram"></i> URL Instagram</label>
                            <input type="text" class="form-control" name="txtInstBarbe" id="editInstagram">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Estado</label>
                            <input type="text" class="form-control" name="txtEstadoBarbe" id="editEstado">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Imagen</label>
                            <input type="file" class="form-control" name="imagenBarbe" accept="image/*">
                            <br>
                            <img id="previewImg" src="" width="80" class="rounded-circle border">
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

</div>
<script>
    $(document).on("click", ".btnEditar", function () {
        let id        = $(this).data("id");
        let nombre    = $(this).data("nombre");
        let telefono  = $(this).data("telefono");
        let email     = $(this).data("email");
        let horario   = $(this).data("horario");
        let dir       = $(this).data("dir");
        let facebook  = $(this).data("facebook");
        let instagram = $(this).data("instagram");
        let estado    = $(this).data("estado");
        let imagen    = $(this).data("imagen");

        // Llenamos los inputs del modal
        $("#editId").val(id);
        $("#editNombre").val(nombre);
        $("#editTelefono").val(telefono);   
        $("#editEmail").val(email);
        $("#editHorario").val(horario);
        $("#editDir").val(dir);
        $("#editFacebook").val(facebook);
        $("#editInstagram").val(instagram);
        $("#editEstado").val(estado);

        // Imagen de preview
        $("#previewImg").attr("src", "/proyectofinal/pages/crud/imgBarberos/" + imagen);
    });
</script>



