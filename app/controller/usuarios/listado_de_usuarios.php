<?php

$sql_usuarios = "SELECT U.id_usuario, U.nombres, U.email, R.rol
                 FROM tb_usuarios AS U
                 INNER JOIN tb_roles AS R ON U.id_rol = R.id_rol
                 WHERE U.estado = 1
                 ORDER BY U.id_usuario ASC";
  $query_usuarios = $pdo->prepare($sql_usuarios);
  $query_usuarios->execute();
  // Recupera los resultados de la consulta
  $usuarios_datos = $query_usuarios->fetchAll(PDO::FETCH_ASSOC);
