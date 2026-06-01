<?php
define('DB_HOST',   'localhost');
define('DB_USER',   'root');
define('DB_PASS',   '');          // Tu contraseña de MySQL
define('DB_NAME',   'lmh');
define('DB_PORT',   3306);

$conexion = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

if ($conexion->connect_error) {
    die(json_encode([
        'error' => 'Error de conexión: ' . $conexion->connect_error
    ]));
}

$conexion->set_charset('utf8mb4');
?>