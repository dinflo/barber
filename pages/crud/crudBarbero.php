<?php
include '../../config/conexion.php';
include '../funciones.php'; 
include '../boostrap.php'; 


// Variables del formulario
$nombreBarbe   = $_POST['txtNombreBarbe'] ?? null;
$telefonoBarbe = $_POST['txtNumBarbe'] ?? null;
$emailBarbe    = $_POST['txtEmailBarbe'] ?? null;
$horarioBarbe  = $_POST['txtHorarioBarbe'] ?? null;
$dirBarbe      = $_POST['txtDirBarbe'] ?? null;
$facebookBarbe = $_POST['txtFaceBarbe'] ?? null;
$instaBarbe    = $_POST['txtInstBarbe'] ?? null;
$estadoBarbe   = $_POST['txtEstadoBarbe'] ?? null;


$imagenBarbe = null;
if (isset($_FILES['imagenBarbe']) && $_FILES['imagenBarbe']['error'] == 0) {
    $directorio = __DIR__ . "/imgBarberos/";
    if (!is_dir($directorio)) {
        mkdir($directorio, 0777, true);
    }

    $extension = pathinfo($_FILES['imagenBarbe']['name'], PATHINFO_EXTENSION);
    $nombreArchivo = "barbero-" . preg_replace('/[^A-Za-z0-9\-]/', '', $nombreBarbe) . "." . $extension;
    $rutaDestino = $directorio . $nombreArchivo;

    if (move_uploaded_file($_FILES['imagenBarbe']['tmp_name'], $rutaDestino)) {
        $imagenBarbe = $nombreArchivo;
    } else {
        echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                Error al subir la imagen.
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Cerrar'></button>
                </div>";
        }
    }

    if ($nombreBarbe && $telefonoBarbe && $emailBarbe && $horarioBarbe && $dirBarbe && $estadoBarbe && $imagenBarbe) {
        if (agregarBarbero($conexion, $nombreBarbe, $telefonoBarbe, $emailBarbe, $horarioBarbe, $dirBarbe, $facebookBarbe, $instaBarbe, $estadoBarbe, $imagenBarbe)) {
            echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                    Barbero agregado correctamente.
                    <a  class='btn-close'  aria-label='Cerrar'></a>
                </div>";
        } else {
            echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                    Error al guardar en la base de datos.
                    <a  class='btn-close'  aria-label='Cerrar'></a>
                </div>";
        }
    } else {
        echo "<div class='alert alert-warning alert-dismissible fade show' role='alert'>
                Faltan datos por llenar o subir imagen.
                <a  class='btn-close'  aria-label='Cerrar'></a>
            </div>";
    }
?>
