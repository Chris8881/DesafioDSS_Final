<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "inventario_productos_dss";

$conexion = mysqli_connect(
    $host,
    $user,
    $password,
    $database
);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
