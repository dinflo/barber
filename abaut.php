
<?php 
    include './componentes/header.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sobre Nosotros - Barbería</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
  
</head>
<body>
  <style>
    .sobre-nosotros {
  min-height: 100vh; /* ocupa toda la altura de la pantalla */
  display: flex;
  align-items: center; /* centra verticalmente el contenido */
}
  </style>
<section class="section has-background-dark is-fullheight">
  <div class="container">
    <div class="columns is-vcentered">

      <div class="column is-5">
        <h2 class="title has-text-warning">Sobre Nosotros</h2>
        <p class="subtitle has-text-grey-lighter">
          En <span class="has-text-warning">Barbería Cusco</span> ofrecemos cortes modernos, clásicos y personalizados. 
          Nos especializamos en <strong>fade, taper, undercut</strong> y también en barba, cejas y tratamientos capilares.
        </p>
        <p class="has-text-white">
          Nuestro equipo está formado por profesionales con años de experiencia en el rubro, 
          brindando un servicio exclusivo en un ambiente cómodo y elegante.
        </p>
        <div class="mt-5">
          <a class="button is-warning is-rounded is-medium" href="/proyectofinal/index.php">
            Reserva 
          </a>
        </div>
      </div>

      <div class="column is-7">
        <div class="columns is-multiline">
          <div class="column is-7">
            <figure class="image is-4by3">
              <img src="https://i.pinimg.com/1200x/35/4a/17/354a17cd54547d2b1749ec1d2d325e86.jpg" class="is-rounded" alt="Barbero trabajando">
            </figure>
          </div>
          <div class="column is-6">
            <figure class="image is-4by3">
              <img src="https://i.pinimg.com/1200x/e2/ec/97/e2ec97cbc6e635576e8300369140b2c1.jpg" class="is-rounded" alt="Cliente con corte fade">
            </figure>
          </div>
        </div>
      </div>

    </div>
    <div class="column is-7">
    </div>
    <div class="column is-7">
    </div>
    <div class="column is-7">
    </div>
    <div class="column is-7">
    </div>
    
    <div class="column is-7">
    </div>
    <div class="column is-7">
    </div>
    <div class="column is-7">
    </div>
    <div class="column is-7">
    </div>
  </div>
</section>


</body>
</html>
