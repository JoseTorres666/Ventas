<?php
define('SERVIDOR','localhost:3307');
define('USUARIO','root');
define('PASSWORD','');
define('BD','sistemadeventas');

$servidor = "mysql:dbname=".BD.";host=".SERVIDOR;

try {
    $pdo = new PDO($servidor, USUARIO, PASSWORD, array(
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
    ));
    
    // 🔧 ACTIVA EL MANEJO DE ERRORES
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    //echo "Se conectó a la base de datos";
} catch (PDOException $e) {
    echo "No se conectó a la base de datos: " . $e->getMessage();
}

$URL = "http://localhost/ventas";

date_default_timezone_set("America/Caracas");
$fechaHora = date("Y-m-d H:i:s");

