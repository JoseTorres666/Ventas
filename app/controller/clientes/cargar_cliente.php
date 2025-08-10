<?php

$sql_clientes = "SELECT *
                FROM tb_cliente
                WHERE id_cliente = $id_cliente";

$query_clientes = $pdo->prepare($sql_clientes);
$query_clientes->execute();
$cargar_clientes = $query_clientes->fetchAll(PDO::FETCH_ASSOC);

