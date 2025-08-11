<?php
include('../../config.php');

$id_producto = $_GET['id_producto'];
$fecha_compra = $_GET['fecha_compra'];   // <-- agregar esta línea
$id_usuario = $_GET['id_usuario'];
$precio_compra = $_GET['precio_compra_total'];
$precio_unitario = $_GET['precio_unitario'];
$cantidad_compra = $_GET['cantidad_compra'];
$stock_total = $_GET['stock_total'];

$fechaHora = date('Y-m-d H:i:s');  // <-- definir fecha de creación

$pdo->beginTransaction();

$sql = "INSERT INTO tb_compras
                (id_producto, fecha_compra, id_usuario, precio_compra, precio_unitario, cantidad, fyh_creacion) 
        VALUES (:id_producto, :fecha_compra, :id_usuario, :precio_compra, :precio_unitario, :cantidad, :fyh_creacion)";

$sentencia = $pdo->prepare($sql);
$sentencia->bindParam(':id_producto', $id_producto, PDO::PARAM_STR);
$sentencia->bindParam(':fecha_compra', $fecha_compra, PDO::PARAM_STR);
$sentencia->bindParam(':id_usuario', $id_usuario, PDO::PARAM_STR);
$sentencia->bindParam(':precio_compra', $precio_compra, PDO::PARAM_STR);
$sentencia->bindParam(':precio_unitario', $precio_unitario, PDO::PARAM_STR);
$sentencia->bindParam(':cantidad', $cantidad_compra, PDO::PARAM_STR);
$sentencia->bindParam(':fyh_creacion', $fechaHora, PDO::PARAM_STR);

// resto del código ...


session_start();
if ($sentencia->execute()) {
    // actualiza el stock desde la compra
    $sql_actualizar ="UPDATE tb_productos
    SET stock = :stock
    WHERE id_producto = :id_producto";

    $sentencia = $pdo->prepare($sql_actualizar);
    $sentencia->bindParam(':stock', $stock_total, PDO::PARAM_STR);
    $sentencia->bindParam(':id_producto', $id_producto, PDO::PARAM_STR);
    $sentencia->execute();
    $pdo->commit();
    $_SESSION['mensaje'] = "Compras registrada correctamente";
    $_SESSION['icono'] = "success";
    ?>
    <script>
        location.href = "<?= $URL ?>/view/compras/index.php";
    </script>
    <?php

} else {
    
    $pdo->rollBack();

    $_SESSION['mensaje'] = "Error al registrar la compra.";
    $_SESSION['icono'] = "error";
    ?>
    <script>
        location.href = "<?= $URL ?>/view/compras/create.php";
    </script>
    <?php

}

