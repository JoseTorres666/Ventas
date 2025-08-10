<?php
session_start();
include('../../config.php');

$id_producto = $_POST['id_producto'];
$codigo = $_POST['codigo'];
$nombre = $_POST['nombre'];
$descripcion = $_POST['descripcion'];
$stock = $_POST['stock'];
$stock_minimo = $_POST['stock_minimo'];
$stock_maximo = $_POST['stock_maximo'];
$precio_compra = $_POST['precio_compra'];
$precio_venta = $_POST['precio_venta'];
$fecha_ingreso = $_POST['fecha_ingreso'];
$id_categoria = $_POST['id_categoria'];

$image_text = $_POST['image_text'];

if (isset($_FILES['imagen']) && $_FILES['imagen']['name'] != '') {
    $nombreDelArchivo = date("Y-m-d-H-i-s");
    $image_text = $nombreDelArchivo . "__" . $_FILES['imagen']['name'];
    $location = "../../../public/images/" . $image_text;
    move_uploaded_file($_FILES['imagen']['tmp_name'], $location);
}

// Actualizamos el registro
$sql = "UPDATE tb_productos 
        SET 
        codigo = :codigo,
        nombre = :nombre,
        descripcion = :descripcion,
        stock = :stock,
        precio_compra = :precio_compra,
        precio_venta = :precio_venta,
        fecha_ingreso = :fecha_ingreso,
        imagen = :imagen,
        id_categoria = :id_categoria,
        fyh_actualizacion = :fyh_actualizacion
        WHERE id_producto = :id_producto";

$query = $pdo->prepare($sql);
$query->bindParam(':codigo', $codigo);
$query->bindParam(':nombre', $nombre);
$query->bindParam(':descripcion', $descripcion);
$query->bindParam(':stock', $stock);
$query->bindParam(':precio_compra', $precio_compra);
$query->bindParam(':precio_venta', $precio_venta);
$query->bindParam(':fecha_ingreso', $fecha_ingreso);
$query->bindParam(':imagen', $image_text);
$query->bindParam(':id_categoria', $id_categoria);
$query->bindParam(':fyh_actualizacion', $fechaHora);
$query->bindParam(':id_producto', $id_producto);

if ($query->execute()) {
    $_SESSION['mensaje'] = "Producto actualizado correctamente.";
    $_SESSION['icono'] = "success";
    header('Location: ' . $URL . '/view/productos');
} else {
    $_SESSION['mensaje'] = "Error al actualizar el producto.";
    $_SESSION['icono'] = "error";
    header('Location: ' . $URL . '/view/productos/update.php?id=' . $id_producto);
}
