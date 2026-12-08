<?php require_once __DIR__ . "/auth_guard.php"; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Arcade digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="arcade.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">🎮 GAMER PRO</a>
            <button 
                class="navbar-toggler" 
                type="button" 
                data-bs-toggle="collapse" 
                data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>
                
        <div class="collapse navbar-collapse" id="nav">
            <div class="navbar-nav ms-auto align-items-lg-center">
                <span class="user-greeting"><span class="user-avatar">👤</span><span><small>Bienvenido</small><strong><?php echo htmlspecialchars($_SESSION["usuario_nombre"] ?? "Usuario"); ?></strong></span></span>
                <a class="nav-link" href="logout.php">Cerrar sesión</a>
                <a class="nav-link" href="index.php">Inicio</a>
                <a class="nav-link" href="creacion_pagweb.php">CrazyGames</a>
                <a class="nav-link active" href="arcade digital.php">Arcade digital</a>
            </div>
        </div>
    </div>
</nav>

<header class="container text-center py-5">
    <span class="badge text-bg-success mb-3">MUNDO DIGITAL</span>
    <h1 class="display-4 fw-bold">Arcade digital</h1>
    <p class="lead">Una forma moderna de disfrutar experiencias de entretenimiento en línea.</p>
</header>

<main class="container pb-5">
    <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <img src="img/juego-espacial.jpg" class="img-fluid rounded-4 arcade-img" alt="Arcade digital">
            </div>
        <div class="col-lg-6">
            <section class="arcade-panel p-4">
                <h2>¿Qué es un arcade digital?</h2>
                <p>“Arcade Digital” puede referirse a distintas cosas según el contexto:
                    en México existe Arca Digital, una consultora de marketing digital 
                    que ayuda a negocios a atraer clientes en línea; también existe Arcade 
                    Software, una plataforma internacional para crear demos interactivos 
                    de productos; y por otro lado, Arcade Store es una tienda que vende 
                    golosinas y coleccionables.</p>
                    <a class="btn btn-outline-success" href="creacion_pagweb.php">Conocer CrazyGames</a>
            </section>
        </div>
    </div>
    
    <div class="arcade-panel p-3 mt-4">
        <img src="img/juegos-online-portada.jpg" class="img-fluid rounded-3 arcade-img-wide" alt="Juego de máquinas">
        <p class="mb-0 mt-3">El entretenimiento digital reúne diferentes formas de jugar y explorar 
            contenido mediante dispositivos electrónicos.</p>
    </div>
<section class="mt-5">
        <div class="text-center mb-4"><span class="section-kicker">EXPLORA Y JUEGA</span><h2>Elige una categoría</h2></div>
        <div class="row g-4">
            <div class="col-sm-6 col-lg-4"><a class="arcade-tile" href="https://www.crazygames.com/es/t/racing" target="_blank" rel="noopener"><img src="img/juego-carreras.jpg" alt="Carreras"><span>Carreras <b>↗</b></span></a></div>
            <div class="col-sm-6 col-lg-4"><a class="arcade-tile" href="https://www.crazygames.com/es/t/adventure" target="_blank" rel="noopener"><img src="img/juego-aventura.jpg" alt="Aventura"><span>Aventura <b>↗</b></span></a></div>
            <div class="col-sm-6 col-lg-4"><a class="arcade-tile" href="https://www.crazygames.com/es/t/skill" target="_blank" rel="noopener"><img src="img/juego-espacial.jpg" alt="Habilidad y desafíos"><span>Habilidad y desafíos <b>↗</b></span></a></div>
        </div>
    </section>
</main>

<footer class="text-center py-4">GAMER PRO · Arcade digital</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>