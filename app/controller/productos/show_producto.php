<?php
$id_producto_get = $_GET['id'];

$sql_productos = "SELECT 
                    p.*, 
                    c.nombre_categoria AS categoria_nombre, 
                    u.nombres AS usuario_nombre
                  FROM tb_productos p
                  INNER JOIN tb_categorias c ON p.id_categoria = c.id_categoria
                  INNER JOIN tb_usuarios u ON p.id_usuario = u.id_usuario
                  WHERE p.id_producto = :id_producto";

$query_productos = $pdo->prepare($sql_productos);
$query_productos->bindParam(':id_producto', $id_producto_get, PDO::PARAM_INT);
$query_productos->execute();

$producto = $query_productos->fetch(PDO::FETCH_ASSOC);

if ($producto) {
    // Puedes usar directamente $producto en la vista, pero si quieres variables separadas:
    $id_producto = $producto['id_producto'];
    $codigo = $producto['codigo'];
    $marca = $producto['marca'];
    $nombre = $producto['nombre'];
    $color = $producto['color'];
    $talla = $producto['talla'];
    $stock = $producto['stock'];
    $stock_minimo = $producto['stock_minimo'];
    $stock_maximo = $producto['stock_maximo'];
    $precio_compra = $producto['precio_compra'];
    $precio_venta = $producto['precio_venta'];
    $fecha_ingreso = $producto['fecha_ingreso'];
    $imagen = $producto['imagen'];
    $id_categoria_actual = $producto['id_categoria'];
    $nombre_categoria = $producto['categoria_nombre'];
    $usuario_nombre = $producto['usuario_nombre'];
    $fyh_creacion = $producto['fyh_creacion'];
    $fyh_actualizacion = $producto['fyh_actualizacion'];
} else {
    // Redirigir si no se encuentra el producto
    header("Location: $URL/view/productos/");
    exit();
}
?>
