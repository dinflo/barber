<?php 
$id = $_GET['id'];
include '../../config/conexion.php';
include '../funciones.php';
$eliminar =eliminarBarbero($conexion,$id);
if($eliminar){
    header("Location: ../dashboard.php?page=barberosPerfiles.php");
}else{
    echo "Error al eliminar";
}

?>