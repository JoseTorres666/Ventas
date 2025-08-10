<?php
include('../../config.php');

$categoria = $_POST['categoria'];

$sql = "INSERT INTO tb_categorias (nombre_categoria, fyh_creacion) 
        VALUES (:nombre_categoria, :fyh_creacion)";

$sentencia = $pdo->prepare($sql);
$sentencia->bindParam(':nombre_categoria', $categoria, PDO::PARAM_STR);
$sentencia->bindParam(':fyh_creacion', $fechaHora, PDO::PARAM_STR);

session_start();
if ($sentencia->execute()) {
    $_SESSION['mensaje'] = "Categoria registrado correctamente";
    $_SESSION['icono'] = "success";
    header("Location: " . $URL . "/view/categorias");
    exit();
} else {
    $_SESSION['mensaje'] = "Error al registrar la Categoria.";
    $_SESSION['icono'] = "error";
    header("Location: " . $URL . "/view/categorias/create.php");
    exit();
}
