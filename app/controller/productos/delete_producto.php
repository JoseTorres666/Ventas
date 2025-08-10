<?php
include('../../config.php');
session_start();

$id_producto = $_POST['id_producto'];

$sql = "UPDATE tb_productos SET estado = 0 WHERE id_producto = :id_producto";
$sentencia = $pdo->prepare($sql);
$sentencia->bindParam(':id_producto', $id_producto);

if ($sentencia->execute()) {
    $_SESSION['mensaje'] = "Producto eliminado correctamente";
    $_SESSION['icono'] = "success";
} else {
    $_SESSION['mensaje'] = "Error al eliminar Producto";
    $_SESSION['icono'] = "error";
}

header("Location: ".$URL."/view/Productos");
