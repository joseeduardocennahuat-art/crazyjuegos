<?php require_once __DIR__ . "/auth_guard.php"; ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gamer Pro | Inicio</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="menu.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">🎮 GAMER PRO</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
  <div class="collapse navbar-collapse" id="nav">
    <div class="navbar-nav ms-auto align-items-lg-center">
                <span class="user-greeting"><span class="user-avatar">👤</span><span><small> Bienvenido </small><strong><?php echo htmlspecialchars($_SESSION["usuario_nombre"] ?? "Usuario"); ?></strong></span></span>
                <a class="nav-link" href="logout.php">Cerrar sesión</a>
                <a class="nav-link active" href="index.php">Inicio</a>
                <a class="nav-link" href="creacion_pagweb.php">CrazyGames</a>
                <a class="nav-link" href="arcade digital.php">Arcade digital</a>
                <a class="nav-link" href="listas.php">Curso web</a>
            </div>
  </div>
</div>
</nav>
<header class="hero-menu container text-center py-5">
  <span class="badge text-bg-info mb-3">TU ESPACIO GAMER</span>
  <h1 class="display-3 fw-bold">Bienvenidos al menú</h1>
  <p class="lead mx-auto">Explora juegos, descubre el mundo arcade y aprende lo básico del desarrollo web.</p>
  <a class="btn btn-neon btn-lg mt-3" href="creacion_pagweb.php">Iniciar viaje <span aria-hidden="true">→</span></a>
</header>
<main class="container pb-5">
  <div class="row g-4 justify-content-center">
    <div class="col-md-6">
      <div class="card gamer-card h-100">
        <img src="img/juego-aventura.jpg" class="card-img-top cover-img" alt="Bienvenida">
        <div class="card-body">
          <h2 class="h4">Zona de juegos</h2>
          <p>Entra a CrazyGames y encuentra opciones para pasar un buen rato.</p>
          <a href="creacion_pagweb.php" class="btn btn-outline-info">Explorar juegos</a>
        </div>
      </div>
    </div>
      <div class="col-md-6">
        <div class="card gamer-card h-100">
          <img src="img/juego-carreras.jpg" class="card-img-top cover-img" alt="Diversión">
          <div class="card-body">
            <h2 class="h4">Aprende y diviértete</h2>
            <p>Conoce las páginas y actividades que forman parte de este sitio.</p>
            <a href="listas.php" class="btn btn-outline-info">Ver curso web</a>
          </div>
        </div>
      </div>
</div>
</main>
<footer class="text-center py-4">GAMER PRO · Entretenimiento y aprendizaje</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>