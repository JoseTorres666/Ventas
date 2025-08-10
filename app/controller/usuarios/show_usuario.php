<?php

$id_usuario_get = $_GET['id'];
$sql_usuarios = "SELECT U.id_usuario,U.nombres, U.email,R.rol
                 FROM tb_usuarios AS U
                 INNER JOIN tb_roles AS R ON U.id_rol = R.id_rol 
                 WHERE id_usuario = $id_usuario_get
                 ORDER BY u.id_usuario ASC";
$query_usuarios = $pdo->prepare($sql_usuarios);
$query_usuarios->execute();
$usuarios_datos = $query_usuarios->fetchAll(PDO::FETCH_ASSOC);

foreach($usuarios_datos as $usuarios_dato){
    $nombres = $usuarios_dato['nombres'];
    $email = $usuarios_dato['email'];
    $rol = $usuarios_dato['rol'];
}