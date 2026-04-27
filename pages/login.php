<?php 
    include '../componentes/header.php';
?>
<link rel="stylesheet" href="style/componentes.css">

<div class="container-login">
    <div>
        <form class='form-usu' method="post" action="procesarLogin.php" >
            <h4>Inicia sesion</h4>
            <label>Usuario</label>
            <input type="text" name="txtUsu" id="txtUsu">
            <label>Contraseña</label>
            <input type="password" name="txtPass" id="txtPass">
            <button class="boton-dorado">Iniciar</button>
        </form>
    </div>

</div>