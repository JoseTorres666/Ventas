<?php
include('../../config.php');

// Obtener variables desde GET (o POST según tu formulario)
$id_compra        = $_GET['id_compra'] ?? null;
$id_producto      = $_GET['id_producto'] ?? null;
$nro_compra       = $_GET['nro_compra'] ?? null;
$fecha_compra     = $_GET['fecha_compra'] ?? null;
$comprobante      = $_GET['comprobante'] ?? null;
$id_usuario       = $_GET['id_usuario'] ?? null;
$precio_compra    = $_GET['precio_compra_controlador'] ?? null;
$precio_unitario  = $_GET['precio_unitario'] ?? null;
$cantidad_compra  = $_GET['cantidad_compra'] ?? null;
$stock_total      = $_GET['stock_total'] ?? null;

// Fecha y hora actual para fyh_actualizacion
$fechaHora = date('Y-m-d H:i:s');

try {
    $pdo->beginTransaction();

    $sql = "UPDATE tb_compras SET
                id_producto      = :id_producto,
                nro_compra       = :nro_compra,
                fecha_compra     = :fecha_compra,
                comprobante      = :comprobante,
                id_usuario       = :id_usuario,
                precio_compra    = :precio_compra,
                precio_unitario  = :precio_unitario,
                cantidad         = :cantidad,
                fyh_actualizacion= :fyh_actualizacion
            WHERE id_compra      = :id_compra";

    $sentencia = $pdo->prepare($sql);

    $sentencia->bindParam(':id_producto', $id_producto, PDO::PARAM_STR);
    $sentencia->bindParam(':nro_compra', $nro_compra, PDO::PARAM_STR);
    $sentencia->bindParam(':fecha_compra', $fecha_compra, PDO::PARAM_STR);
    $sentencia->bindParam(':comprobante', $comprobante, PDO::PARAM_STR);
    $sentencia->bindParam(':id_usuario', $id_usuario, PDO::PARAM_STR);
    $sentencia->bindParam(':precio_compra', $precio_compra, PDO::PARAM_STR);
    $sentencia->bindParam(':precio_unitario', $precio_unitario, PDO::PARAM_STR);
    $sentencia->bindParam(':cantidad', $cantidad_compra, PDO::PARAM_STR);
    $sentencia->bindParam(':fyh_actualizacion', $fechaHora, PDO::PARAM_STR);
    $sentencia->bindParam(':id_compra', $id_compra, PDO::PARAM_STR);

    if ($sentencia->execute()) {
        // Actualizar stock en tb_productos
        $sql_actualizar = "UPDATE tb_productos
                           SET stock = :stock
                           WHERE id_producto = :id_producto";

        $sentencia2 = $pdo->prepare($sql_actualizar);
        $sentencia2->bindParam(':stock', $stock_total, PDO::PARAM_STR);
        $sentencia2->bindParam(':id_producto', $id_producto, PDO::PARAM_STR);
        $sentencia2->execute();

        $pdo->commit();

        session_start();
        $_SESSION['mensaje'] = "Compra actualizada correctamente";
        $_SESSION['icono'] = "success";
        ?>
        <script>
            location.href = "<?= $URL ?>/view/compras/index.php";
        </script>
        <?php
    } else {
        $pdo->rollBack();
        session_start();
        $_SESSION['mensaje'] = "Error al actualizar la compra.";
        $_SESSION['icono'] = "error";
        ?>
        <script>
            location.href = "<?= $URL ?>/view/compras/update.php";
        </script>
        <?php
    }
} catch (PDOException $e) {
    $pdo->rollBack();
    session_start();
    $_SESSION['mensaje'] = "Error inesperado: " . $e->getMessage();
    $_SESSION['icono'] = "error";
    ?>
    <script>
        location.href = "<?= $URL ?>/view/compras/update.php";
    </script>
    <?php
}
?>
