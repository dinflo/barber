<!-- dashboard.php -->
<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="style/menus.css">
</head>
<body>

    <!-- Navbar Superior -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Mi Dashboard</a>
            <div class="collapse navbar-collapse justify-content-end">
                <ul class="navbar-nav mb-2 mb-lg-0">
                    <!-- Notificaciones -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="notiDropdown" role="button" data-bs-toggle="dropdown">
                            🔔 Notificaciones
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">No tienes nuevas notificaciones</a></li>
                        </ul>
                    </li>
                    <!-- Usuario -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            👤 Usuario
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Perfil</a></li>
                            <li><a class="dropdown-item" href="logout.php">Cerrar Sesión</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Contenedor -->
    <div class="container-fluid shadow-sm">
        <div class="row ">
            <!-- Sidebar -->
            <div class="col-2 bg-white vh-100 ">
                <ul class="nav flex-column mt-3 ">
                    <li class="nav-item dropdown">
                        <a class="nav-link load-page text-black-50 " href="#" data-page="usuarios.php"><i class="bi bi-people-fill"></i> Usuarios</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link load-page text-black-50" href="#" data-page="clientes.php">📦 Clientes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link load-page text-black-50" href="#" data-page="barberosPerfiles.php">💈 Barberos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link load-page text-black-50" href="#" data-page="servicios.php">💰 Servicios</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link load-page text-black-50" href="#" data-page="reservas.php">📅 Reservas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link load-page text-black-50" href="#" data-page="cortes.php">✂️ Cortes</a>
                    </li>
                    <!--
                    <li class="nav-item">
                        <a class="nav-link load-page text-black-50" href="#" data-page="promociones.php">🎁 </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link load-page text-black-50" href="#" data-page="pagos.php">💳 Pagos</a>
                    </li>-->
                </ul>
            </div>

            <!-- contenidosb dinámico -->
            <div class="col-10 p-4 bg-light" id="content">
                <?php include "inicio.php"; ?>
            </div>
        </div>
    </div>

    <script>
        // cargar paginas dinaminacmente con AJAX
        $(document).on("click", ".load-page", function(e){
            e.preventDefault();
            let page = $(this).data("page");

            $("#content").load(page, function(){
                var dropdownTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="dropdown"]'));
                dropdownTriggerList.map(function (dropdownTriggerEl) {
                    return new bootstrap.Dropdown(dropdownTriggerEl);
                });
            });
        });

    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
