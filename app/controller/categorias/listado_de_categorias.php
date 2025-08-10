<?php

  $sql_categorias = "SELECT * FROM tb_categorias WHERE estado=1";
  $query_categorias = $pdo->prepare($sql_categorias);
  $query_categorias->execute();
  // Recupera los resultados de la consulta
  $categorias_datos = $query_categorias->fetchAll(PDO::FETCH_ASSOC);
