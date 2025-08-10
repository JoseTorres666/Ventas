<?php
include('../../config.php');

$rol = $_POST['rol'];

$sql = "INSERT INTO tb_roles (rol, fyh_creacion) 
        VALUES (:rol, :fyh_creacion)";

$sentencia = $pdo->prepare($sql);
$sentencia->bindParam(':rol', $rol, PDO::PARAM_STR);
$sentencia->bindParam(':fyh_creacion', $fechaHora, PDO::PARAM_STR);

session_start();
if ($sentencia->execute()) {
    $_SESSION['mensaje'] = "Rol registrado correctamente";
    $_SESSION['icono'] = "success";
    header("Location: " . $URL . "/view/roles");
    exit();
} else {
    $_SESSION['mensaje'] = "Error al registrar rol.";
    $_SESSION['icono'] = "error";
    header("Location: " . $URL . "/view/roles/create.php");
    exit();
}
