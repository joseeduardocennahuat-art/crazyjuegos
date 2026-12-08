<?php
require_once __DIR__ . "/auth_guard.php";
require_once __DIR__ . "/db.php";

// Tabla de comentarios: se crea automáticamente si todavía no existe.
$conexion->query("CREATE TABLE IF NOT EXISTS comentarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NOT NULL,
    comentario VARCHAR(600) NOT NULL,
    fecha TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX (fecha),
    CONSTRAINT fk_comentarios_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

if (empty($_SESSION["csrf_comentarios"])) {
    $_SESSION["csrf_comentarios"] = bin2hex(random_bytes(32));
}
$mensajeComentario = "";
$tipoMensaje = "success";
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["enviar_comentario"])) {
    $comentario = trim($_POST["comentario"] ?? "");
    $token = $_POST["csrf_token"] ?? "";
    if (!hash_equals($_SESSION["csrf_comentarios"], $token)) {
        $mensajeComentario = "La sesión del formulario venció. Recarga la página e inténtalo otra vez.";
        $tipoMensaje = "danger";
    } elseif ($comentario === "" || mb_strlen($comentario) > 600) {
        $mensajeComentario = "Escribe un comentario de entre 1 y 600 caracteres.";
        $tipoMensaje = "danger";
    } else {
        $stmt = $conexion->prepare("INSERT INTO comentarios (usuario_id, comentario) VALUES (?, ?)");
        $usuarioId = (int)$_SESSION["usuario_id"];
        $stmt->bind_param("is", $usuarioId, $comentario);
        if ($stmt->execute()) {
            header("Location: creacion_pagweb.php#comentarios");
            exit;
        }
        $mensajeComentario = "No se pudo guardar tu comentario. Intenta nuevamente.";
        $tipoMensaje = "danger";
        $stmt->close();
    }
}

$comentarios = $conexion->query("SELECT c.comentario, c.fecha, u.nombre FROM comentarios c INNER JOIN usuarios u ON u.id = c.usuario_id ORDER BY c.fecha DESC LIMIT 30");

