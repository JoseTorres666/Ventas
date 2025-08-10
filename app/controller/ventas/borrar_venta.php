<?php

include('../../config.php');
session_start();
$id_venta = $_GET['id_venta'];
$nro_venta = $_GET['nro_venta'];

$pdo->beginTransaction();

$sql = "DELETE FROM tb_ventas 
        WHERE id_venta = :id_venta";

$sentencia = $pdo->prepare($sql);
$sentencia->bindParam(':id_venta', $id_venta);

if ($sentencia->execute()) {

    $sql = "DELETE FROM tb_carrito 
    WHERE nro_venta  = :nro_venta ";

    $sentencia2 = $pdo->prepare($sql);
    $sentencia2->bindParam(':nro_venta', $nro_venta);
    $sentencia2->execute();

    $pdo->commit();

    $_SESSION['mensaje'] = "Se elimino correctamente";
    $_SESSION['icono'] = "success";
    ?>
    <script>
        location.href = "<?= $URL ?>/view/ventas/index.php";
    </script>
    <?php
} else {
    
    $_SESSION['mensaje'] = "Error al Eliminar los productos del carrito";
    $_SESSION['icono'] = "error";
    $pdo->rollBack();
}


