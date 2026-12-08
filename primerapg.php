<?php require_once __DIR__ . "/auth_guard.php"; ?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Mi primera web</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="primerapg.css">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">GAMER PRO</a>
        <a class="btn btn-outline-light btn-sm" href="index.php">Volver al inicio</a>
    </div>
</nav>
<main class="container py-5">
    <div class="welcome-card text-center mx-auto p-4 p-md-5">
        <span class="badge text-bg-primary mb-3">MI PRIMER PROYECTO</span>
        <h1 class="display-4 fw-bold">Mi primera web</h1>
        <div class="divider mx-auto my-4"></div>
        <p class="fs-4">Esta es mi primera página.</p>
        <p class="text-secondary">¡Hola! Un gusto, ¿cómo están todos?</p>
        <p class="text-secondary">Esta es la primera página que he creado y es el inicio de mi aprendizaje en desarrollo web.</p>
        <a href="listas.php" class="btn btn-primary mt-3">Conocer el curso</a>
    </div>
</main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>