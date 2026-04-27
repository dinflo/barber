<?php 
//USUARIOS
function verificarUsuario($conexion, $nombre_usuario, $contrasena) {
    $sql = $conexion->prepare("SELECT * FROM t_Usuarios WHERE usu = ? AND pass = ?");
    $sql->execute([$nombre_usuario, $contrasena]);
    return $sql->fetch(PDO::FETCH_ASSOC);
}
function listarUsuarios($conexion){
    $sql = $conexion->prepare("SELECT * FROM t_Usuarios");
    $sql->execute();
    return $sql->fetchAll(PDO::FETCH_ASSOC);
}

function listarSoloNombreUsuarios($conexion){
    $sql = $conexion->prepare("SELECT usu FROM tUsuarios");
    $sql->execute();
    return $sql->fetchAll(PDO::FETCH_ASSOC);
}

function agregarUsuario($conexion,$nombreU,$passU, $rolU, $estadoU ){
    try{
        $sql=$conexion->prepare("INSERT INTO t_usuarios (usu, pass,rol,estado) VALUES (?,?,?,?)");
        $sql->execute([$nombreU,$passU,$rolU, $estadoU]);
        return true;
    }catch(PDOException $ex ){
        echo "<div class= 'alert alert-danger'> ERROR AL INSERTAR USUARIO :".$ex->getMessage()."</div>";
        return false;
    }
}

function eliminarUsuario($conexion,$id){    
    $sql=$conexion->prepare("DELETE FROM  t_usuarios WHERE id_usuario=?");
    return $sql->execute([$id]);

}

function actualizarUsuario($conexion,$id,$nombreU,$passU,$rolU,$estadoU){
    $sql= $conexion->prepare("UPDATE t_usuarios SET usu=?, pass=?, rol=?, estado=? WHERE id_usuario=?");
    return $sql->execute([$nombreU,$passU,$rolU,$estadoU,$id]);
}

//BARBEROS

function listarBarberos($conexion){
    $sql = $conexion->prepare("SELECT * FROM t_Barberos ");
    $sql->execute();
    return $sql->fetchAll(PDO::FETCH_ASSOC);
}

