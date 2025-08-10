<?php
include('../../app/config.php');

$buscar = $_GET['buscar'] ?? '';

$sql = "SELECT 
            p.*, 
            u.nombres AS usuario_nombre, 
            c.nombre_categoria AS categoria_nombre 
        FROM tb_productos p 
        INNER JOIN tb_usuarios u ON p.id_usuario = u.id_usuario
        INNER JOIN tb_categorias c ON p.id_categoria = c.id_categoria
        WHERE CAST(p.id_producto AS CHAR) LIKE :buscar 
           OR p.nombre LIKE :buscar 
           OR p.codigo LIKE :buscar";


$query = $pdo->prepare($sql);
$query->execute(['buscar' => '%' . $buscar . '%']);
$productos_datos = $query->fetchAll(PDO::FETCH_ASSOC);

foreach ($productos_datos as $producto) {
  echo '<tr class="text-center producto-item">';
  echo '<td>' . $producto['codigo'] . '</td>';
  echo '<td><img src="../../public/images/' . $producto['imagen'] . '" class="img-thumbnail producto-img" alt="Imagen del producto"></td>';
  echo '<td>' . $producto['nombre'] . '</td>';
  echo '<td>' . $producto['descripcion'] . '</td>';
  echo '<td>' . $producto['stock'] . '</td>';
  echo '<td>' . number_format(floatval($producto['precio_venta']), 2) . ' Bs</td>';
  echo '<td>
            <button class="btn btn-success btn-sm btn-agregar-producto" 
            data-producto=\''. json_encode($producto) .'\'>
              Agregar
            </button>
          </td>';
  echo '</tr>';
}
