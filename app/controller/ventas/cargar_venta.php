<?php
$id_venta_get=$_GET['id_venta'];
// Prepara la consulta SQL
$sql = "SELECT 
            v.id_venta,
            v.nro_venta,
            v.total_pagado,
            c.id_cliente,
            c.nombre AS nombre_cliente,
            c.ci_nit,
            c.celular,
            p.nombre AS nombre_producto,
            p.codigo,
            p.precio_venta,
            p.imagen,
            ca.cantidad
        FROM tb_ventas v
        INNER JOIN tb_cliente c ON v.id_cliente = c.id_cliente
        INNER JOIN tb_carrito ca ON v.nro_venta = ca.nro_venta
        INNER JOIN tb_productos p ON ca.id_producto = p.id_producto
        WHERE v.id_venta = :id_venta";

// Prepara y ejecuta
$query_ventas = $pdo->prepare($sql);
$query_ventas->bindParam(':id_venta', $id_venta_get, PDO::PARAM_INT);
$query_ventas->execute();
$ventas_datos = $query_ventas->fetchAll(PDO::FETCH_ASSOC);

// Mostrar resultados
foreach($ventas_datos as $ventas_dato){
    $nro_venta = $ventas_dato['nro_venta'];
    $nombre_cliente = $ventas_dato['nombre_cliente'];
    $ci_nit = $ventas_dato['ci_nit'];
    $celular = $ventas_dato['celular'];
    $nombre_producto = $ventas_dato['nombre_producto'];
    $codigo = $ventas_dato['codigo'];
    $precio_venta = $ventas_dato['precio_venta'];
    $cantidad = $ventas_dato['cantidad'];
    $total_pagado = $ventas_dato['total_pagado'];
    $id_cliente = $ventas_dato['id_cliente'];
}
