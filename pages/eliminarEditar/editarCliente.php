<?php
include '../../config/conexion.php';
include '../funciones.php';

$idCliente  = $_POST['idCliente'] ?? null;
$idUsuario  = $_POST['idUsuario'] ?? null;
$nombreC    = $_POST['txtNombreC'] ?? null;
$telefonoC  = $_POST['txtTelC'] ?? null;
$emailC     = $_POST['txtEmailC'] ?? null;
$naciC      = $_POST['txtFechaNCliente'] ?? null;
$puntsC     = $_POST['txtPuntos'] ?? null;

if ($idCliente && $idUsuario && $nombreC && $telefonoC && $emailC && $naciC && $puntsC) {
    if (actualizarCliente($conexion, $idCliente, $idUsuario, $nombreC, $telefonoC, $emailC, $naciC, $puntsC)) {
        header("Location: ../dashboard.php?page=clientes");
        exit;
    } else {
        echo "<div class='alert alert-danger'>No se pudo actualizar el cliente.</div>";
    }
} else {
    echo "<div class='alert alert-warning'>Faltan datos para actualizar.</div>";
}
?>