function agregarBarbero($conexion,$nombreBarbe, $telefonoBarbe, $emailBarbe, $horarioBarbe, $dirBarbe, $facebookBarbe, $instaBarbe, $estadoBarbe, $imagenBarbe){
    try {
        $sql = $conexion->prepare("INSERT INTO t_Barberos 
            (nombre, telefono, email, horario, d_actual_trabajo, facebook, instagram, estado, imagen) 
            VALUES (?,?,?,?,?,?,?,?,?)");

        $sql->execute([$nombreBarbe, $telefonoBarbe, $emailBarbe, $horarioBarbe, $dirBarbe, $facebookBarbe, $instaBarbe, $estadoBarbe, $imagenBarbe]);
        return true;
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error en SQL: " . $e->getMessage() . "</div>";
        return false;
    }
}

function actualizarBarbero($conexion,$id,$nombreBarbe, $telefonoBarbe, $emailBarbe, $horarioBarbe, $dirBarbe, $facebookBarbe, $instaBarbe, $estadoBarbe, $imagenBarbe){
    $sql = $conexion->prepare("UPDATE t_Barberos 
        SET nombre=?, telefono=?, email=?, horario=?, d_actual_trabajo=?, facebook=?, instagram=?, estado=?, imagen=? 
        WHERE id_barbero=?");
    return $sql->execute([$nombreBarbe, $telefonoBarbe, $emailBarbe, $horarioBarbe, $dirBarbe, $facebookBarbe, $instaBarbe, $estadoBarbe, $imagenBarbe, $id]);
}
function eliminarBarbero($conexion, $id){
    $sql = $conexion->prepare("DELETE FROM t_Barberos WHERE id_barbero=?");
    return $sql->execute([$id]);
}
//SERVICIOS
function listarServicio($conexion){
    $sql =$conexion->prepare("SELECT * FROM t_servicios");
    $sql->execute();
    return $sql->fetchAll(PDO::FETCH_ASSOC);
}

function agregarServicio($conexion,$nombreS,$descripcionS, $presioS, $duracionS){
    try{
        $sql=$conexion->prepare("INSERT INTO t_servicios (nom_servicio,descripcion, precio, duracion) VALUES (?,?,?,?)");
        $sql->execute([$nombreS,$descripcionS,$presioS,$duracionS]);
        return true;
    }catch(Exception $ex){
        echo "<div class= 'alert alert-danger'> ERROR AL INSERTAR SEVICIO :".$ex->getMessage()."</div>";
        return false;
    }
}

function actuaLisarServicio($conexion,$id,$nombreS,$descripcionS, $precioS, $duracionS){
    $sql= $conexion->prepare("UPDATE t_servicios SET nom_servicio=?, descripcion=?, precio=?, duracion=? WHERE id_servicio=? ");
    return $sql->execute([$nombreS, $descripcionS,$precioS,$duracionS,$id]);
}

function eliminarServicio($conexion,$id){
    $sql=$conexion->prepare("DELETE FROM t_servicios WHERE  id_servicio=?");
    return $sql->execute([$id]);
}


//CLIENTES 
function agregarCliente($conexion,$idUsuario,$nombreC,$telefonoC,$emailC,$fechaNacC,$puntosC){
    try {
        $sql = $conexion->prepare("
            INSERT INTO t_clientes (id_usuario,nombre,telefono,email,fecha_nacimiento,puntos) 
            VALUES (?,?,?,?,?,?)
        ");
        return $sql->execute([$idUsuario,$nombreC,$telefonoC,$emailC,$fechaNacC,$puntosC]);
    } catch(Exception $ex) {
        echo "Error: ".$ex->getMessage();
        return false;
    }
}



function listaClientes($conexion){
    $sql =$conexion->prepare("SELECT * FROM t_clientes");
    $sql->execute();
    return $sql->fetchAll(PDO::FETCH_ASSOC);
}

function listarClientes($conexion){
    $sql = $conexion->prepare("
        SELECT c.id_cliente,
                c.nombre,
                c.telefono,
                c.email,
                c.fecha_nacimiento,
                c.puntos,
                u.usu AS usuario
        FROM t_clientes c
        INNER JOIN t_usuarios u ON c.id_usuario = u.id_usuario
    ");
    $sql->execute();
    return $sql->fetchAll(PDO::FETCH_ASSOC);
}

function actualizarCliente($conexion, $idCliente, $idUsuario, $nombreC, $telefonoC, $emailC, $naciC, $puntsC) {
    try {
        $sql = $conexion->prepare("
            UPDATE t_clientes 
            SET id_usuario = ?, nombre = ?, telefono = ?, email = ?, fecha_nacimiento = ?, puntos = ? 
            WHERE id_cliente = ?
        ");
        return $sql->execute([$idUsuario, $nombreC, $telefonoC, $emailC, $naciC, $puntsC, $idCliente]);
    } catch (Exception $ex) {
        echo "<div class='alert alert-danger'>ERROR AL ACTUALIZAR CLIENTE: " . $ex->getMessage() . "</div>";
        return false;
    }
}


function eliminarCliente($conexion,$id){
    $sql=$conexion->prepare("DELETE FROM t_clientes WHERE id_clientes=?");
    return $sql->execute([$id]);
}


//COERTES

function listaCortes($conexion){
    $sql =$conexion->prepare("SELECT * FROM cortes");
    $sql->execute();
    return $sql->fetchAll(PDO::FETCH_ASSOC);
}

//CLIENTES 
function agregarCorte($conexion, $nombreCorte, $desCorte, $precioCorte, $imagenCorte, $fechaCreacion) {
    try {
        $sql = $conexion->prepare("
            INSERT INTO cortes (nombre, descripcion, precio, imagen, fecha_creacion) 
            VALUES (?, ?, ?, ?, ?)
        ");
        return $sql->execute([$nombreCorte, $desCorte, $precioCorte, $imagenCorte, $fechaCreacion]);
    } catch(Exception $ex) {
        echo " Error: ".$ex->getMessage();
        return false;
    }
}

function eliminarCorte($conexion,$id){
    $sql=$conexion->prepare("DELETE FROM cortes WHERE id_corte=?");
    return $sql->execute([$id]);
}




