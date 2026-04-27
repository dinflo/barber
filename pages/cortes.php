<?php
    include 'boostrap.php';
?>
<link rel="stylesheet" href="style/menus.css">
<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Cortes</h3>
        <!-- Botón para abrir el modal de agregar -->
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAgregar">
            <i class="bi bi-person-plus"></i> Agregar Corte
        </button>
    </div>

    <!-- Tabla -->
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Nombre</th>
                    <th scope="col">Descripcion</th>
                    <th scope="col">Precio</th>
                    <th scope="col">Imagen</th>
                    <th scope="col">Fecha creacion</th>
                    <th scope="col" class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                include '../config/conexion.php';
                include 'funciones.php';
                $cortes =listaCortes($conexion);
                foreach($cortes as $corte=>$value){
                ?>
                <tr>
                    <th scope="row"><?=$value['id_corte']; ?></th>
                    <td><?=$value['nombre']; ?></td>
                    <td><?=$value['descripcion']; ?></td>
                    <td><?=$value['precio']; ?></td>
                    <td> <img src="/proyectofinal/pages/crud/imgCortes/<?= $value['imagen'] ;?>" 
                        alt="Foto" 
                        class="rounded-circle img-fluid"
                        style="width:60px; height:60px; object-fit:cover;">
                    </td>
                    <td><?=$value['fecha_creacion']; ?></td>
                    <td class="text-center">
                        <!--  editar -->
                        <a class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditar">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <!--  eliminar -->
                        <a class="btn btn-sm btn-danger" href="./eliminarEditar/eliminarCorte.php?id=<?= $value['id_corte'];?>">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php }?>
            </tbody>
        </table>
    </div>
</div>

<!-- modal agregar   -->
<div class="modal fade" id="modalAgregar" tabindex="-1" aria-labelledby="modalAgregarLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Agregamos action y corregimos enctype -->
            <form action="crud/agregarCorte.php" method="POST" enctype="multipart/form-data" id="formAgregarBarbero">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalAgregarLabel">Agregar Barbero</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" class="form-control" name="txtNombreCorte" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripcion</label>
                        <input type="text" class="form-control" name="txtDecripcion" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Precio</label>
                        <input type="number" class="form-control" name="txtPrecio" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Seleccionar Imagen</label>
                        <input type="file" class="form-control" name="iamgenCorte" accept="image/*" required>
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