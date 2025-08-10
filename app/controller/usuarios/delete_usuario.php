<?php
include('../../config.php');
session_start();

$id_usuario = $_POST['id_usuario'];

$sql = "UPDATE tb_usuarios SET estado = 0 WHERE id_usuario = :id_usuario";
$sentencia = $pdo->prepare($sql);
$sentencia->bindParam(':id_usuario', $id_usuario);

if ($sentencia->execute()) {
    $_SESSION['mensaje'] = "Usuario eliminado correctamente";
    $_SESSION['icono'] = "success";
} else {
    $_SESSION['mensaje'] = "Error al eliminar usuario";
    $_SESSION['icono'] = "error";
}

header("Location: ".$URL."/view/usuarios");
