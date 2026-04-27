<?php
    include 'boostrap.php';
?>
<link rel="stylesheet" href="style/menus.css">
<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Clientes con cuenta de usuario</h3>
        <!-- boton apar aagrei el modal -->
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
                    <th scope="col">Nombre</th>
                    <th scope="col">Telefono</th>
                    <th scope="col">Email</th>
                    <th scope="col">Fecha Nacimiento</th>
                    <th scope="col">Puntos</th>
                    <th scope="col" class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                include '../config/conexion.php';
                include 'funciones.php';
                $clientes = listarClientes($conexion);
                foreach($clientes as $cliente => $value){
                ?>
                <tr>
                    <th scope="row"><?= $value['id_cliente'];?></th>
                    <td><?= $value['usuario'];?></td>
                    <td><?= $value['nombre'];?></td>
                    <td><?= $value['telefono'];?></td>
                    <td><?= $value['email'];?></td>
                    <td><?= $value['fecha_nacimiento'];?></td>
                    <td><?= $value['puntos'];?></td>
                    <td class="text-center">
                        <a class="btn btn-sm btn-warning btnEditar" 
                            data-bs-toggle="modal" 
                            data-bs-target="#modalEditar"
                            data-id="<?= $value['id_cliente'];?>"
                            data-usuario="<?= $value['usuario'];?>"
                            data-nombre="<?= $value['nombre'];?>"
                            data-telefono="<?= $value['telefono'];?>"
                            data-email="<?= $value['email'];?>"
                            data-fecha="<?= $value['fecha_nacimiento'];?>"
                            data-puntos="<?= $value['puntos'];?>">
                            <i class="bi bi-pencil"></i>
                        </a>

                        <a class="btn btn-sm btn-danger" href="eliminarEditar/eliminarCliente.php?id=<?= $value['id_cliente'];?>">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php };?>
            </tbody>
        </table>
    </div>
</div>

    <!--modal para editar cliente-->
    <div class="modal fade" id="modalEditar" tabindex="-1" aria-labelledby="modalEditarLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="post" action="./eliminarEditar/editarCliente.php">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalEditarLabel">Editar Cliente</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <!-- ID del cliente -->
                        <input type="hidden" name="idCliente" id="idCliente">

                        <!-- ID del usuario relacionado -->
                        <input type="hidden" name="idUsuario" id="editIdUsuario">


                        <div class="mb-3">
                            <label for="editUsu" class="form-label">Nombre usuario</label>
                            <div class="input-group">
                                <input type="text" class="form-control" name="txtUsu" id="editUsu" readonly>
                                <input type="hidden" name="idUsuario" id="editIdUsuario">
                                <!-- boton para abrir usuarios -->
                                <button type="button" class="btn btn-primary" onclick="abrirUsuariosDesdeEditar()">
                                    Buscar
                                </button>


                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="txtPass" class="form-label">Nombre</label>
                            <input type="text" class="form-control" name="txtNombreC" id="txtPass">
                        </div>

                        <div class="mb-3">
                            <label for="txtRol" class="form-label">Teléfono</label>
                            <input type="number" class="form-control" name="txtTelC" id="txtRol">
                        </div>

                        <div class="mb-3">
                            <label for="txtEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" name="txtEmailC" id="txtEmail">
                        </div>

                        <div class="mb-3">
                            <label for="txtFecha" class="form-label">Fecha Nacimiento</label>
                            <input type="date" class="form-control" name="txtFechaNCliente" id="txtFecha">
                        </div>

                        <div class="mb-3">
                            <label for="txtPuntos" class="form-label">Puntos</label>
                            <input type="number" class="form-control" name="txtPuntos" id="txtPuntos">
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
            let id        = $(this).data("id");
            let usuario   = $(this).data("usuario");
            let nombre    = $(this).data("nombre");
            let telefono  = $(this).data("telefono");
            let email     = $(this).data("email");
            let fecha     = $(this).data("fecha");
            let puntos    = $(this).data("puntos");

            // Asignar los valores al modal
            $("#idUsuario").val(id);
            $("#txtUsu").val(usuario);
            $("#txtPass").val(nombre);
            $("#txtRol").val(telefono);
            $("#txtEmail").val(email);
            $("#txtFecha").val(fecha);
            $("#txtPuntos").val(puntos);
        });
            let origenModal = ""; // puede ser "agregar" o "editar"

        // Abrir usuarios desde agregar cliente
        function abrirUsuarios() {
            origenModal = "agregar";
            var modalAgregar = bootstrap.Modal.getInstance(document.getElementById('modalAgregar'));
            modalAgregar.hide();
            var modalUsuarios = new bootstrap.Modal(document.getElementById('modalUsuarios'));
            modalUsuarios.show();
        }

        // Abrir usuarios desde editar cliente
        function abrirUsuariosDesdeEditar() {
            origenModal = "editar";
            var modalEditar = bootstrap.Modal.getInstance(document.getElementById('modalEditar'));
            modalEditar.hide();
            var modalUsuarios = new bootstrap.Modal(document.getElementById('modalUsuarios'));
            modalUsuarios.show();
        }

        // Seleccionar usuario
        function seleccionarUsuario(idUsuario, usuario) {
            if (origenModal === "agregar") {
                document.getElementById("txtUsu").value = usuario;   // visible
                document.getElementById("idUsuario").value = idUsuario; // oculto

                var modalUsuarios = bootstrap.Modal.getInstance(document.getElementById('modalUsuarios'));
                modalUsuarios.hide();

                var modalAgregar = new bootstrap.Modal(document.getElementById('modalAgregar'));
                modalAgregar.show();
            } else if (origenModal === "editar") {
                document.getElementById("editUsu").value = usuario;   // visible
                document.getElementById("editIdUsuario").value = idUsuario; // oculto

                var modalUsuarios = bootstrap.Modal.getInstance(document.getElementById('modalUsuarios'));
                modalUsuarios.hide();

                var modalEditar = new bootstrap.Modal(document.getElementById('modalEditar'));
                modalEditar.show();
            }

            origenModal = ""; // reset
        }


    </script>



