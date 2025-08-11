<?php
include('../../config.php');
session_start();

$id_compra = $_POST['id_compra'];

$sql = "UPDATE tb_compras SET estado = 0 WHERE id_compra = :id_compra";
$sentencia = $pdo->prepare($sql);
$sentencia->bindParam(':id_compra', $id_compra);

if ($sentencia->execute()) {
    $_SESSION['mensaje'] = "Producto eliminado correctamente";
    $_SESSION['icono'] = "success";
} else {
    $_SESSION['mensaje'] = "Error al eliminar Producto";
    $_SESSION['icono'] = "error";
}

header("Location: ".$URL."/view/compras");
