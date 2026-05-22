<?php

// Muestra errores de PHP
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Inicia la sesión
session_start();

// Conexión a la base de datos
require_once __DIR__ . '/../config/conexion.php';

// Verifica que la petición sea POST
if ($_SERVER['REQUEST_METHOD'] != 'POST') {

    exit();
}

// Obtiene datos enviados desde el login
$usuario = $_POST['usuario'];
$clave = $_POST['clave'];

// Consulta usuario en la base de datos
$sql = "SELECT * FROM usuarios
        WHERE usuario='$usuario'
        AND clave='$clave'";

$resultado = mysqli_query($conexion, $sql);

// Verifica si encontró usuario
if (mysqli_num_rows($resultado) > 0) {

    // Obtiene datos del usuario
    $datos = mysqli_fetch_assoc($resultado);

    // Guarda datos en sesión
    $_SESSION['usuario'] = $datos['usuario'];

    $_SESSION['nombre'] = $datos['nombre_completo'];

    $_SESSION['foto'] = $datos['foto'];

    // Respuesta correcta
    echo "ok";
} else {

    // Respuesta incorrecta
    echo "error";
}
