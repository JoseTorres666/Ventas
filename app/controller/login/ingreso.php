<?php
include ('../../config.php');

$email = $_POST['email'];
$password_user = $_POST['password_user'];

// Buscar el usuario solo por email
$sql = "SELECT * FROM tb_usuarios WHERE email = :email LIMIT 1";
$query = $pdo->prepare($sql);
$query->bindParam(':email', $email, PDO::PARAM_STR);
$query->execute();

$usuario = $query->fetch(PDO::FETCH_ASSOC); // Obtener solo un usuario

if ($usuario && password_verify($password_user, $usuario['password_user'])) {
    // Contraseña correcta
    session_start();
    $_SESSION['session_email'] = $usuario['email'];
    $_SESSION['session_nombre'] = $usuario['nombres']; // Puedes guardar más datos si quieres

    header('Location: ' . $URL . '/index.php');
    exit();
} else {
    // Credenciales incorrectas
    session_start();
    $_SESSION['mensaje'] = "Error: Datos incorrectos";
    header('Location: ' . $URL . '/view/login/index.php');
    exit();
}
