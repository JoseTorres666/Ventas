<?php
include('../../config.php');

$nombres = $_POST['nombres'];
$email = $_POST['email'];
$password_user = $_POST['password_user'];
$password_repeat = $_POST['password_repeat'];
$id_usuario = $_POST['id_usuario'];
$rol = $_POST['rol'];


if($password_user == ""){
    if ($password_user == $password_repeat) {
        $password_seguro = password_hash($password_user, PASSWORD_DEFAULT);

        $sql = "UPDATE tb_usuarios 
                SET nombres = :nombres,
                    email = :email,
                    id_rol = :id_rol,
                    fyh_actualizacion = :fyh_actualizacion
                WHERE id_usuario = :id_usuario";
        
        
        $sentencia = $pdo->prepare($sql);
        $sentencia->bindParam(':nombres', $nombres, PDO::PARAM_STR);
        $sentencia->bindParam(':email', $email, PDO::PARAM_STR);
        $sentencia->bindParam(':id_rol', $rol, PDO::PARAM_INT);
        $sentencia->bindParam(':fyh_actualizacion', $fechaHora, PDO::PARAM_STR);
        $sentencia->bindParam(':id_usuario', $id_usuario, PDO::PARAM_STR);
        $sentencia->execute();
        session_start();
        $_SESSION['mensaje'] = "Se actualizó correctamente";
        $_SESSION['icono'] = "success";
        header("Location: ".$URL."/view/usuarios");
        exit();
    } else {
        session_start();
        $_SESSION['mensaje'] = "Error: Las contraseñas no son iguales";
        $_SESSION['icono'] = "error";
        header("Location: ".$URL."/view/usuarios/update.php?id=".$id_usuario);
        exit();
    }

} else{
    if ($password_user == $password_repeat) {
        $password_seguro = password_hash($password_user, PASSWORD_DEFAULT);
    
        $sql = "UPDATE tb_usuarios 
                SET nombres = :nombres,
                    email = :email,
                    id_rol = :id_rol,
                    password_user = :password_user,
                    fyh_actualizacion = :fyh_actualizacion
                WHERE id_usuario = :id_usuario";
    
        $sentencia = $pdo->prepare($sql);
        $sentencia->bindParam(':nombres', $nombres, PDO::PARAM_STR);
        $sentencia->bindParam(':email', $email, PDO::PARAM_STR);
        $sentencia->bindParam(':id_rol', $rol, PDO::PARAM_INT);
        $sentencia->bindParam(':password_user', $password_seguro, PDO::PARAM_STR);
        $sentencia->bindParam(':fyh_actualizacion', $fechaHora, PDO::PARAM_STR);
        $sentencia->bindParam(':id_usuario', $id_usuario, PDO::PARAM_STR);
        $sentencia->execute();
        session_start();
        $_SESSION['mensaje'] = "Se actualizó correctamente";
        $_SESSION['icono'] = "success";
        header("Location: ".$URL."/view/usuarios");
        exit();
    } else {
        session_start();
        $_SESSION['mensaje'] = "Error: Las contraseñas no son iguales";
        $_SESSION['icono'] = "error";
        header("Location: ".$URL."/view/usuarios/update.php?id=".$id_usuario);
        exit();
    }
}
