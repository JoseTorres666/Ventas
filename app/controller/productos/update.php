<?php
session_start();
include('../../config.php');

date_default_timezone_set('America/La_Paz'); // Ajusta tu zona horaria si es necesario
$fechaHora = date('Y-m-d H:i:s');

$id_producto = $_POST['id_producto'];
$codigo = $_POST['codigo'];
$marca = $_POST['marca'];
$nombre = $_POST['nombre'];
$color = $_POST['color'];
$talla = $_POST['talla'];
$stock = $_POST['stock'];
$stock_minimo = $_POST['stock_minimo'];
$stock_maximo = $_POST['stock_maximo'];
$precio_compra = $_POST['precio_compra'];
$precio_venta = $_POST['precio_venta'];
$fecha_ingreso = $_POST['fecha_ingreso'];
$id_categoria = $_POST['id_categoria'];

// Si quieres actualizar también el usuario, agrega aquí:
// $id_usuario = $_POST['id_usuario'];

$image_text = $_POST['image_text']; // imagen actual por defecto

if (isset($_FILES['imagen']) && $_FILES['imagen']['name'] != '') {
    $nombreDelArchivo = date("Y-m-d-H-i-s");
    $image_text = $nombreDelArchivo . "__" . $_FILES['imagen']['name'];
    $location = "../../../public/images/" . $image_text;
    move_uploaded_file($_FILES['imagen']['tmp_name'], $location);
}

$sql = "UPDATE tb_productos SET
        codigo = :codigo,
        marca = :marca,
        nombre = :nombre,
        color = :color,
        talla = :talla,
        stock = :stock,
        stock_minimo = :stock_minimo,
        stock_maximo = :stock_maximo,
        precio_compra = :precio_compra,
        precio_venta = :precio_venta,
        fecha_ingreso = :fecha_ingreso,
        imagen = :imagen,
        id_categoria = :id_categoria,
        fyh_actualizacion = :fyh_actualizacion
        WHERE id_producto = :id_producto";

$query = $pdo->prepare($sql);

$query->bindParam(':codigo', $codigo);
$query->bindParam(':marca', $marca);
$query->bindParam(':nombre', $nombre);
$query->bindParam(':color', $color);
$query->bindParam(':talla', $talla);
$query->bindParam(':stock', $stock, PDO::PARAM_INT);
$query->bindParam(':stock_minimo', $stock_minimo, PDO::PARAM_INT);
$query->bindParam(':stock_maximo', $stock_maximo, PDO::PARAM_INT);
$query->bindParam(':precio_compra', $precio_compra);
$query->bindParam(':precio_venta', $precio_venta);
$query->bindParam(':fecha_ingreso', $fecha_ingreso);
$query->bindParam(':imagen', $image_text);
$query->bindParam(':id_categoria', $id_categoria, PDO::PARAM_INT);
$query->bindParam(':fyh_actualizacion', $fechaHora);
$query->bindParam(':id_producto', $id_producto, PDO::PARAM_INT);

if ($query->execute()) {
    $_SESSION['mensaje'] = "Producto actualizado correctamente.";
    $_SESSION['icono'] = "success";
    header('Location: ' . $URL . '/view/productos');
    exit();
} else {
    $_SESSION['mensaje'] = "Error al actualizar el producto.";
    $_SESSION['icono'] = "error";
    header('Location: ' . $URL . '/view/productos/update.php?id=' . $id_producto);
    exit();
}
