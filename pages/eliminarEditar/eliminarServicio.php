<?php 

$id = $_GET['id'];
include '../../config/conexion.php';
include '../funciones.php';
include '../boostrap.php';

$eliminar = eliminarServicio($conexion,$id);

if ($eliminar) {
    echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                    Servicio eliminado correctamente.
                    <a  class='btn-close' href='../dashboard.php'  aria-label='Cerrar'></a>
                </div>";
} else {
    echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                    Error al guardar en la base de datos.
                    <a  href='../dashboard.php' class='btn-close'  aria-label='Cerrar'></a>
                </div>";
}
exit;

?>
