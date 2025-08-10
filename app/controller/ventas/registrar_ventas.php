<?php
include('../../config.php');

$nro_venta = $_GET['nro_venta'];
$id_cliente = $_GET['id_cliente'];
$total_pagado = $_GET['total_pagado'];

$sql = "INSERT INTO tb_ventas
                (nro_venta, id_cliente, total_pagado,fyh_creacion) 
        VALUES (:nro_venta,:id_cliente,:total_pagado,:fyh_creacion)";

$sentencia = $pdo->prepare($sql);
$sentencia->bindParam(':nro_venta', $nro_venta, PDO::PARAM_STR);
$sentencia->bindParam(':id_cliente', $id_cliente, PDO::PARAM_STR);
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

