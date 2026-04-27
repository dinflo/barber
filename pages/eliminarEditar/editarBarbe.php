<?php
    include '../../config/conexion.php';
    include '../funciones.php'; 

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $id        = $_POST['id_barbero'];
        $nombre    = $_POST['txtNombreBarbe'];
        $telefono  = $_POST['txtNumBarbe'];
        $email     = $_POST['txtEmailBarbe'];
        $horario   = $_POST['txtHorarioBarbe'];
        $dir       = $_POST['txtDirBarbe'];
        $facebook  = $_POST['txtFaceBarbe'];
        $instagram = $_POST['txtInstBarbe'];
        $estado    = $_POST['txtEstadoBarbe'];

        
        $imagen = null;
        if (!empty($_FILES['imagenBarbe']['name'])) {
            $imagen = time() . "_" . basename($_FILES['imagenBarbe']['name']);
            $ruta = "../imgBarberos/" . $imagen;

            if (!move_uploaded_file($_FILES['imagenBarbe']['tmp_name'], $ruta)) {
                echo "❌ Error al subir la imagen.";
                exit;
            }
        } else {
            
            $sql = $conexion->prepare("SELECT imagen FROM t_Barberos WHERE id_barbero=?");
            $sql->execute([$id]);
            $imagenActual = $sql->fetchColumn();
            $imagen = $imagenActual;
        }

        if (actualizarBarbero($conexion, $id, $nombre, $telefono, $email, $horario, $dir, $facebook, $instagram, $estado, $imagen)) {
            header("Location: ../dashboard.php?page=barberosPerfiles.php");
            exit;
        } else {
            echo "❌ Error al actualizar el barbero.";
        }
    } else {
        echo "Acceso no válido.";
}
?>