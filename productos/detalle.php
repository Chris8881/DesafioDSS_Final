<?php

// Muestra errores de PHP
error_reporting(E_ALL);

ini_set('display_errors', 1);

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

// Obtiene el ID del producto
$id = $_GET['id'];

/*
|--------------------------------------------------------------------------
| CONSULTA PRODUCTO
|--------------------------------------------------------------------------
*/

$sql = "SELECT * FROM productos
        WHERE id_producto='$id'";

$resultado = mysqli_query($conexion, $sql);

// Verifica errores SQL
if (!$resultado) {

    die(mysqli_error($conexion));
}

// Obtiene datos del producto
$producto = mysqli_fetch_assoc($resultado);

// Verifica si existe producto
if (!$producto) {

    die("Producto no encontrado");
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Detalle Producto</title>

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

            <div class="row">

                <!-- IMAGEN -->

                <div class="col-md-4 text-center p-4">

                    <img
                        src="../uploads/productos/<?php echo $producto['imagen']; ?>"
                        class="img-fluid rounded"
                        width="300">

                </div>

                <!-- INFORMACIÓN -->

                <div class="col-md-8">

                    <div class="card-body">

                        <h2>

                            <?php
                            echo $producto['nombre'];
                            ?>

                        </h2>

                        <hr>

                        <p>

                            <strong>Descripción:</strong>

                            <br>

                            <?php
                            echo $producto['descripcion'];
                            ?>

                        </p>

                        <p>

                            <strong>Marca:</strong>

                            <?php
                            echo $producto['marca'];
                            ?>

                        </p>

                        <p>

                            <strong>Categoría:</strong>

                            <?php
                            echo $producto['categoria'];
                            ?>

                        </p>

                        <p>

                            <strong>Proveedor:</strong>

                            <?php
                            echo $producto['proveedor'];
                            ?>

                        </p>

                        <p>

                            <strong>Precio:</strong>

                            $<?php
                                echo $producto['precio'];
                                ?>

                        </p>

                        <p>

                            <strong>Stock:</strong>

                            <?php
                            echo $producto['stock'];
                            ?>

                        </p>

                        <p>

                            <strong>Fecha:</strong>

                            <?php
                            echo $producto['fecha_ingreso'];
                            ?>

                        </p>

                        <p>

                            <strong>Código:</strong>

                            <?php
                            echo $producto['codigo_producto'];
                            ?>

                        </p>

                        <!-- BOTONES -->

                        <a
                            href="listar.php"
                            class="btn btn-secondary">

                            Volver

                        </a>

                        <a
                            href="editar.php?id=<?php echo $producto['id_producto']; ?>"
                            class="btn btn-warning">

                            Editar

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Bootstrap JS -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>