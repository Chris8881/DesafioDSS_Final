<?php

// Verifica si el usuario inició sesión
include("includes/auth.php");

// Conexión a la base de datos
require_once __DIR__ . '/config/conexion.php';

/*
| TOTAL PRODUCTOS
*/

$sqlProductos = "SELECT COUNT(*) AS total
                 FROM productos";

$resultadoProductos = mysqli_query(
    $conexion,
    $sqlProductos
);

$totalProductos = mysqli_fetch_assoc(
    $resultadoProductos
);

/*
|--------------------------------------------------------------------------
| PRODUCTOS ACTIVOS
|--------------------------------------------------------------------------
*/

$sqlActivos = "SELECT COUNT(*) AS activos
               FROM productos
               WHERE estado = 1";

$resultadoActivos = mysqli_query(
    $conexion,
    $sqlActivos
);

$totalActivos = mysqli_fetch_assoc(
    $resultadoActivos
);

/*
|--------------------------------------------------------------------------
| STOCK BAJO
|--------------------------------------------------------------------------
*/

$sqlStock = "SELECT COUNT(*) AS bajos
             FROM productos
             WHERE stock <= 5";

$resultadoStock = mysqli_query(
    $conexion,
    $sqlStock
);

$totalStock = mysqli_fetch_assoc(
    $resultadoStock
);

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Dashboard</title>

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
                href="dashboard.php">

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

                <!-- MENÚ -->

                <ul class="navbar-nav me-auto">

                    <li class="nav-item">

                        <a
                            class="nav-link active"
                            href="dashboard.php">

                            Dashboard

                        </a>

                    </li>

                    <li class="nav-item">

                        <a
                            class="nav-link"
                            href="productos/listar.php">

                            Productos

                        </a>

                    </li>

                    <li class="nav-item">

                        <a
                            class="nav-link"
                            href="productos/agregar.php">

                            Agregar

                        </a>

                    </li>

                </ul>

                <!-- USUARIO -->

                <div class="d-flex align-items-center text-white">

                    <img
                        src="assets/img/usuarios/<?php echo $_SESSION['foto']; ?>"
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
                        href="login/logout.php"
                        class="btn btn-danger btn-sm">

                        Salir

                    </a>

                </div>

            </div>

        </div>

    </nav>

    <!-- CONTENIDO -->

    <div class="container mt-5">

        <!-- BIENVENIDA -->

        <div class="mb-4">

            <h1>

                Bienvenido,
                <?php echo $_SESSION['nombre']; ?>

            </h1>

            <p class="text-muted">

                Sistema de Inventario de Productos

            </p>

        </div>

        <!-- TARJETAS -->

        <div class="row">

            <!-- TOTAL PRODUCTOS -->

            <div class="col-md-4 mb-4">

                <div class="card shadow border-0">

                    <div class="card-body">

                        <h5 class="text-muted">

                            Total Productos

                        </h5>

                        <h1>

                            <?php
                            echo $totalProductos['total'];
                            ?>

                        </h1>

                    </div>

                </div>

            </div>

            <!-- PRODUCTOS ACTIVOS -->

            <div class="col-md-4 mb-4">

                <div class="card shadow border-0">

                    <div class="card-body">

                        <h5 class="text-muted">

                            Productos Activos

                        </h5>

                        <h1 class="text-success">

                            <?php
                            echo $totalActivos['activos'];
                            ?>

                        </h1>

                    </div>

                </div>

            </div>

            <!-- STOCK BAJO -->

            <div class="col-md-4 mb-4">

                <div class="card shadow border-0">

                    <div class="card-body">

                        <h5 class="text-muted">

                            Stock Bajo

                        </h5>

                        <h1 class="text-danger">

                            <?php
                            echo $totalStock['bajos'];
                            ?>

                        </h1>

                    </div>

                </div>

            </div>

        </div>

        <!-- ACCESOS RÁPIDOS -->

        <div class="card shadow border-0">

            <div class="card-body">

                <h4 class="mb-4">

                    Accesos Rápidos

                </h4>

                <a
                    href="productos/listar.php"
                    class="btn btn-primary">

                    Ver Productos

                </a>

                <a
                    href="productos/agregar.php"
                    class="btn btn-success">

                    Agregar Producto

                </a>

                <a
                    href="pdf/reporte_productos.php"
                    class="btn btn-danger"
                    target="_blank">

                    Descargar PDF

                </a>

                <a
                    href="login/logout.php"
                    class="btn btn-dark">

                    Cerrar Sesión

                </a>

            </div>

        </div>

    </div>

    <!-- Bootstrap JS -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>