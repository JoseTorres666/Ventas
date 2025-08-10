<?php
include('../../config.php');

$nro_venta = $_GET['nro_venta'];
$id_producto = $_GET['id_producto'];
$cantidad = $_GET['cantidad'];
$precio_unitario = $_GET['precio_unitario'];

$sql = "INSERT INTO tb_carrito
                (nro_venta, id_producto, cantidad,precio_unitario, fyh_creacion) 
        VALUES (:nro_venta,:id_producto,:cantidad,:precio_unitario, :fyh_creacion)";

$sentencia = $pdo->prepare($sql);
$sentencia->bindParam(':nro_venta', $nro_venta, PDO::PARAM_STR);
$sentencia->bindParam(':id_producto', $id_producto, PDO::PARAM_STR);
$sentencia->bindParam(':cantidad', $cantidad, PDO::PARAM_STR);
$sentencia->bindParam(':precio_unitario', $precio_unitario, PDO::PARAM_STR);
$sentencia->bindParam(':fyh_creacion', $fechaHora, PDO::PARAM_STR);

session_start();
if ($sentencia->execute()) {
    ?>
    <script>
        location.href = "<?= $URL ?>/view/ventas/create.php";
    </script>
    <?php

} else {
    
    $pdo->rollBack();

    $_SESSION['mensaje'] = "Error al registrar la venta.";
    $_SESSION['icono'] = "error";
    ?>
    <script>
        location.href = "<?= $URL ?>/view/ventas/create.php";
    </script>
    <?php

}

