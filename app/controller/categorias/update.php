<?php
include('../../config.php');

$id_categoria = $_POST['id_categoria'];
$nombre_categoria = $_POST['nombre_categoria'];
$fechaHora = date('Y-m-d H:i:s');

$sql = "UPDATE tb_categorias 
        SET nombre_categoria = :nombre_categoria, fyh_actualizacion = :fyh_actualizacion 
        WHERE id_categoria = :id_categoria";

$sentencia = $pdo->prepare($sql);
$sentencia->bindParam(':nombre_categoria', $nombre_categoria, PDO::PARAM_STR);
$sentencia->bindParam(':fyh_actualizacion', $fechaHora, PDO::PARAM_STR);
$sentencia->bindParam(':id_categoria', $id_categoria, PDO::PARAM_INT);

if ($sentencia->execute()) {
    session_start();
    $_SESSION['mensaje'] = "Categoría actualizada correctamente.";
    $_SESSION['icono'] = "success";
    header("Location: " . $URL . "/view/categorias/");
    exit();
} else {
    session_start();
    $_SESSION['mensaje'] = "Error. No se pudo actualizar.";
    $_SESSION['icono'] = "error";
    header("Location: " . $URL . "/view/categorias/update.php?id=" . $id_categoria);
    exit();
}
