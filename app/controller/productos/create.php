<?php
include('../../config.php');

$codigo = $_POST['codigo'];
$nombre = $_POST['nombre'];
$descripcion = $_POST['descripcion'];
$stock = $_POST['stock'];
$stock_minimo = $_POST['stock_minimo'];
$stock_maximo = $_POST['stock_maximo'];
$precio_compra = $_POST['precio_compra'];
$precio_venta = $_POST['precio_venta'];
$fecha_ingreso = $_POST['fecha_ingreso'];
$id_usuario = $_POST['id_usuario'];
$id_categoria = $_POST['id_categoria'];

$image = $_FILES['image'];
$nombreDelArchivo = date("Y-m-d-h-i-s");
$filename = $nombreDelArchivo . "__" . $_FILES['image']['name'];
$location= "../../../public/images/". $filename;
move_uploaded_file($_FILES['image']['tmp_name'], $location);

$sql = "INSERT INTO tb_productos 
                (codigo, nombre, descripcion, stock, precio_compra, precio_venta,fecha_ingreso,imagen,id_usuario,id_categoria, fyh_creacion) 
        VALUES (:codigo,:nombre,:descripcion,:stock,:precio_compra,:precio_venta,:fecha_ingreso,:imagen,:id_usuario,:id_categoria,:fyh_creacion)";

$sentencia = $pdo->prepare($sql);
$sentencia->bindParam(':codigo', $codigo, PDO::PARAM_STR);
$sentencia->bindParam(':nombre', $nombre, PDO::PARAM_STR);
$sentencia->bindParam(':descripcion', $descripcion, PDO::PARAM_STR);
$sentencia->bindParam(':stock', $stock, PDO::PARAM_STR);
$sentencia->bindParam(':precio_compra', $precio_compra, PDO::PARAM_STR);
$sentencia->bindParam(':precio_venta', $precio_venta, PDO::PARAM_STR);
$sentencia->bindParam(':fecha_ingreso', $fecha_ingreso, PDO::PARAM_STR);
$sentencia->bindParam(':imagen', $filename, PDO::PARAM_STR);
$sentencia->bindParam(':id_usuario', $id_usuario, PDO::PARAM_STR);
$sentencia->bindParam(':id_categoria', $id_categoria, PDO::PARAM_STR);
$sentencia->bindParam(':fyh_creacion', $fechaHora, PDO::PARAM_STR);

session_start();
if ($sentencia->execute()) {
    $_SESSION['mensaje'] = "Producto registrado correctamente";
    $_SESSION['icono'] = "success";
    header("Location: " . $URL . "/view/productos");
    exit();
} else {
    $_SESSION['mensaje'] = "Error al registrar la Producto.";
    $_SESSION['icono'] = "error";
    header("Location: " . $URL . "/view/productos/create.php");
    exit();
}
