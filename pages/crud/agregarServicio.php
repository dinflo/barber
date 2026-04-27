<?php
include '../../config/conexion.php';
include '../funciones.php';
include '../boostrap.php';

$nombreS= $_POST['txtNombreS'] ?? null;
$descripcionS= $_POST['txtDescripcionS']?? null;
$precioS = $_POST['txtPrecioS'] ?? null;
$duracionS = $_POST['txtDuracionS'] ?? null;

if($_POST && $nombreS&& $descripcionS && $precioS && $duracionS ){
    if(agregarServicio($conexion,$nombreS, $descripcionS , $precioS ,$duracionS)){
        echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                Servicio agregdo correctamente.
                <button typre='button' class='btnclose' data-bs-dismiss='alert' aria-label='Cerrar'></button>
                </div>";
        header("Location: ../dashboard.php?page=servicios");
        exit;
    }else{
        "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                Servicio agregdo correctamente.
                <button typre='button' class='btnclose' data-bs-dismiss='alert' aria-label='Cerrar'></button>
                </div>";
    }
}

?>