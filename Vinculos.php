<?php require_once __DIR__ . "/auth_guard.php"; ?>
<!DOCTYPE html>
<html lang="es"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vínculos HTML</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="curso.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">GAMER PRO</a>
        <div class="navbar-nav ms-auto">\n                    <span class="nav-link text-info">Hola, <?php echo htmlspecialchars($_SESSION["usuario_nombre"] ?? "usuario"); ?></span>\n                    <a class="nav-link" href="logout.php">Cerrar sesión</a>
            <a class="nav-link" href="index.php">Inicio</a>
            <a class="nav-link" href="listas.php">Curso web</a>
            <a class="nav-link active" href="Vinculos.php">Vínculos</a>
        </div>
    </div>
</nav>
<main class="container py-5">
    <section class="course-card p-4 p-md-5">
        <h1 id="principio" class="display-5 fw-bold">Curso de desarrollo web: vínculos</h1>
        <p class="mt-3">En este curso aprenderás los fundamentos para crear páginas web utilizando HTML, CSS y JavaScript.</p>
        <div class="d-flex flex-wrap gap-2 my-4">
            <a class="btn btn-primary" href="#requisitos">Ir a requisitos</a>
            <a class="btn btn-outline-primary" href="#final">Ir al final</a>
        </div>
        <h2 id="requisitos" class="h3 mt-4">Requisitos para seguir el curso</h2>
        <ul class="list-group mt-3">
            <li class="list-group-item">Tener instalado VS Code</li>
            <li class="list-group-item">Disponer de navegador web</li>
            <li class="list-group-item">Crear una carpeta para guardar los archivos</li>
            <li class="list-group-item">Practicar los ejemplos de cada video</li>
        </ul>
        <h2 class="h3 mt-5">Ruta recomendada de aprendizaje</h2>
        <ol class="list-group list-group-numbered mt-3">
            <li class="list-group-item">Aprender la estructura básica de un documento HTML</li>
            <li class="list-group-item">Practicar con etiquetas de texto</li>
            <li class="list-group-item">Crear vínculos internos y externos</li>
            <li class="list-group-item">Insertar imágenes</li>
            <li class="list-group-item">Aplicar estilos</li>
        </ol>
        <div id="final" class="alert alert-info mt-4 mb-0">
            ¡Has llegado al final de la página! 
            <a href="#principio">Volver al principio</a>
        </div>
    </section>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>