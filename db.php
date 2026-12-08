<?php
mysqli_report(MYSQLI_REPORT_OFF);
$conexion = new mysqli("localhost", "root", "", "gamer_pro");
if ($conexion->connect_error) {
    http_response_code(500);
    die("No se pudo conectar con la base de datos. Verifica que MySQL esté iniciado e importa gamer_pro.sql.");
}
$conexion->set_charset("utf8mb4");
?>
