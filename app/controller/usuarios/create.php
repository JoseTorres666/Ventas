<?php
include('../../config.php');
    
    $nombres = $_POST['nombres'];
    $email = $_POST['email'];
    $rol = $_POST['rol'];
    $password_user = $_POST['password_user'];
    $password_repeat = $_POST['password_repeat'];

    if ($password_user != $password_repeat) {
        session_start();
        $_SESSION['mensaje'] = "Error: Las contraseñas no son iguales";
        $_SESSION['icono'] = "error";
        header("Location: ".$URL."/view/usuarios/create.php");
        exit();
    }

    $password_seguro = password_hash($password_user, PASSWORD_DEFAULT);

    $sql = "INSERT INTO tb_usuarios (nombres, email,id_rol, password_user, fyh_creacion) 
            VALUES (:nombres, :email, :id_rol, :password_user, :fyh_creacion)";
        
    $sentencia = $pdo->prepare($sql);
    $sentencia->bindParam(':nombres', $nombres, PDO::PARAM_STR);
    $sentencia->bindParam(':email', $email, PDO::PARAM_STR);
    $sentencia->bindParam(':id_rol', $rol, PDO::PARAM_STR);
    $sentencia->bindParam(':password_user', $password_seguro, PDO::PARAM_STR);
    $sentencia->bindParam(':fyh_creacion', $fechaHora, PDO::PARAM_STR);

    if ($sentencia->execute()) {
        session_start();
        $_SESSION['mensaje'] = "Se registro de la manera correcta";
        $_SESSION['icono'] = "success";
        header("Location: ".$URL."/view/usuarios");
        exit();
    } else {
        session_start();
        $_SESSION['mensaje'] = "Error al registrar usuario.";
        $_SESSION['icono'] = "error";
        header("Location: ".$URL."/view/usuarios/create.php");
        exit();
        
    }

