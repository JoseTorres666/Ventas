<?php
$busqueda = $_GET['buscar'] ?? '';

// Prepara la consulta SQL
$sql = "SELECT p.*, c.nombre_categoria AS categoria_nombre, u.nombres as usuario_nombre
        FROM tb_productos p 
        INNER JOIN tb_categorias c ON p.id_categoria = c.id_categoria 
        INNER JOIN tb_usuarios u ON p.id_usuario = u.id_usuario
        WHERE (p.nombre LIKE :buscar OR p.id_producto = :id_buscar)
        AND p.estado = 1
        ORDER BY categoria_nombre ASC";

// Prepara y ejecuta
$query = $pdo->prepare($sql);
$query->execute([
  ':buscar' => "%$busqueda%",
  ':id_buscar' => is_numeric($busqueda) ? $busqueda : 0,
]);

$productos_datos = $query->fetchAll(PDO::FETCH_ASSOC);
