<?php 
    include './componentes/header.php';
    include './config/conexion.php';
    include './pages/funciones.php';
?>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/proyectofinal/style/index.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<body>
    
    <?php include 'componentes/header.php'; ?>

    <section class="home">
        <div class='intro-menu'>
            <h1>La mejor <strong class='palabra plabra-clave'>barbería cerca de ti</strong></h1> 
            <h2 class='palabra'>Corte, barba y estilo masculino profesional</h2>
            <p class='parafo-menu'>
                ¿Buscas un corte moderno o clásico? En nuestra barbería <br>
                contamos con barberos expertos que te brindan un look único.
            </p>
            <h3> <strong class='palabra'>Reserva tu horario online 24/7</strong> y vive la mejor experiencia en barbería. </h3>
            <br>
            <a href='#cortes' class='btn-reservar'>RESERVAR</a>
        </div>
    </section>

    <div class='texto-servicio'>
        <h1>Servicios de <strong class='kyword'>Cortes</strong></h1>
        <p>
            Ofrecemos cortes profesionales para hombres: <strong class='kyword'>fade, taper, clásicos, undercut</strong> y más. 
            También realizamos <strong class='kyword'>barba, cejas y tratamientos capilares</strong>. <br>
            Atención rápida y personalizada en <strong class='kyword'>Cusco</strong>. 
            <strong>Reserva online 24/7</strong>.
        </p>
    </div>

    <div class='contenedor-cortes' id="cortes" >
        <div class='carusel-cortes'>
            <?php 
                $cortes = listaCortes($conexion);
                foreach ($cortes as $value) {
            ?>
            <div class='card-cortes'>
                <img class='imgen-corte' src="/proyectofinal/pages/crud/imgCortes/<?= $value['imagen']; ?>" alt="Corte">
                <div class='card-cortes-des'>
                    <strong><?= $value['nombre']; ?></strong> 
                    <div class="precio">
                        <label>S/ <?= $value['precio']; ?></label> <br>
                        <a href='./reservarC.php?id=<?= $value['id_corte'];?>' >RESERVAR</a>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>

    <div class='slider'>
        <div class='slide-track'>
            <div class='slide'><p>Corte + lavado</p></div>
            <div class='slide'><p>Afeitado Profesional</p></div>
            <div class='slide'><p>Perfilado de barba</p></div>
            <div class='slide'><p>Tinte de cabello o barba</p></div>
            <div class='slide'><p>Tratamientos capilares</p></div>
            <div class='slide'><p>Corte + lavado</p></div>
            <div class='slide'><p>Afeitado Profesional</p></div>
            <div class='slide'><p>Perfilado de barba</p></div>
            <div class='slide'><p>Tinte de cabello o barba</p></div>
            <div class='slide'><p>Tratamientos capilares</p></div>
        </div>
    </div>
                
    

    <div class='texto-beneficios'>
        <h4>
            <strong>BENEFICIOS</strong> de elegir nuestra Barbería Profesional
            <hr>
        </h4>
    </div>

    <div class='contenedor-beneficio'>
        
        <div class='benefico-conten'>   
            <div class='beneficio-info'>
                <h3>Confianza y Seguridad</h3>
                <hr>
                <p>Saldrás con la seguridad de verte bien y causar una excelente impresión.</p>
            </div>
            <img class='beneficio-img' src="./src/assets/beneficio-atencion.jpg" alt="beneficio-confianza">
        </div>
        <div class='benefico-conten'>   
            <div class='beneficio-info'>
                <h3>Atención Profesional</h3>
                <hr>
                <p>Barberos capacitados en las últimas tendencias y técnicas de barbería.</p>
            </div>
            <img class='beneficio-img' src="./src/assets/beneficio-atencion-profecional.jpg" alt="beneficio-profesional">
        </div>
    </div>
    <div class='contenedor-beneficio'>
        
        <div class='benefico-conten'>   
            <div class='beneficio-info'>
                <h3>Relajación y Cuidado</h3>
                <hr>
                <p>No es solo un corte, es un momento para ti en un ambiente cómodo y relajante.</p>
            </div>
            <img class='beneficio-img' src="./src/assets/beneficio-ambiente-limpio.jpg" alt="beneficio-relajacion">
        </div>

        <div class='benefico-conten'>   
            <div class='beneficio-info'>
                <h3>Productos de Calidad</h3>
                <hr>
                <p>Usamos shampoos, aceites y cremas que cuidan tu piel y cabello.</p>
            </div>
            <img class='beneficio-img' src="./src/assets//beneficio-producto-calidad.jpg" alt="beneficio-productos">
        </div>
    </div>



    <?php include 'componentes/footer.php'; ?>
