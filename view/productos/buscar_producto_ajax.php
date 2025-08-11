<?php
include('../../app/config.php');

$buscar = $_GET['buscar'] ?? '';

$sql = "SELECT p.id_producto, p.codigo, p.imagen, p.nombre, p.descripcion, p.stock, p.precio_venta, c.nombre_categoria
        FROM tb_productos p 
        INNER JOIN tb_categorias c ON p.id_categoria = c.id_categoria 
        WHERE p.id_producto LIKE :buscar OR p.nombre LIKE :buscar";

$query = $pdo->prepare($sql);
$query->execute(['buscar' => '%' . $buscar . '%']);
$productos_datos = $query->fetchAll(PDO::FETCH_ASSOC);

foreach ($productos_datos as $productos_dato) {
  echo '<tr class="text-center">';
  echo '<td>' . htmlspecialchars($productos_dato['codigo']) . '</td>';
  echo '<td><img src="../../public/images/' . htmlspecialchars($productos_dato['imagen']) . '" class="img-producto"></td>';
  echo '<td>' . htmlspecialchars($productos_dato['nombre']) . '</td>';

  // Solo si la columna existe y quieres mostrarla:
  echo '<td>' . htmlspecialchars($productos_dato['descripcion']) . '</td>';

  echo '<td>' . (int)$productos_dato['stock'] . '</td>';
  echo '<td>' . number_format(floatval($productos_dato['precio_venta']), 2) . ' Bs</td>';
  echo '<td>' . htmlspecialchars($productos_dato['nombre_categoria']) . '</td>';
  echo '<td>
          <a href="' . $URL . '/view/productos/show.php?id=' . $productos_dato['id_producto'] . '" class="btn btn-primary btn-sm"><i class="bi bi-eye"></i></a>
          <a href="' . $URL . '/view/productos/update.php?id=' . $productos_dato['id_producto'] . '" class="btn btn-success btn-sm"><i class="bi bi-pencil-square"></i></a>
          <a href="' . $URL . '/view/productos/delete.php?id=' . $productos_dato['id_producto'] . '" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></a>
        </td>';
  echo '</tr>';
}
