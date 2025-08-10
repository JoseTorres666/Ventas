<?php
include('../../config.php');

$id_rol = $_POST['id_rol'];
$rol = $_POST['rol'];

$sql = "UPDATE tb_roles 
        SET rol = :rol, fyh_actualizacion = :fyh_actualizacion
        WHERE id_rol = :id_rol";
$sentencia = $pdo->prepare($sql);

// CAMBIO IMPORTANTE: el campo 'rol' es tipo texto, así que usa PDO::PARAM_STR
$sentencia->bindParam(':rol', $rol, PDO::PARAM_STR);

// CAMBIO IMPORTANTE: usa PDO::PARAM_STR para la fecha y hora
$sentencia->bindParam(':fyh_actualizacion', $fechaHora, PDO::PARAM_STR);

// Este sí es un entero
$sentencia->bindParam(':id_rol', $id_rol, PDO::PARAM_INT);

if ($sentencia->execute()) {
    session_start();
    $_SESSION['mensaje'] = "Se actualizó de manera correcta";
    $_SESSION['icono'] = "success";
    header("Location: " . $URL . "/view/roles");
    exit();
} else {
    session_start();
    $_SESSION['mensaje'] = "Error. No se pudo actualizar";
    $_SESSION['icono'] = "error";
    header("Location: " . $URL . "/view/roles/update.php?id=" . $id_rol);
    exit();
}
