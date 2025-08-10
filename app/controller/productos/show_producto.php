<?php

$id_producto_get = $_GET['id'];

$sql_productos = "SELECT p.*, p.id_categoria, c.nombre_categoria, u.nombres 
                  FROM tb_productos p
                  INNER JOIN tb_categorias c ON p.id_categoria = c.id_categoria
                  INNER JOIN tb_usuarios u ON p.id_usuario = u.id_usuario
                  WHERE id_producto = :id_producto";

$query_productos = $pdo->prepare($sql_productos);
$query_productos->bindParam(':id_producto', $id_producto_get);
$query_productos->execute();
$producto = $query_productos->fetch(PDO::FETCH_ASSOC);

if ($producto) {
    $id_producto = $producto['id_producto'];
    $id_categoria_actual = $producto['id_categoria'];
    $codigo = $producto['codigo'];
    $nombre = $producto['nombre'];
    $descripcion = $producto['descripcion'];
    $stock = $producto['stock'];
    $stock_minimo = $producto['stock_minimo'];
    $stock_maximo = $producto['stock_maximo'];
    $precio_compra = $producto['precio_compra'];
    $precio_venta = $producto['precio_venta'];
    $fecha_ingreso = $producto['fecha_ingreso'];
    $imagen = $producto['imagen'];
    $nombre_categoria = $producto['nombre_categoria'];
    $id_categoria_actual = $producto['id_categoria'];
    $nombres = $producto['nombres']; // nombre del usuario
} else {
    // Redirigir si no se encuentra el producto
    header("Location: $URL/view/productos/");
    exit;
}
