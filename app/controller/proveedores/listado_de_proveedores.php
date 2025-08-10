<?php

$sql_Proveedores = "SELECT * 
                  FROM tb_proveedores 
                  WHERE estado = 1
                  ORDER BY id_proveedor ASC";

$query_Proveedores = $pdo->prepare($sql_Proveedores);
$query_Proveedores->execute();
$Proveedores_datos = $query_Proveedores->fetchAll(PDO::FETCH_ASSOC);
