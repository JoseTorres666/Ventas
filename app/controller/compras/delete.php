<?php
include('../../config.php');

$id_compra        = $_GET['id_compra'];
$id_producto      = $_GET['id_producto'];

$nro_compra       = $_GET['nro_compra'];
$fecha_compra     = $_GET['fecha_compra'];
$id_proveedor     = $_GET['id_proveedor'];
$comprobante      = $_GET['comprobante'];
$id_usuario       = $_GET['id_usuario'];
$precio_compra    = $_GET['precio_compra_controlador'];
$precio_unitario  = $_GET['precio_unitario'];
$cantidad_compra  = $_GET['cantidad_compra'];
$stock_total      = $_GET['stock_total'];


$pdo->beginTransaction();

$sql = "UPDATE tb_compras SET
                id_producto      = :id_producto,
                nro_compra       = :nro_compra,
                fecha_compra     = :fecha_compra,
                id_proveedor     = :id_proveedor,
                comprobante      = :comprobante,
                id_usuario       = :id_usuario,
                precio_compra    = :precio_compra,
                precio_unitario  = :precio_unitario,
                cantidad         = :cantidad,
                estado           = 0,
                fyh_actualizacion= :fyh_actualizacion
            WHERE id_compra      = :id_compra";

$sentencia = $pdo->prepare($sql);
$sentencia->bindParam(':id_producto', $id_producto, PDO::PARAM_STR);
$sentencia->bindParam(':nro_compra', $nro_compra, PDO::PARAM_STR);
$sentencia->bindParam(':fecha_compra', $fecha_compra, PDO::PARAM_STR);
$sentencia->bindParam(':id_proveedor', $id_proveedor, PDO::PARAM_STR);
$sentencia->bindParam(':comprobante', $comprobante, PDO::PARAM_STR);
$sentencia->bindParam(':id_usuario', $id_usuario, PDO::PARAM_STR);
$sentencia->bindParam(':precio_compra', $precio_compra, PDO::PARAM_STR);
$sentencia->bindParam(':precio_unitario', $precio_unitario, PDO::PARAM_STR);
$sentencia->bindParam(':cantidad', $cantidad_compra, PDO::PARAM_STR);
$sentencia->bindParam(':id_compra', $id_compra, PDO::PARAM_STR);
$sentencia->bindParam(':fyh_actualizacion', $fechaHora, PDO::PARAM_STR);

session_start();
if ($sentencia->execute()) {
    // actualiza el stock desde la compra
    $stock = $stock_total-$cantidad_compra;
    
    $sql_actualizar ="UPDATE tb_productos
    SET stock = :stock
    WHERE id_producto = :id_producto";

    $sentencia = $pdo->prepare($sql_actualizar);
    $sentencia->bindParam(':stock', $stock, PDO::PARAM_STR);
    $sentencia->bindParam(':id_producto', $id_producto, PDO::PARAM_STR);
    $sentencia->execute();
    $pdo->commit();
    $_SESSION['mensaje'] = "Se elimino correctamente";
    $_SESSION['icono'] = "success";
    ?>
    <script>
        location.href = "<?= $URL ?>/view/compras/index.php";
    </script>
    <?php

} else {
    
    $pdo->rollBack();

    $_SESSION['mensaje'] = "Error al Eliminar la compra.";
    $_SESSION['icono'] = "error";
    ?>
    <script>
        location.href = "<?= $URL ?>/view/compras/update.php";
    </script>
    <?php

}

