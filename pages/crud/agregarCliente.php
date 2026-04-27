<?php
include '../../config/conexion.php';
include '../funciones.php';
include '../boostrap.php';

$idU       = $_POST['idUsuario']       ?? null;
$nombreC   = $_POST['txtNombreC']      ?? null;
$telefonoC = $_POST['txtTelC']         ?? null;
$emailC    = $_POST['txtEmailC']       ?? null;
$naciC     = $_POST['txtFechaNCliente']?? null;
$puntsC    = $_POST['txtPuntos']       ?? null; 

if ($_POST && $idU && $nombreC && $telefonoC && $emailC && $naciC) {
    if (agregarCliente($conexion, $idU, $nombreC, $telefonoC, $emailC, $naciC, $puntsC)) {
        header("Location: ../dashboard.php?page=clientes&msg=ok");
        exit;
    } else {
        header("Location: ../dashboard.php?page=clientes&msg=error");
        exit;
    }
} else {
    header("Location: ../dashboard.php?page=clientes&msg=campos_vacios");
    exit;
}
?>
