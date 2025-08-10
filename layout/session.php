<?php
//include('../app/config.php');
session_start();
if(isset($_SESSION['session_email'])){
  //echo "si existe";
  $email_session = $_SESSION['session_email'];
  $sql = "SELECT * FROM tb_usuarios WHERE email = :email";
  $query = $pdo->prepare($sql);
  // Enlaza las variables a los parámetros de la consulta
  $query->bindParam(':email', $email_session, PDO::PARAM_STR);
  // Ejecuta la consulta
  $query->execute();
  // Recupera los resultados de la consulta
  $usuarios = $query->fetchAll(PDO::FETCH_ASSOC);
  foreach ($usuarios as $usuario) {
    $id_usuario_sesion = $usuario['id_usuario'];
    $nombres_session    = $usuario['nombres'];
    $_SESSION['id_usuario'] = $id_usuario_sesion;
    $_SESSION['id_rol']     = $usuario['id_rol'];

    // Consulta para obtener el nombre del rol
    $sqlRol = "SELECT rol FROM tb_roles WHERE id_rol = :id_rol";
    $queryRol = $pdo->prepare($sqlRol);
    $queryRol->bindParam(':id_rol', $usuario['id_rol'], PDO::PARAM_INT);
    $queryRol->execute();
    $rolData = $queryRol->fetch(PDO::FETCH_ASSOC);

    $_SESSION['rol'] = $rolData['rol']; // Aquí ya tendrás "Administrador", "Usuario", etc.
}

}else{
  echo "no existe";
  header('Location: '.$URL.'/view/login/index.php');
}

