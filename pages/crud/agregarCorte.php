<?php
include '../../config/conexion.php';
include '../funciones.php'; 
include '../boostrap.php'; 

date_default_timezone_set('America/Lima');


$nombreCorte    = $_POST['txtNombreCorte'] ?? null;
$descripcion    = $_POST['txtDecripcion'] ?? null;
$precio         = $_POST['txtPrecio'] ?? null;


$fecha_creacion = date('Y-m-d H:i:s');


$imagenCorte = null;
if (isset($_FILES['iamgenCorte']) && $_FILES['iamgenCorte']['error'] == 0) {
    $directorio = __DIR__ . "/imgCortes/";
    if (!is_dir($directorio)) {
        mkdir($directorio, 0777, true);
    }

    $extension = pathinfo($_FILES['iamgenCorte']['name'], PATHINFO_EXTENSION);
    
    $nombreArchivo = "corte-" . preg_replace('/[^A-Za-z0-9\-]/', '', $nombreCorte) . "." . $extension;
    $rutaDestino = $directorio . $nombreArchivo;

    if (move_uploaded_file($_FILES['iamgenCorte']['tmp_name'], $rutaDestino)) {
        $imagenCorte = $nombreArchivo;
    } else {
        echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                Error al subir la imagen.
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Cerrar'></button>
                </div>";
        exit;
    }
}


if ($nombreCorte && $descripcion && $precio && $imagenCorte) {
    if (agregarCorte($conexion, $nombreCorte, $descripcion, $precio, $imagenCorte, $fecha_creacion)) {
            echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                    Corte agregado correctamente.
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
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Cerrar'></button>
            </div>";
}


?>