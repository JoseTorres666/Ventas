<?php
include('../../config.php');
session_start();

// Capturar datos del formulario
$codigo = $_POST['codigo'];
$marca = $_POST['marca'];
$nombre = $_POST['nombre'];
$color = $_POST['color'];           // Nuevo campo color
$talla = $_POST['talla'];           // Nuevo campo talla
$stock = $_POST['stock'];
$stock_minimo = $_POST['stock_minimo'] ?: 5;  // Valor por defecto 5 si está vacío
$stock_maximo = $_POST['stock_maximo'] ?: null;
$precio_compra = $_POST['precio_compra'];
$precio_venta = $_POST['precio_venta'];
$fecha_ingreso = $_POST['fecha_ingreso'];
$id_usuario = $_POST['id_usuario'];
$id_categoria = $_POST['id_categoria'];

// Manejo de imagen
$image = $_FILES['image'];
$nombreDelArchivo = date("Y-m-d-H-i-s");
$filename = $nombreDelArchivo . "__" . $_FILES['image']['name'];
$location= "../../../public/images/". $filename;
move_uploaded_file($_FILES['image']['tmp_name'], $location);

// Fecha de creación
$fechaHora = date('Y-m-d H:i:s');

// SQL para insertar todos los campos nuevos y existentes
$sql = "INSERT INTO tb_productos
        (codigo, marca, nombre, color, talla, stock, stock_minimo, stock_maximo, precio_compra, precio_venta, fecha_ingreso, imagen, id_usuario, id_categoria, fyh_creacion)
        VALUES
        (:codigo, :marca, :nombre, :color, :talla, :stock, :stock_minimo, :stock_maximo, :precio_compra, :precio_venta, :fecha_ingreso, :imagen, :id_usuario, :id_categoria, :fyh_creacion)";

$sentencia = $pdo->prepare($sql);

// Bind de parámetros
$sentencia->bindParam(':codigo', $codigo, PDO::PARAM_STR);
$sentencia->bindParam(':marca', $marca, PDO::PARAM_STR);
$sentencia->bindParam(':nombre', $nombre, PDO::PARAM_STR);
$sentencia->bindParam(':color', $color, PDO::PARAM_STR);
$sentencia->bindParam(':talla', $talla, PDO::PARAM_STR);
$sentencia->bindParam(':stock', $stock, PDO::PARAM_INT);
$sentencia->bindParam(':stock_minimo', $stock_minimo, PDO::PARAM_INT);
$sentencia->bindParam(':stock_maximo', $stock_maximo, PDO::PARAM_INT);
$sentencia->bindParam(':precio_compra', $precio_compra, PDO::PARAM_STR);
$sentencia->bindParam(':precio_venta', $precio_venta, PDO::PARAM_STR);
$sentencia->bindParam(':fecha_ingreso', $fecha_ingreso, PDO::PARAM_STR);
$sentencia->bindParam(':imagen', $filename, PDO::PARAM_STR);
$sentencia->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
$sentencia->bindParam(':id_categoria', $id_categoria, PDO::PARAM_INT);
$sentencia->bindParam(':fyh_creacion', $fechaHora, PDO::PARAM_STR);

if ($sentencia->execute()) {
    $_SESSION['mensaje'] = "Producto registrado correctamente";
    $_SESSION['icono'] = "success";
    header("Location: " . $URL . "/view/productos");
    exit();
} else {
    $_SESSION['mensaje'] = "Error al registrar el producto.";
    $_SESSION['icono'] = "error";
    header("Location: " . $URL . "/view/productos/create.php");
    exit();
}
