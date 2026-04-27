<?php 
$server='localhost';
$user='root';
$pass='';
$data='DBbarberia';

try{
    $conexion= new PDO("mysql:host={$server};dbname={$data};charset=utf8",$user, $pass);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}catch(PDOException $e){
    /*echo('ERROR EN LA CONEXION'). $e->getMessage();*/
}
?>