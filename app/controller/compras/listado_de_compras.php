<?php

$sql_compras = "SELECT c.id_compra,
    c.nro_compra,
    c.fecha_compra,
    c.comprobante,
    c.precio_compra AS precio_total,
    c.precio_unitario,
    c.cantidad, P.nombre AS nombre_producto, P.imagen, PR.nombre_proveedor AS proveedor, U.nombres AS nombre_usuario
                FROM tb_compras AS C
                INNER JOIN tb_productos AS P ON C.id_producto = P.id_producto
                INNER JOIN tb_proveedores AS PR ON C.id_proveedor = PR.id_proveedor
                INNER JOIN tb_usuarios AS U ON C.id_usuario = U.id_usuario
                WHERE C.estado = 1
                ORDER BY C.id_compra DESC";

$query_compras = $pdo->prepare($sql_compras);
$query_compras->execute();
$compras_datos = $query_compras->fetchAll(PDO::FETCH_ASSOC);

