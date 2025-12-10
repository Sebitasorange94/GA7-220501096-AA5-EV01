<?php
// Servicio web para inicio de sesión

header("Content-Type: application/json");
include "../config/db.php";

$usuario  = $_POST['usuario']  ?? '';
$password = $_POST['password'] ?? '';

if (trim($usuario) === '' || trim($password) === '') {
    echo json_encode([
        "error"   => true,
        "mensaje" => "Debe enviar usuario y contraseña."
    ]);
    exit;
}

$sql  = "SELECT id FROM usuarios WHERE usuario = ? AND password = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $usuario, $password);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo json_encode([
        "error"   => false,
        "mensaje" => "Autenticación satisfactoria"
    ]);
} else {
    echo json_encode([
        "error"   => true,
        "mensaje" => "Error en la autenticación"
    ]);
}

$stmt->close();
$conn->close();
?>
