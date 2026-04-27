


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="style/componentes.css">

<div class="container-barberos">
    <?php 
    include '../componentes/header.php';
    ?>
    <div class='sliders'>
        <div class='slide-track'>
            <div class='slide'>
                <p>Corte + lavado</p>
            </div>
            <div class='slide'>
                <p>Afeitado Profecional</p>
            </div>
            <div class='slide'>
                <p>Perfilado de barba</p>
            </div>
            <div class='slide'>
                <p>Tinte de cabello o barba</p>
            </div>
            <div class='slide'>
                <p>Tratamientos capilares</p>
            </div>
            <div class='slide'>
                <p>Corte + lavado</p>
            </div>
            <div class='slide'>
                <p>Afeitado Profecional</p>
            </div>
            <div class='slide'>
                <p>Perfilado de barba</p>
            </div>
            <div class='slide'>
                <p>Tinte de cabello o barba</p>
            </div>
            <div class='slide'>
                <p>Tratamientos capilares</p>
            </div>
        </div>
    </div>
    
    <section class="seccion-barberos">
        <?php 
        
        include '../config/conexion.php';
        
        $obtener = "SELECT * FROM t_Barberos";
        $smt = $conexion->prepare($obtener);
        $smt->execute(); 
        $barberos = $smt->fetchAll(PDO::FETCH_ASSOC); 

        if(count($barberos) > 0):
        ?>
            <?php foreach($barberos as $fila): ?>
            <div class="conteiner-barbero">
                <div class="img-barbero">
                    <img class="img" src="../src/pruevas/prueva.jpeg" alt="imagen del barbero">
                </div>
                <div class="info-barbero">
                    <label>Nombre: <?= $fila['nombre']; ?></label>
                    <label>Telefono: <?= $fila['telefono']; ?></label>
                    <label>Email: <?= $fila['email']; ?></label>
                    <label>Horario: <?= $fila['horario']; ?></label>
                    <label>Dir. trabajo: <?= $fila['d_actual_trabajo']; ?></label>    
                </div>
                <div class="social-icons">
                    <a href="<?=$fila['facebook'];?>" target="_blank"><i class="fab fa-facebook"></i></a>
                    <a href="<?=$fila['instagram'];?>" target="_blank"><i class="fab fa-twitter"></i></a>
                    <a href="<?=$fila['instagram'];?>" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="https://wa.me/51987654321" target="_blank"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            <?php endforeach; ?>    
        <?php else: ?>
            <div class="alerta">
                No se encontraron Barberos disponibles
            </div>
        <?php endif; ?>
    </section>
    
</div>  