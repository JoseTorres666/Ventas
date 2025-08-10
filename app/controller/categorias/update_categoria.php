<?php

$id_categoria_get = $_GET['id'];

$sql_categorias = "SELECT * FROM tb_categorias WHERE id_categoria = :id";
$query_categorias = $pdo->prepare($sql_categorias);
$query_categorias->bindParam(':id', $id_categoria_get);
$query_categorias->execute();
$categorias_datos = $query_categorias->fetch(PDO::FETCH_ASSOC);

$nombre_categoria = $categorias_datos['nombre_categoria'];
