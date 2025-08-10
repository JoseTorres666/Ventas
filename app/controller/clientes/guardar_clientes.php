<?php
include('../../config.php');

$nombre = $_POST['nombre'];
$ci_nit = $_POST['ci_nit'];
$celular = $_POST['celular'];


// Usar parámetros preparados para evitar inyecciones SQL
$sql = "INSERT INTO tb_cliente (nombre, ci_nit, celular, fyh_creacion) 
        VALUES (:nombre, :ci_nit, :celular, :fyh_creacion)";

$sentencia = $pdo->prepare($sql);
$sentencia->bindParam(':nombre', $nombre);
$sentencia->bindParam(':ci_nit', $ci_nit);
$sentencia->bindParam(':celular', $celular);
$sentencia->bindParam(':fyh_creacion', $fechaHora);

session_start();
if ($sentencia->execute()) {
    ?>
    <script>
        location.href = "<?= $URL ?>/view/ventas/create.php";
    </script>
    <?php
} else {
    $_SESSION['mensaje'] = "Error al registrar la compra.";
    $_SESSION['icono'] = "error";
    ?>
    <script>
        location.href = "<?= $URL ?>/view/ventas/create.php";
    </script>
    <?php
}
?>
