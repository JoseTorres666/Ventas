<?php

// Prepara la consulta SQL
$sql = "SELECT *
        FROM tb_ventas 
        WHERE estado = 1";

// Prepara y ejecuta
$query_ventas = $pdo->prepare($sql);
$query_ventas->execute();
$ventas_datos = $query_ventas->fetchAll(PDO::FETCH_ASSOC);
