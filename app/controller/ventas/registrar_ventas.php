<?php
include('../../config.php');

// Supongo que $ventas_datos viene de consultar las ventas
$sqlVentas = "SELECT * FROM tb_ventas WHERE estado = 1"; // o según tu lógica
$queryVentas = $pdo->prepare($sqlVentas);
$queryVentas->execute();
$ventas_datos = $queryVentas->fetchAll(PDO::FETCH_ASSOC);

// Calculas el nro_venta nuevo
$contador_de_ventas = count($ventas_datos) + 1;

$total_pagado = $_GET['total_pagado'];
$fechaHora = date('Y-m-d H:i:s');

$sql = "INSERT INTO tb_ventas (nro_venta, id_cliente, total_pagado, fyh_creacion) 
        VALUES (:nro_venta, NULL, :total_pagado, :fyh_creacion)";

$sentencia = $pdo->prepare($sql);
$sentencia->bindParam(':nro_venta', $contador_de_ventas, PDO::PARAM_INT);
$sentencia->bindParam(':total_pagado', $total_pagado, PDO::PARAM_STR);
$sentencia->bindParam(':fyh_creacion', $fechaHora, PDO::PARAM_STR);

session_start();

if ($sentencia->execute()) {
    ?>
    <script>
        location.href = "<?= $URL ?>/view/ventas/create.php";
    </script>
    <?php
} else {
    $_SESSION['mensaje'] = "Error al registrar la venta.";
    $_SESSION['icono'] = "error";
    ?>
    <script>
        location.href = "<?= $URL ?>/view/ventas/create.php";
    </script>
    <?php
}
?>
