<?php

include("../includes/auth.php");

require_once __DIR__ . '/../config/conexion.php';


if (!isset($_GET['id'])) {

    die("ID no recibido");
}

$id = $_GET['id'];


$sqlImagen = "SELECT imagen
              FROM productos
              WHERE id_producto='$id'";

$resultadoImagen = mysqli_query($conexion, $sqlImagen);

$datosImagen = mysqli_fetch_assoc($resultadoImagen);

$rutaImagen = "../uploads/productos/" . $datosImagen['imagen'];

if (file_exists($rutaImagen)) {

    unlink($rutaImagen);
}


$sql = "DELETE FROM productos
        WHERE id_producto='$id'";

$resultado = mysqli_query($conexion, $sql);

if ($resultado) {

    header("Location: listar.php");
} else {

    echo "Error al eliminar: " . mysqli_error($conexion);
}
