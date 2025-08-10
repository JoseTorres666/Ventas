<?php
include('../../config.php');
session_start();

$id_proveedor = $_POST['id_proveedor'];

$sql = "UPDATE tb_proveedores SET estado = 0 WHERE id_proveedor = :id_proveedor";
$sentencia = $pdo->prepare($sql);
$sentencia->bindParam(':id_proveedor', $id_proveedor);

if ($sentencia->execute()) {
    $_SESSION['mensaje'] = "proveedor eliminado correctamente";
    $_SESSION['icono'] = "success";
} else {
    $_SESSION['mensaje'] = "Error al eliminar proveedor";
    $_SESSION['icono'] = "error";
}

header("Location: ".$URL."/view/proveedores");
