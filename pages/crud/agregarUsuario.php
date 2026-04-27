<?php 
include '../../config/conexion.php';;
include '../boostrap.php';
include '../funciones.php';
$nombreU = $_POST['txtUsu'] ?? null;
$passU = $_POST['txtPass'] ?? null;
$rolU = $_POST['txtRol'] ?? null;
$estadoU = $_POST['txtEstado'] ?? null;

if($_POST && $nombreU && $passU &&  $rolU && $estadoU){
    if(agregarUsuario($conexion,$nombreU, $passU, $rolU, $estadoU)){
        echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
        ✅ Servicio agregado correctamente.
        <button type='button' class='btn-close' onclick=\"window.location.href='../dashboard.php'\"></button>
        </div>";

    }else{
        echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
        ❌ Error al agregar el servicio.
        <button type='button' class='btn-close' onclick=\"window.location.href='../dashboard.php'\"></button>
        </div>";

    }
}

?>