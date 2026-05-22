<?php

// Verifica si el usuario inició sesión
include("../includes/auth.php");

// Conexión a la base de datos
require_once __DIR__ . '/../config/conexion.php';

/*
|--------------------------------------------------------------------------
| VALIDAR ID
|--------------------------------------------------------------------------
*/

if (!isset($_GET['id'])) {

    die("ID no recibido");
}

// Obtiene ID del producto
$id = $_GET['id'];

/*
|--------------------------------------------------------------------------
| OBTENER IMAGEN DEL PRODUCTO
|--------------------------------------------------------------------------
|
| Se busca el nombre de la imagen
| para eliminarla de la carpeta uploads.
|
*/

$sqlImagen = "SELECT imagen
              FROM productos
              WHERE id_producto='$id'";

$resultadoImagen = mysqli_query(
    $conexion,
    $sqlImagen
);

$datosImagen = mysqli_fetch_assoc(
    $resultadoImagen
);

// Ruta completa de la imagen
$rutaImagen =
    "../uploads/productos/" .
    $datosImagen['imagen'];

/*
|--------------------------------------------------------------------------
| ELIMINAR IMAGEN
|--------------------------------------------------------------------------
*/

if (file_exists($rutaImagen)) {

    unlink($rutaImagen);
}

/*
|--------------------------------------------------------------------------
| ELIMINAR PRODUCTO
|--------------------------------------------------------------------------
*/

$sql = "DELETE FROM productos
        WHERE id_producto='$id'";

$resultado = mysqli_query(
    $conexion,
    $sql
);

/*
|--------------------------------------------------------------------------
| VALIDAR ELIMINACIÓN
|--------------------------------------------------------------------------
*/

if ($resultado) {

    // Regresa al listado
    header("Location: listar.php");
} else {

    // Muestra error SQL
    echo "Error al eliminar: "
        . mysqli_error($conexion);
}
