<?php

// Verifica si el usuario inició sesión
include("../includes/auth.php");

// Conexión a la base de datos
require_once __DIR__ . '/../config/conexion.php';

/*
|--------------------------------------------------------------------------
| OBTENER ID DEL PRODUCTO
|--------------------------------------------------------------------------
*/

$id = $_GET['id'];

/*
|--------------------------------------------------------------------------
| CONSULTA PRODUCTO
|--------------------------------------------------------------------------
*/

$sql = "SELECT * FROM productos
        WHERE id_producto = '$id'";

$resultado = mysqli_query($conexion, $sql);

// Obtiene datos del producto
$producto = mysqli_fetch_assoc($resultado);

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Editar Producto</title>

    <!-- Bootstrap -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>

<body class="bg-light">

    <!-- NAVBAR -->

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">

        <div class="container">

            <a
                class="navbar-brand"
                href="../dashboard.php">

                Inventario DSS

            </a>

            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menu">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="menu">

                <ul class="navbar-nav me-auto">

                    <li class="nav-item">

                        <a
                            class="nav-link"
                            href="../dashboard.php">

                            Dashboard

                        </a>

                    </li>

                    <li class="nav-item">

                        <a
                            class="nav-link"
                            href="../productos/listar.php">

                            Productos

                        </a>

                    </li>

                    <li class="nav-item">

                        <a
                            class="nav-link"
                            href="../productos/agregar.php">

                            Agregar

                        </a>

                    </li>

                </ul>

                <!-- USUARIO -->

                <div class="d-flex align-items-center text-white">

                    <img
                        src="../assets/img/usuarios/<?php echo $_SESSION['foto']; ?>"
                        width="40"
                        height="40"
                        class="rounded-circle me-2"
                        style="object-fit: cover;">

                    <span class="me-3">

                        <?php
                        echo $_SESSION['usuario'];
                        ?>

                    </span>

                    <a
                        href="../login/logout.php"
                        class="btn btn-danger btn-sm">

                        Salir

                    </a>

                </div>

            </div>

        </div>

    </nav>

    <!-- CONTENIDO -->

    <div class="container mt-5">

        <div class="card shadow">

            <div class="card-header bg-warning">

                <h3>Editar Producto</h3>

            </div>

            <div class="card-body">

                <!-- FORMULARIO -->

                <form
                    action="actualizar.php"
                    method="POST"
                    enctype="multipart/form-data">

                    <!-- ID OCULTO -->

                    <input
                        type="hidden"
                        name="id_producto"
                        value="<?php echo $producto['id_producto']; ?>">

                    <div class="row">

                        <!-- NOMBRE -->

                        <div class="col-md-6 mb-3">

                            <label>Nombre</label>

                            <input
                                type="text"
                                name="nombre"
                                class="form-control"
                                value="<?php echo $producto['nombre']; ?>"
                                required>

                        </div>

                        <!-- MARCA -->

                        <div class="col-md-6 mb-3">

                            <label>Marca</label>

                            <input
                                type="text"
                                name="marca"
                                class="form-control"
                                value="<?php echo $producto['marca']; ?>"
                                required>

                        </div>

                    </div>

                    <!-- DESCRIPCIÓN -->

                    <div class="mb-3">

                        <label>Descripción</label>

                        <textarea
                            name="descripcion"
                            class="form-control"
                            rows="4"
                            required><?php echo $producto['descripcion']; ?></textarea>

                    </div>

                    <div class="row">

                        <!-- CATEGORÍA -->

                        <div class="col-md-4 mb-3">

                            <label>Categoría</label>

                            <input
                                type="text"
                                name="categoria"
                                class="form-control"
                                value="<?php echo $producto['categoria']; ?>"
                                required>

                        </div>

                        <!-- PROVEEDOR -->

                        <div class="col-md-4 mb-3">

                            <label>Proveedor</label>

                            <input
                                type="text"
                                name="proveedor"
                                class="form-control"
                                value="<?php echo $producto['proveedor']; ?>"
                                required>

                        </div>

                        <!-- CÓDIGO -->

                        <div class="col-md-4 mb-3">

                            <label>Código</label>

                            <input
                                type="text"
                                name="codigo_producto"
                                class="form-control"
                                value="<?php echo $producto['codigo_producto']; ?>"
                                required>

                        </div>

                    </div>

                    <div class="row">

                        <!-- PRECIO -->

                        <div class="col-md-4 mb-3">

                            <label>Precio</label>

                            <input
                                type="number"
                                step="0.01"
                                name="precio"
                                class="form-control"
                                value="<?php echo $producto['precio']; ?>"
                                required>

                        </div>

                        <!-- STOCK -->

                        <div class="col-md-4 mb-3">

                            <label>Stock</label>

                            <input
                                type="number"
                                name="stock"
                                class="form-control"
                                value="<?php echo $producto['stock']; ?>"
                                required>

                        </div>

                        <!-- ESTADO -->

                        <div class="col-md-4 mb-3">

                            <label>Estado</label>

                            <select
                                name="estado"
                                class="form-control">

                                <option
                                    value="1"

                                    <?php
                                    if ($producto['estado'] == 1) {
                                        echo "selected";
                                    }
                                    ?>>

                                    Activo

                                </option>

                                <option
                                    value="0"

                                    <?php
                                    if ($producto['estado'] == 0) {
                                        echo "selected";
                                    }
                                    ?>>

                                    Inactivo

                                </option>

                            </select>

                        </div>

                    </div>

                    <div class="row">

                        <!-- FECHA -->

                        <div class="col-md-6 mb-3">

                            <label>Fecha Ingreso</label>

                            <input
                                type="date"
                                name="fecha_ingreso"
                                class="form-control"
                                value="<?php echo $producto['fecha_ingreso']; ?>"
                                required>

                        </div>

                        <!-- NUEVA IMAGEN -->

                        <div class="col-md-6 mb-3">

                            <label>Nueva Imagen</label>

                            <input
                                type="file"
                                name="imagen"
                                class="form-control">

                        </div>

                    </div>

                    <!-- IMAGEN ACTUAL -->

                    <div class="mb-3">

                        <img
                            src="../uploads/productos/<?php echo $producto['imagen']; ?>"
                            width="120"
                            class="rounded border">

                    </div>

                    <!-- BOTONES -->

                    <button
                        type="submit"
                        class="btn btn-success">

                        Actualizar

                    </button>

                    <a
                        href="listar.php"
                        class="btn btn-secondary">

                        Volver

                    </a>

                </form>

            </div>

        </div>

    </div>

    <!-- Bootstrap JS -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>