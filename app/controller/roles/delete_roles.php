<?php
include('../../config.php');
session_start();

$id_rol = $_POST['id_rol'];

$sql = "UPDATE tb_roles SET estado = 0 WHERE id_rol = :id_rol";
$sentencia = $pdo->prepare($sql);
$sentencia->bindParam(':id_rol', $id_rol);

if ($sentencia->execute()) {
    $_SESSION['mensaje'] = "Rol eliminado correctamente";
    $_SESSION['icono'] = "success";
} else {
    $_SESSION['mensaje'] = "Error al eliminar usuario";
    $_SESSION['icono'] = "error";
}

header("Location: ".$URL."/view/roles");
