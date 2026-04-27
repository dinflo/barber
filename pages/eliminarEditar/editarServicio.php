<?php 
include '../../config/conexion.php';
include '../funciones.php';
include '../boostrap.php';

$id =$_POST['id_servicio'] ?? null;
$nombrS= $_POST['txtNombreS'] ?? null;
$descripcionS= $_POST['txtDescripcionS'] ?? null;
$precioS = $_POST['txtPrecioS'] ?? null;
$duracionS = $_POST['txtDuracionS'] ?? null;

if($_POST && $id && $nombrS && $descripcionS && $precioS &&  $duracionS){
    if(actuaLisarServicio($conexion,$id,$nombrS, $descripcionS ,$precioS, $duracionS)){
        header("Location: ../dashboard.php");
        exit;
    }else{
        header("Location: ../dashboard.php");
        exit;
    }
}

?>