<!-- modal agregar -->
<div class="modal fade" id="modalAgregar" tabindex="-1" aria-labelledby="modalAgregarLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" action="./crud/agregarCliente.php">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalAgregarLabel">Agregar Cliente nuevo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="txtUsu" class="form-label">Nombre usuario</label>
                        <div class="input-group">
                            <!-- Nombre visible -->
                            <input type="text" class="form-control" name="txtUsu" id="txtUsu" readonly>
                            <!-- ID oculto -->
                            <input type="hidden" name="idUsuario" id="idUsuario">
                            <button type="button" class="btn btn-outline-primary" onclick="abrirUsuarios()">
                                Buscar
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="txtPass" class="form-label">Nombre</label>
                        <input type="text" class="fForm-control" name="txtNombreC" id="txtPass">
                    </div>
                    <div class="mb-3">
                        <label for="txtRol" class="form-label">Telefono</label>
                        <input type="number" class="form-control" name="txtTelC" id="txtRol">
                    </div>
                    <div class="mb-3">
                        <label for="txtEstado" class="form-label">Email</label>
                        <input type="email" class="form-control" name="txtEmailC" id="txtEstado">
                    </div>
                    <div class="mb-3">
                        <label for="txtEstado" class="form-label">Fecha Nacimiento</label>
                        <input type="date" class="form-control" name="txtFechaNCliente" id="txtEstado">
                    </div>
                    <div class="mb-3">
                        <label for="txtEstado" class="form-label">Puntos</label>
                        <input type="number" class="form-control" name="txtPuntos" id="txtEstado">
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

<!-- modal usaurios  -->
<div class="modal fade" id="modalUsuarios" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Seleccionar Usuario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- bucarr -->
                <input type="text" id="buscarUsuario" class="form-control mb-3" placeholder="Buscar usuario...">

                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Usuario</th>
                            <th>Rol</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody id="tablaUsuarios">
                        <?php 
                        $usuarios = listarUsuarios($conexion);
                        foreach ($usuarios as $u): ?>
                        <tr>
                            <td><?= $u['id_usuario'] ?></td>
                            <td><?= $u['usu'] ?></td>
                            <td><?= $u['rol'] ?></td>
                            <td>
                                <!-- pasamos id_usuario y nombre -->
                                <button type="button" class="btn btn-success btn-sm"
                                    onclick="seleccionarUsuario('<?= $u['id_usuario'] ?>','<?= $u['usu'] ?>')">
                                    Seleccionar
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    let abrirDesdeAgregar = false; // bandera para saber si modalUsuarios se abrió desde modalAgregar

    // Función para abrir modalUsuarios
    function abrirUsuarios() {
        abrirDesdeAgregar = true;
        var modalAgregar = bootstrap.Modal.getInstance(document.getElementById('modalAgregar'));
        modalAgregar.hide();
        var modalUsuarios = new bootstrap.Modal(document.getElementById('modalUsuarios'));
        modalUsuarios.show();
    }

    // Seleccionar usuario
    function seleccionarUsuario(idUsuario, usuario) {
        document.getElementById("txtUsu").value = usuario;   // visible
        document.getElementById("idUsuario").value = idUsuario; // oculto

        var modalUsuarios = bootstrap.Modal.getInstance(document.getElementById('modalUsuarios'));
        modalUsuarios.hide();

        var modalAgregar = new bootstrap.Modal(document.getElementById('modalAgregar'));
        modalAgregar.show();

        abrirDesdeAgregar = false;
    }

    // Búsqueda
    document.getElementById("buscarUsuario").addEventListener("keyup", function() {
        let filtro = this.value.toLowerCase();
        let filas = document.querySelectorAll("#tablaUsuarios tr");
        
        filas.forEach(fila => {
            let texto = fila.textContent.toLowerCase();
            fila.style.display = texto.includes(filtro) ? "" : "none";
        });
    });

    // Detectar cierre de modalUsuarios
    document.getElementById('modalUsuarios').addEventListener('hidden.bs.modal', function () {
        if (abrirDesdeAgregar) {
            var modalAgregar = new bootstrap.Modal(document.getElementById('modalAgregar'));
            modalAgregar.show();
            abrirDesdeAgregar = false;
        }
    });
</script>
