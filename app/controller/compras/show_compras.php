<?php

$id_compra_get = $_GET['id'];

// Obtener datos de la compra con JOINs necesarios
$sql_compra = "SELECT 
    c.id_compra,
    c.nro_compra,
    c.fecha_compra,
    c.comprobante,
    c.precio_compra AS precio_total,
    c.precio_unitario,
    c.cantidad,
    
    -- Producto
    p.id_producto,
    p.nombre AS nombre_producto,
    p.descripcion,
    p.codigo,
    p.stock,
    p.stock_minimo,
    p.stock_maximo,
    p.precio_compra,
    p.precio_venta,
    p.fecha_ingreso,
    p.imagen,
    
    -- Categoría del producto
    cat.id_categoria,
    cat.nombre_categoria,
    
    -- Proveedor
    prov.id_proveedor,
    prov.nombre_proveedor,
    prov.celular,
    prov.empresa,
    prov.telefono,
    prov.direccion,

    -- Usuario que hizo la compra
    u.id_usuario,
    u.nombres AS nombre_usuario,
    u.email

FROM tb_compras c
INNER JOIN tb_productos p ON c.id_producto = p.id_producto
INNER JOIN tb_categorias cat ON p.id_categoria = cat.id_categoria
INNER JOIN tb_proveedores prov ON c.id_proveedor = prov.id_proveedor
INNER JOIN tb_usuarios u ON c.id_usuario = u.id_usuario
WHERE c.id_compra = :id_compra
";

$query_compra = $pdo->prepare($sql_compra);
$query_compra->bindParam(':id_compra', $id_compra_get);
$query_compra->execute();
$compras_datos = $query_compra->fetch(PDO::FETCH_ASSOC);

// === PRODUCTO ===
$producto = [
    'id'            => $compras_datos['id_producto'],
    'codigo'        => $compras_datos['codigo'],
    'nombre'        => $compras_datos['nombre_producto'],
    'descripcion'   => $compras_datos['descripcion'],
    'stock'         => $compras_datos['stock'],
    'stock_minimo'  => $compras_datos['stock_minimo'],
    'stock_maximo'  => $compras_datos['stock_maximo'],
    'precio_compra' => $compras_datos['precio_compra'],
    'precio_venta'  => $compras_datos['precio_venta'],
    'fecha_ingreso' => $compras_datos['fecha_ingreso'],
    'imagen'        => $compras_datos['imagen'],
];

// === CATEGORÍA ===
$categoria = [
    'id'   => $compras_datos['id_categoria'],
    'nombre' => $compras_datos['nombre_categoria'],
];

// === PROVEEDOR ===
$proveedor = [
    'id'        => $compras_datos['id_proveedor'],
    'nombre'    => $compras_datos['nombre_proveedor'],
    'empresa'   => $compras_datos['empresa'],
    'telefono'  => $compras_datos['telefono'],
    'celular'   => $compras_datos['celular'],
    'direccion' => $compras_datos['direccion'],
];

// === USUARIO ===
$usuario = [
    'id'     => $compras_datos['id_usuario'],
    'nombre' => $compras_datos['nombre_usuario'],
    'email'  => $compras_datos['email'],
];

// === COMPRA ===
$compra = [
    'id'              => $compras_datos['id_compra'],
    'nro_compra'      => $compras_datos['nro_compra'],
    'fecha_compra'    => $compras_datos['fecha_compra'],
    'tipo_comprobante'=> $compras_datos['comprobante'],
    'cantidad'        => $compras_datos['cantidad'],
    'precio_unitario' => $compras_datos['precio_unitario'],
    'precio_total'    => $compras_datos['precio_total'],
];

?>
