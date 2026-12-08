<?php
session_start();
if (isset($_SESSION["usuario_id"])) { header("Location: index.php"); exit; }
require_once "db.php";
$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correo = strtolower(trim($_POST["correo"] ?? ""));
    $password = $_POST["password"] ?? "";
    $stmt = $conexion->prepare("SELECT id, nombre, password_hash FROM usuarios WHERE correo = ?");
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $usuario = $resultado->fetch_assoc();
    if ($usuario && password_verify($password, $usuario["password_hash"])) {
        session_regenerate_id(true);
        $_SESSION["usuario_id"] = (int)$usuario["id"];
        $_SESSION["usuario_nombre"] = $usuario["nombre"];
        header("Location: index.php");
        exit;
    } else {
        $mensaje = "Correo o contraseña incorrectos.";
    }
    $stmt->close();
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Iniciar sesión | GAMER PRO</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{min-height:100vh;background:linear-gradient(135deg,#101629,#182e4a);display:grid;place-items:center;color:#fff}.auth-card{max-width:440px;width:100%;background:#fff;color:#182033;border-radius:20px}</style></head>
<body><main class="auth-card p-4 p-md-5 shadow"><h1 class="h2 text-center">🎮 GAMER PRO</h1><p class="text-center text-secondary">Inicia sesión para entrar</p>
<?php if($mensaje): ?><div class="alert alert-danger"><?php echo htmlspecialchars($mensaje); ?></div><?php endif; ?>
<form method="post">
<div class="mb-3"><label class="form-label" for="correo">Correo electrónico</label><input class="form-control" type="email" id="correo" name="correo" required></div>
<div class="mb-3"><label class="form-label" for="password">Contraseña</label><input class="form-control" type="password" id="password" name="password" required></div>
<button class="btn btn-primary w-100" type="submit">Iniciar sesión</button></form>
<p class="text-center mt-3 mb-0">¿No tienes cuenta? <a href="registro.php">Regístrate</a></p></main></body></html>