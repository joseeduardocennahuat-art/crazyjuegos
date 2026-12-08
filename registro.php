<?php
session_start();
require_once "db.php";
$mensaje = "";
$tipo = "danger";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"] ?? "");
    $correo = strtolower(trim($_POST["correo"] ?? ""));
    $password = $_POST["password"] ?? "";
    $confirmar = $_POST["confirmar"] ?? "";

    if ($nombre === "" || !filter_var($correo, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $mensaje = "Completa los campos y utiliza una contraseña de al menos 8 caracteres.";
    } elseif ($password !== $confirmar) {
        $mensaje = "Las contraseñas no coinciden.";
    } else {
        $verificar = $conexion->prepare("SELECT id FROM usuarios WHERE correo = ?");
        $verificar->bind_param("s", $correo);
        $verificar->execute();
        $verificar->store_result();
        if ($verificar->num_rows > 0) {
            $mensaje = "Ese correo ya está registrado. Inicia sesión.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conexion->prepare("INSERT INTO usuarios (nombre, correo, password_hash) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $nombre, $correo, $hash);
            if ($stmt->execute()) {
                $mensaje = "Registro exitoso. Ya puedes iniciar sesión.";
                $tipo = "success";
            } else {
                $mensaje = "No se pudo completar el registro. Intenta nuevamente.";
            }
            $stmt->close();
        }
        $verificar->close();
    }
}
?>
<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Crear cuenta | GAMER PRO</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{min-height:100vh;background:linear-gradient(135deg,#101629,#182e4a);display:grid;place-items:center;color:#fff}.auth-card{max-width:480px;width:100%;background:#fff;color:#182033;border-radius:20px}</style></head>
<body><main class="auth-card p-4 p-md-5 shadow"><h1 class="h2 text-center">🎮 Crear cuenta</h1><p class="text-center text-secondary">Únete a la comunidad GAMER PRO</p>
<?php if($mensaje): ?><div class="alert alert-<?php echo $tipo; ?>"><?php echo htmlspecialchars($mensaje); ?></div><?php endif; ?>
<form method="post" autocomplete="on">
<div class="mb-3"><label class="form-label" for="nombre">Nombre de usuario</label><input class="form-control" id="nombre" name="nombre" maxlength="80" required value="<?php echo htmlspecialchars($_POST["nombre"] ?? ""); ?>"></div>
<div class="mb-3"><label class="form-label" for="correo">Correo electrónico</label><input class="form-control" type="email" id="correo" name="correo" maxlength="150" required value="<?php echo htmlspecialchars($_POST["correo"] ?? ""); ?>"></div>
<div class="mb-3"><label class="form-label" for="password">Contraseña</label><input class="form-control" type="password" id="password" name="password" minlength="8" required></div>
<div class="mb-3"><label class="form-label" for="confirmar">Confirmar contraseña</label><input class="form-control" type="password" id="confirmar" name="confirmar" minlength="8" required></div>
<button class="btn btn-primary w-100" type="submit">Registrarme</button></form>
<p class="text-center mt-3 mb-0">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p></main></body></html>