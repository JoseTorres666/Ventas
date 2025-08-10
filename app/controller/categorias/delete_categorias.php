<?php
include('../../config.php');
session_start();

$id_categoria = $_POST['id_categoria'];

$sql = "UPDATE tb_categorias SET estado = 0 WHERE id_categoria = :id_categoria";
$sentencia = $pdo->prepare($sql);
$sentencia->bindParam(':id_categoria', $id_categoria);

if ($sentencia->execute()) {
    $_SESSION['mensaje'] = "Categoría eliminado correctamente";
    $_SESSION['icono'] = "success";
} else {
    $_SESSION['mensaje'] = "Error al eliminar usuario";
    $_SESSION['icono'] = "error";
}

header("Location: ".$URL."/view/categorias");
