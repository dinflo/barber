<?php 
session_start();
require '../config/conexion.php';
require 'funciones.php';

$usu = $_POST['txtUsu'];
$pass = $_POST['txtPass'];

$datos = VerificarUsuario($conexion,$usu ,$pass);

if ($datos){
    $_SESSION['usuario'] = $datos['usu'];
    header("Location: dashboard.php");
}else{
    echo "Usuario o contraseña incorrecta. <a href='login.php'>Intertar de nuevo</a>";
}

?>