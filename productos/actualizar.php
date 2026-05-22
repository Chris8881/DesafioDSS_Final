<?php

// Conexión a la base de datos
require_once __DIR__ . '/../config/conexion.php';

// Obtiene el ID del producto
$id_producto = $_POST['id_producto'];

// Obtiene datos del formulario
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
| OBTENER IMAGEN ACTUAL
|--------------------------------------------------------------------------
*/

$sqlImagen = "SELECT imagen
              FROM productos
              WHERE id_producto='$id_producto'";

$resultadoImagen = mysqli_query($conexion, $sqlImagen);

$datosImagen = mysqli_fetch_assoc($resultadoImagen);

$imagen_actual = $datosImagen['imagen'];

/*
|--------------------------------------------------------------------------
| VALIDAR NUEVA IMAGEN
|--------------------------------------------------------------------------
*/

if ($_FILES['imagen']['name'] != "") {

    // Nombre nueva imagen
    $nueva_imagen = $_FILES['imagen']['name'];

    // Ruta temporal
    $ruta_temporal = $_FILES['imagen']['tmp_name'];

    // Ruta destino
    $ruta_destino =
        "../uploads/productos/" . $nueva_imagen;

    // Mueve imagen a carpeta
    move_uploaded_file(
        $ruta_temporal,
        $ruta_destino
    );
} else {

    // Mantiene imagen actual
    $nueva_imagen = $imagen_actual;
}

/*
|--------------------------------------------------------------------------
| ACTUALIZAR PRODUCTO
|--------------------------------------------------------------------------
*/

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

/*
|--------------------------------------------------------------------------
| VALIDAR ACTUALIZACIÓN
|--------------------------------------------------------------------------
*/

if ($resultado) {

    // Redirige al listado
    header("Location: listar.php");
} else {

    // Muestra error
    echo "Error al actualizar: "
        . mysqli_error($conexion);
}
