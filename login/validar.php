<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

require_once __DIR__ . '/../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    exit();
}

$usuario = $_POST['usuario'];
$clave = $_POST['clave'];

$sql = "SELECT * FROM usuarios
        WHERE usuario='$usuario'
        AND clave='$clave'";

$resultado = mysqli_query($conexion, $sql);

if (mysqli_num_rows($resultado) > 0) {

    $datos = mysqli_fetch_assoc($resultado);

    $_SESSION['usuario'] = $datos['usuario'];
    $_SESSION['nombre'] = $datos['nombre_completo'];
    $_SESSION['foto'] = $datos['foto'];

    echo "ok";
} else {

    echo "error";
}
