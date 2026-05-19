<?php

require_once __DIR__ . '/../config/conexion.php';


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


$imagen = $_FILES['imagen']['name'];

$ruta_temporal = $_FILES['imagen']['tmp_name'];

$ruta_destino = "../uploads/productos/" . $imagen;

move_uploaded_file($ruta_temporal, $ruta_destino);


$sql = "INSERT INTO productos(

nombre,
descripcion,
marca,
categoria,
proveedor,
precio,
stock,
fecha_ingreso,
estado,
imagen,
codigo_producto

)

VALUES(

'$nombre',
'$descripcion',
'$marca',
'$categoria',
'$proveedor',
'$precio',
'$stock',
'$fecha_ingreso',
'$estado',
'$imagen',
'$codigo_producto'

)";

$resultado = mysqli_query($conexion, $sql);

if ($resultado) {

    header("Location: listar.php");
} else {

    echo "Error al guardar";
}
