<?php 
    include '../componentes/header.php';
    include '../config/conexion.php'; // conexión a la BD
    include '../pages/funciones.php'; // donde está tu función agregarUsuario

    // Capturar datos del formulario
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $nombreU = $_POST['txtUserName'] ?? null;
        $passU   = $_POST['txtPassUser'] ?? null;

        if (!empty($nombreU) && !empty($passU)) {
            // por defecto le asignamos un rol y estado
            $rolU    = "usuario";   // puedes cambiarlo por "admin" si deseas
            $estadoU = "activo";

            // llamar a la función
            if (agregarUsuario($conexion, $nombreU, $passU, $rolU, $estadoU)) {
                header("Location: ./login.php");
            } else {
                echo "<div class='alert-danger'>No se pudo registrar el usuario</div>";
            }
        } else {
            echo "<div class='alert-warning'>Por favor completa todos los campos</div>";
        }
    }
?>
<link rel="stylesheet" href="style/componentes.css">

<div class="container-register">
    <div>
        <form action="" method="post" class="form-newUsu">
            <label for="">Nombre</label>
            <input type="text" name="txtUserName" id="">
            <label for="">Contraseña</label>
            <input type="password" name="txtPassUser" id="">
            <button class="boton-dorado" type="submit">Registrarse</button>
        </form>
    </div>
</div>
