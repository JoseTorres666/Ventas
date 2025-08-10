<?php
include('../../config.php');

$id_producto      = $_GET['id_producto'];
$stock_calculado  = $_GET['stock_calculado'];


$sql = "UPDATE tb_productos 
        SET    stock     = :stock
        WHERE id_producto= :id_producto";

$sentencia = $pdo->prepare($sql);
$sentencia->bindParam(':stock', $stock_calculado, PDO::PARAM_STR);
$sentencia->bindParam(':id_producto', $id_producto, PDO::PARAM_STR);

if ($sentencia->execute()) {
    
    ?>
    <script>
        location.href = "<?= $URL ?>/view/ventas/update.php";
    </script>
    <?php

} else {
    ?>
    <script>
        location.href = "<?= $URL ?>/view/ventas/update.php";
    </script>
    <?php

}

