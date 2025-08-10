<?php
include('../../config.php');
session_start();

$id_carrito = $_POST['id_carrito'];

$sql = "DELETE FROM tb_carrito WHERE id_carrito = :id_carrito";
$sentencia = $pdo->prepare($sql);
$sentencia->bindParam(':id_carrito', $id_carrito);

if ($sentencia->execute()) {
    ?>
    <script>
        location.href = "<?= $URL ?>/view/ventas/create.php";
    </script>
    <?php
} else {
    ?>
    <script>
        alert("Error al eliminar el producto del carrito.");
        location.href = "<?= $URL ?>/view/ventas/create.php";
    </script>
    <?php
}
?>

