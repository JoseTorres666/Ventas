<?php
$id_proveedor_get = $_GET['id'];

// Consulta segura usando bindParam
$sql_proveedores = "SELECT * FROM tb_proveedores WHERE id_proveedor = :id_proveedor";
$query_proveedores = $pdo->prepare($sql_proveedores);
$query_proveedores->bindParam(':id_proveedor', $id_proveedor_get, PDO::PARAM_INT);
$query_proveedores->execute();

$proveedor = $query_proveedores->fetch(PDO::FETCH_ASSOC);

if (!$proveedor) {
    // Redirigir si no se encuentra el proveedor
    header("Location: $URL/view/proveedores/");
    exit;
}
