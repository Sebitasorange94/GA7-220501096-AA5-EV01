<?php
// Archivo: config/db.php
// Conexión a la base de datos de XAMPP

$host = "127.0.0.1";
$user = "root";
$pass = "";
$db   = "login_sena";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$conn->set_charset("utf8");
?>
