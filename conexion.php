<?php
$servidor = "localhost";
$usuario = "root";
$password = "";
$bd = "bd_ev2";

$conexion = new mysqli($servidor, $usuario, $password, $bd);

if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

$conexion->set_charset("utf8");
?>