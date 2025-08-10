<?php
session_start();
include('../../config.php');

// Recolectar datos del formulario
$id_proveedor = $_POST['id_proveedor'];
$nombre = $_POST['nombre'];
$celular = $_POST['celular'];
$empresa = $_POST['empresa'];
$telefono = $_POST['telefono'];
$direccion = $_POST['direccion'];

// Consulta SQL con parámetros
$sql = "UPDATE tb_proveedores 
        SET 
            nombre_proveedor = :nombre_proveedor,
            celular = :celular,
            telefono = :telefono,
            empresa = :empresa,
            direccion = :direccion,
            fyh_actualizacion = :fyh_actualizacion
        WHERE id_proveedor = :id_proveedor";

$query = $pdo->prepare($sql);

// Enlazar parámetros
$query->bindParam(':nombre_proveedor', $nombre);
$query->bindParam(':celular', $celular);
$query->bindParam(':telefono', $telefono);
$query->bindParam(':empresa', $empresa);
$query->bindParam(':direccion', $direccion);
$query->bindParam(':fyh_actualizacion', $fechaHora);
$query->bindParam(':id_proveedor', $id_proveedor, PDO::PARAM_INT);

// Ejecutar y redireccionar
if ($query->execute()) {
    $_SESSION['mensaje'] = "Proveedor actualizado correctamente.";
    $_SESSION['icono'] = "success";
    header('Location: ' . $URL . '/view/proveedores/');
} else {
    $_SESSION['mensaje'] = "Error al actualizar el proveedor.";
    $_SESSION['icono'] = "error";
    header('Location: ' . $URL . '/view/proveedores/edit.php?id=' . $id_proveedor);
}
