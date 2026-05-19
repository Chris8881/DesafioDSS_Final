<?php

require_once __DIR__ . '/../config/conexion.php';


$id_producto = $_POST['id_producto'];

$nombre = $_POST['nombre'];
$descripcion = $_POST['descripcion'];
$marca = $_POST['marca'];
$categoria = $_POST['categoria'];
$proveedor = $_POST['proveedor'];
$precio = $_POST['precio'];
$stock = $_POST['stock'];
$fecha_ingreso = $_POST['fecha_ingreso'];
$estado = $_POST['estado'];
$codigo_producto = $_POST['codigo_producto'];


$sqlImagen = "SELECT imagen FROM productos
              WHERE id_producto='$id_producto'";

$resultadoImagen = mysqli_query($conexion, $sqlImagen);

$datosImagen = mysqli_fetch_assoc($resultadoImagen);

$imagen_actual = $datosImagen['imagen'];


if ($_FILES['imagen']['name'] != "") {

    $nueva_imagen = $_FILES['imagen']['name'];

    $ruta_temporal = $_FILES['imagen']['tmp_name'];

    $ruta_destino = "../uploads/productos/" . $nueva_imagen;

    move_uploaded_file($ruta_temporal, $ruta_destino);
} else {

    $nueva_imagen = $imagen_actual;
}


$sql = "UPDATE productos SET

nombre='$nombre',
descripcion='$descripcion',
marca='$marca',
categoria='$categoria',
proveedor='$proveedor',
precio='$precio',
stock='$stock',
fecha_ingreso='$fecha_ingreso',
estado='$estado',
imagen='$nueva_imagen',
codigo_producto='$codigo_producto'

WHERE id_producto='$id_producto'
";

$resultado = mysqli_query($conexion, $sql);

if ($resultado) {

    header("Location: listar.php");
} else {

    echo "Error al actualizar: " . mysqli_error($conexion);
}
