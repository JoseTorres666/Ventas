<?php
include('../../config.php');

$nombre = $_POST['nombre'];
$celular = $_POST['celular'];
$empresa = $_POST['empresa'];
$telefono = $_POST['telefono'];
$direccion = $_POST['direccion'];

$sql = "INSERT INTO tb_proveedores
                (nombre_proveedor, celular, telefono, empresa, direccion, fyh_creacion) 
        VALUES (:nombre_proveedor,:celular,:telefono,:empresa,:direccion,:fyh_creacion)";

$sentencia = $pdo->prepare($sql);
$sentencia->bindParam(':nombre_proveedor', $nombre, PDO::PARAM_STR);
$sentencia->bindParam(':celular', $celular, PDO::PARAM_STR);
$sentencia->bindParam(':telefono', $telefono, PDO::PARAM_STR);
$sentencia->bindParam(':empresa', $empresa, PDO::PARAM_STR);
$sentencia->bindParam(':direccion', $direccion, PDO::PARAM_STR);
$sentencia->bindParam(':fyh_creacion', $fechaHora, PDO::PARAM_STR);

session_start();
if ($sentencia->execute()) {
    $_SESSION['mensaje'] = "proveedor registrado correctamente";
    $_SESSION['icono'] = "success";
    header("Location: " . $URL . "/view/proveedores");
    exit();
} else {
    $_SESSION['mensaje'] = "Error al registrar la proveedor.";
    $_SESSION['icono'] = "error";
    header("Location: " . $URL . "/view/proveedores/create.php");
    exit();
}
