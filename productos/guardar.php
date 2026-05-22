<?php

// Conexión a la base de datos
require_once __DIR__ . '/../config/conexion.php';

/*
|--------------------------------------------------------------------------
| OBTENER DATOS DEL FORMULARIO
|--------------------------------------------------------------------------
*/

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

/*
|--------------------------------------------------------------------------
| SUBIR IMAGEN
|--------------------------------------------------------------------------
*/

// Nombre de la imagen
$imagen = $_FILES['imagen']['name'];

// Ruta temporal
$ruta_temporal = $_FILES['imagen']['tmp_name'];

// Ruta donde se guardará
$ruta_destino =
    "../uploads/productos/" . $imagen;

// Mueve imagen a uploads
move_uploaded_file(
    $ruta_temporal,
    $ruta_destino
);

/*
|--------------------------------------------------------------------------
| INSERTAR PRODUCTO
|--------------------------------------------------------------------------
*/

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

$resultado = mysqli_query(
    $conexion,
    $sql
);

/*
|--------------------------------------------------------------------------
| VALIDAR GUARDADO
|--------------------------------------------------------------------------
*/

if ($resultado) {

    // Regresa al listado
    header("Location: listar.php");
} else {

    // Muestra error
    echo "Error al guardar";
}
