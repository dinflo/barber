<?php 
include '../../config/conexion.php';
include '../funciones.php';
include '../boostrap.php';

$id =$_POST['editId'] ?? null;
$nombreU= $_POST['editUsu'] ?? null;
$passU= $_POST['editPass'] ?? null;
$rolU = $_POST['editRol'] ?? null;
$estadoU = $_POST['editEstado'] ?? null;

if($_POST && $id && $nombreU && $passU && $rolU &&  $estadoU){
    if(actualizarUsuario($conexion,$id,$nombreU, $passU ,$rolU, $estadoU)){
        echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                    Usuario actualizado correctamente.
                    <a  class='btn-close' href='../dashboard.php'  aria-label='Cerrar'></a>
                </div>";
    }else{
        echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                    Error al actualizar usuario.
                    <a  href='../dashboard.php' class='btn-close'  aria-label='Cerrar'></a>
                </div>";
    }
}

?>