$juegosExtra = [
    ["name" => 'Fighter Aircraft Pilot', "description" => 'Aprende a conducir un avion con este simulador.', "image" => 'img/im1.png', "url" => 'https://www.crazygames.com/es/game/fighter-aircraft-pilot'],
    ["name" => 'Steal an Egg', "description" => 'Recolecta huevos para ganar .', "image" => 'img/im2.png', "url" => 'https://www.crazygames.com/es/game/obby-steal-an-egg'],
    ["name" => '8 Ball Pool', "description" => 'un juego de mesa virtual para distraerte.', "image" => 'img/im3.png', "url" => 'https://www.crazygames.com/es/game/8-ball-pool-billiards-multiplayer'],
    ["name" => 'Traffic Rider', "description" => 'maneja motos de baja y alta CC para abatir recots.', "image" => 'img/im4.png', "url" => 'https://www.crazygames.com/es/game/traffic-rider-vvq'],
    ["name" => 'Real War', "description" => 'duplica a tu personaje para aumentar su daño.', "image" => 'img/im5.png', "url" => 'https://www.crazygames.com/es/game/real-war-not-fake-sno'],
    ["name" => 'MX Offroad Master', "description" => 'esquiva los obstaculos y realiza saltos increibles.', "image" => 'img/im6.png', "url" => 'https://www.crazygames.com/es/game/mx-offroad-master'],
    ["name" => 'Sky Riders', "description" => 'termina la pista sobre las alturas pero ten cuidado.', "image" => 'img/im7.png', "url" => 'https://www.crazygames.com/es/game/sky-riders-buk'],
    ["name" => 'Airline Chaos', "description" => 'salva a los pasajeros del avion.', "image" => 'img/im8.png', "url" => 'https://www.crazygames.com/es/game/dear-travellers---airline-chaos'],
    ["name" => 'Crazy Zoo Monkey', "description" => 'escapa del zoo siendo un mono.', "image" => 'img/im9.png', "url" => 'https://www.crazygames.com/es/game/crazy-zoo-monkey'],
    ["name" => 'Imagine Island', "description" => 'destruye  alos cerdos malavdos.', "image" => 'img/im10.png', "url" => 'https://www.crazygames.com/es/game/imagine-island'],
    ["name" => 'Polytrack', "description" => 'completa la pista con un carro velos.', "image" => 'img/im11.png', "url" => 'https://www.crazygames.com/es/game/polytrack'],
    ["name" => 'Case Simulator Cars', "description" => 'completa con un carro velos la pista .', "image" => 'img/im12.png', "url" => 'https://www.crazygames.com/es/game/case-simulator-cars'],
    ["name" => 'War of the Knights', "description" => 'conquista otro reyno y defiende el tuyo.', "image" => 'img/im13.png', "url" => 'https://www.crazygames.com/es/game/war-the-knights'],
    ["name" => 'Time Shooter 3: SWAT', "description" => 'deten a los pricionesros.', "image" => 'img/im14.png', "url" => 'https://www.crazygames.com/es/game/time-shooter-3-swat'],
    ["name" => 'Soldiers: Capture and Control', "description" => 'realiza una mision siendo un juguete militar', "image" => 'img/im15.png', "url" => 'https://www.crazygames.com/es/game/soldiers---capture-and-control'],
    ["name" => 'Mazean', "description" => 'un juego de disparos 3D.', "image" => 'img/im16.png', "url" => 'https://www.crazygames.com/es/game/mazean-com'],
    ["name" => 'CS: Chaos Squad', "description" => 'un juego de escuadrones de disparos.', "image" => 'img/17.png', "url" => 'https://www.crazygames.com/es/game/cs-chaos-squad'],
    ["name" => 'Hide and Snipe', "description" => 'encuentra a los muñecos escondidos.', "image" => 'img/18.png', "url" => 'https://playgama.com/game/hide-and-snipe'],
    ["name" => 'Evolution Simulator', "description" => 'evoluciona siendo mas grande y obten mas poder.', "image" => 'img/im19.png', "url" => 'https://playgama.com/game/evolution-simulator'],
    ["name" => 'Bayday.io', "description" => 'explora toda la cuidad pero ten cuidado.', "image" => 'img/im20.png', "url" => 'https://playgama.com/game/baydayio'],
    ["name" => 'Deer Hunting: Wild Hunter 3D', "description" => 'Caza a los animales o protegelos de depredarores.', "image" => 'img/im21.png', "url" => 'https://playgama.com/game/deer-hunting-wild-hunter-3d'],
    ["name" => 'Web Shot: Spider Superhero', "description" => 'protege ala cuidad siendo spierman.', "image" => 'img/im22.png', "url" => 'https://playgama.com/game/web-shot-spider-superhero'],
    ["name" => 'Cut the Rope 2', "description" => 'corta las cuerdas para que regresarle el dulce al amigo.', "image" => 'img/im23.png', "url" => 'https://www.crazygames.com/es/game/cut-the-rope-2-lav'],
    ["name" => 'Space Waves', "description" => 'dale click y no pares asta llegar ala meta .', "image" => 'img/im24.png', "url" => 'https://www.crazygames.com/es/game/space-waves'],
    ["name" => 'Duck Life Adventure', "description" => 'Entrena a tu pato y participa en carreras.', "image" => 'img/im25.png', "url" => 'https://videos.crazygames.com/ducklife.mp4'],
    ["name" => 'Ragdoll Soccer 2 Players', "description" => 'juega un partido de futbol.', "image" => 'img/im26.png', "url" => 'https://www.crazygames.com/es/game/ragdoll-soccer-2-players'],
    ["name" => 'Drunken Boxers', "description" => 'juega un torneo de box.', "image" => 'img/im27.png', "url" => 'https://www.crazygames.com/es/game/drunken-boxers'],
    ["name" => 'Nebula Runner', "description" => 'Protege tu nave de otras naves enemigas.', "image" => 'img/im28.png', "url" => 'https://www.crazygames.com/es/game/nebula-runner'],
    ["name" => 'Ragdoll Archers', "description" => 'juega con conbate a muerte siendo un arquero.', "image" => 'img/im29.png', "url" => 'https://www.crazygames.com/es/game/ragdoll-archers'],
    ["name" => 'Javelin Fighting', "description" => 'destruye a tu enemino con tu lanza.', "image" => 'img/im30.png', "url" => 'https://www.crazygames.com/es/game/javelin-fighting'],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CrazyGames | Gamer Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">🎮 GAMER PRO</a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
            <div class="collapse navbar-collapse" id="nav">
                <div class="navbar-nav ms-auto align-items-lg-center">
                <span class="user-greeting"><span class="user-avatar">👤</span><span><small>Bienvenido</small><strong><?php echo htmlspecialchars($_SESSION["usuario_nombre"] ?? "Usuario"); ?></strong></span></span>
                <a class="nav-link" href="logout.php">Cerrar sesión</a>
                <a class="nav-link" href="index.php">Inicio</a>
                <a class="nav-link active" href="creacion_pagweb.php">CrazyGames</a>
                <a class="nav-link" href="arcade digital.php">Arcade digital</a>
            </div>
            </div>
        </div>
</nav>

<header class="container text-center py-5">
    <span class="badge rounded-pill text-bg-primary mb-3">JUEGA DESDE TU NAVEGADOR</span>
    <h1 class="display-3 fw-bold">CrazyGames</h1>
    <p class="lead">Bienvenido a un espacio con videojuegos gratuitos y diferentes categorías para explorar.</p>
    <a class="btn btn-game btn-lg" href="https://www.crazygames.com/es" target="_blank" rel="noopener">Visitar CrazyGames ↗</a>
</header>
<main class="container pb-5">
    <div class="row align-items-center g-4 mb-5"><div class="col-lg-6">
        <div class="glass p-4">
            <h2>¿Qué es CrazyGames?</h2>
            <p>CrazyGames es una plataforma en línea que ofrece una gran variedad de videojuegos gratuitos que puedes jugar directamente desde tu navegador, sin necesidad de descargar nada.</p>
            <p>Funciona como una especie de <a href="arcade digital.php">arcade digital</a> moderno, donde puedes probar diferentes juegos sin instalar programas pesados.</p>
        </div>
    </div>
    <div class="col-lg-6">
        <a href="https://www.crazygames.com/es" target="_blank" rel="noopener">
            <img class="img-fluid rounded-4 shadow-lg game-image" src="img/juego-obstaculos.jpg" alt="Juegos de CrazyGames">
        </a>
        </div>
    </div>
<section class="mb-5">
    <div class="text-center mb-4"><span class="section-kicker">ELIGE TU AVENTURA</span><h2 class="fw-bold">Juegos destacados</h2><p class="text-light-emphasis">Selecciona una imagen para abrir el juego correspondiente.</p></div>
    <div class="row g-4">
        <div class="col-sm-6 col-lg-3"><article class="game-card h-100"><a href="https://www.crazygames.com/es/game/moto-x3m" target="_blank" rel="noopener" aria-label="Jugar Moto X3M"><img src="img/juego-carreras.jpg" alt="Juego de carreras Moto X3M"><span class="play-badge">▶ JUGAR</span></a><div class="p-3"><h3 class="h5">Moto X3M</h3><p>Supera circuitos, rampas y obstáculos en una emocionante carrera.</p><a class="btn btn-game w-100" href="https://www.crazygames.com/es/game/moto-x3m" target="_blank" rel="noopener">Jugar ahora</a></div></article></div>
        <div class="col-sm-6 col-lg-3"><article class="game-card h-100"><a href="https://www.crazygames.com/es/game/temple-run-2" target="_blank" rel="noopener" aria-label="Jugar Temple Run 2"><img src="img/juego-aventura.jpg" alt="Aventura y exploración"><span class="play-badge">▶ JUGAR</span></a><div class="p-3"><h3 class="h5">Temple Run 2</h3><p>Corre, esquiva obstáculos y explora escenarios llenos de aventura.</p><a class="btn btn-game w-100" href="https://www.crazygames.com/es/game/temple-run-2" target="_blank" rel="noopener">Jugar ahora</a></div></article></div>
        <div class="col-sm-6 col-lg-3"><article class="game-card h-100"><a href="https://www.crazygames.com/es/game/shell-shockers" target="_blank" rel="noopener" aria-label="Jugar Shell Shockers"><img src="img/juego-obstaculos.jpg" alt="Juego de acción"><span class="play-badge">▶ JUGAR</span></a><div class="p-3"><h3 class="h5">Shell Shockers</h3><p>Participa en partidas de acción multijugador desde el navegador.</p><a class="btn btn-game w-100" href="https://www.crazygames.com/es/game/shell-shockers" target="_blank" rel="noopener">Jugar ahora</a></div></article></div>
        <div class="col-sm-6 col-lg-3"><article class="game-card h-100"><a href="https://www.crazygames.com/es/game/space-waves" target="_blank" rel="noopener" aria-label="Jugar Space Waves"><img src="img/juego-espacial.jpg" alt="Juego de naves espaciales"><span class="play-badge">▶ JUGAR</span></a><div class="p-3"><h3 class="h5">Space Waves</h3><p>Guía tu nave y evita los obstáculos en niveles espaciales.</p><a class="btn btn-game w-100" href="https://www.crazygames.com/es/game/space-waves" target="_blank" rel="noopener">Jugar ahora</a></div></article></div>
    </div>
    <div class="text-center mt-5 mb-4"><span class="section-kicker">MÁS DIVERSIÓN</span><h2 class="fw-bold">30 juegos adicionales</h2><p class="text-light-emphasis">Explora nuevos retos. Cada tarjeta abre la búsqueda de ese juego en CrazyGames.</p></div>
    <div class="row g-4">
        <?php foreach ($juegosExtra as $juego): ?>
        <div class="col-sm-6 col-lg-3">
            <article class="game-card h-100">
                <a href="<?php echo htmlspecialchars($juego['url'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener" aria-label="Buscar <?php echo htmlspecialchars($juego['name'], ENT_QUOTES, 'UTF-8'); ?>">
                    <img src="<?php echo htmlspecialchars($juego['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="Portada de <?php echo htmlspecialchars($juego['name'], ENT_QUOTES, 'UTF-8'); ?>">
                    <span class="play-badge">▶ JUGAR</span>
                </a>
                <div class="p-3 d-flex flex-column">
                    <h3 class="h5"><?php echo htmlspecialchars($juego['name'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    <p><?php echo htmlspecialchars($juego['description'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <a class="btn btn-game w-100 mt-auto" href="<?php echo htmlspecialchars($juego['url'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">Jugar ahora</a>
                </div>
            </article>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section id="comentarios" class="glass p-4 p-md-5 mt-5">
    <div class="text-center mb-4"><span class="section-kicker">TU OPINIÓN CUENTA</span><h2 class="fw-bold">Comentarios y sugerencias</h2><p class="text-light-emphasis">Cuéntanos qué deberíamos mejorar en GAMER PRO.</p></div>
    <?php if ($mensajeComentario): ?><div class="alert alert-<?php echo $tipoMensaje; ?>" role="alert"><?php echo htmlspecialchars($mensajeComentario); ?></div><?php endif; ?>
    <form method="post" action="creacion_pagweb.php#comentarios" class="comment-form mb-5">
        <label for="comentario" class="form-label fw-bold">¿Qué te gustaría que mejoremos?</label>
        <textarea class="form-control" id="comentario" name="comentario" rows="4" maxlength="600" placeholder="Escribe tu idea, recomendación o comentario..." required></textarea>
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_comentarios'], ENT_QUOTES, 'UTF-8'); ?>">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-3"><small class="text-light-emphasis">Máximo 600 caracteres. Tu nombre de usuario aparecerá junto al comentario.</small><button class="btn btn-game px-4" type="submit" name="enviar_comentario">Enviar comentario</button></div>
    </form>
    <h3 class="h5 mb-3">Lo que opina la comunidad</h3>
    <?php if ($comentarios && $comentarios->num_rows > 0): ?>
        <div class="comment-list">
        <?php while ($fila = $comentarios->fetch_assoc()): ?>
            <article class="comment-item"><div class="d-flex justify-content-between flex-wrap gap-2"><strong>👤 <?php echo htmlspecialchars($fila['nombre']); ?></strong><small><?php echo date('d/m/Y H:i', strtotime($fila['fecha'])); ?></small></div><p class="mb-0 mt-2"><?php echo nl2br(htmlspecialchars($fila['comentario'])); ?></p></article>
        <?php endwhile; ?>
        </div>
    <?php else: ?><p class="text-light-emphasis mb-0">Todavía no hay comentarios. ¡Sé la primera persona en compartir una sugerencia!</p><?php endif; ?>
</section>
<div class="text-center mt-5">
    <img src="img/juegos-online-portada.jpg" class="img-fluid rounded-4 game-image mb-3" alt="Plataforma de juegos">
    <p class="mb-0">¡Adéntrate y disfruta de los juegos!</p>
</div>
</main>
<footer class="text-center py-4">GAMER PRO · <a href="#top">Volver arriba</a>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>