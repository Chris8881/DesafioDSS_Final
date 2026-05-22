<?php

// Verifica sesión del usuario
include("../includes/auth.php");

// Conexión a la base de datos
require_once __DIR__ . '/../config/conexion.php';

/*
|--------------------------------------------------------------------------
| CONSULTA PRODUCTOS
|--------------------------------------------------------------------------
*/

$sql = "SELECT * FROM productos";

$resultado = mysqli_query(
    $conexion,
    $sql
);

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Productos</title>

    <!-- Bootstrap -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- DataTables -->

    <link
        rel="stylesheet"
        href="https://cdn.datatables.net/2.0.7/css/dataTables.bootstrap5.css">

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

                <!-- MENÚ -->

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
                            class="nav-link active"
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

        <div class="d-flex justify-content-between mb-3">

            <h2>Inventario de Productos</h2>

            <a
                href="agregar.php"
                class="btn btn-primary">

                Nuevo Producto

            </a>

        </div>

        <div class="card shadow">

            <div class="card-body">

                <table
                    id="tablaProductos"
                    class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">

                        <tr>

                            <th>ID</th>

                            <th>Imagen</th>

                            <th>Nombre</th>

                            <th>Marca</th>

                            <th>Categoría</th>

                            <th>Precio</th>

                            <th>Stock</th>

                            <th>Estado</th>

                            <th>Acciones</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php
                        while (
                            $fila =
                            mysqli_fetch_assoc($resultado)
                        ) {
                        ?>

                            <tr>

                                <!-- ID -->

                                <td>

                                    <?php
                                    echo $fila['id_producto'];
                                    ?>

                                </td>

                                <!-- IMAGEN -->

                                <td>

                                    <img
                                        src="../uploads/productos/<?php echo $fila['imagen']; ?>"
                                        width="70"
                                        class="rounded border">

                                </td>

                                <!-- NOMBRE -->

                                <td>

                                    <?php
                                    echo $fila['nombre'];
                                    ?>

                                </td>

                                <!-- MARCA -->

                                <td>

                                    <?php
                                    echo $fila['marca'];
                                    ?>

                                </td>

                                <!-- CATEGORÍA -->

                                <td>

                                    <?php
                                    echo $fila['categoria'];
                                    ?>

                                </td>

                                <!-- PRECIO -->

                                <td>

                                    $
                                    <?php
                                    echo $fila['precio'];
                                    ?>

                                </td>

                                <!-- STOCK -->

                                <td>

                                    <?php
                                    echo $fila['stock'];
                                    ?>

                                </td>

                                <!-- ESTADO -->

                                <td>

                                    <?php

                                    if (
                                        $fila['estado'] == 1
                                    ) {

                                        echo "
                                        <span class='badge bg-success'>
                                            Activo
                                        </span>";
                                    } else {

                                        echo "
                                        <span class='badge bg-danger'>
                                            Inactivo
                                        </span>";
                                    }

                                    ?>

                                </td>

                                <!-- BOTONES -->

                                <td>

                                    <!-- VER -->

                                    <a
                                        href="detalle.php?id=<?php echo $fila['id_producto']; ?>"
                                        class="btn btn-info btn-sm">

                                        Ver

                                    </a>

                                    <!-- EDITAR -->

                                    <a
                                        href="editar.php?id=<?php echo $fila['id_producto']; ?>"
                                        class="btn btn-warning btn-sm">

                                        Editar

                                    </a>

                                    <!-- ELIMINAR -->

                                    <button
                                        class="btn btn-danger btn-sm btnEliminar"
                                        data-id="<?php echo $fila['id_producto']; ?>">

                                        Eliminar

                                    </button>

                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- jQuery -->

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Bootstrap -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- DataTables -->

    <script src="https://cdn.datatables.net/2.0.7/js/dataTables.js"></script>

    <script src="https://cdn.datatables.net/2.0.7/js/dataTables.bootstrap5.js"></script>

    <!-- SweetAlert -->

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Inicializa DataTable
        new DataTable('#tablaProductos');

        /*
        |--------------------------------------------------------------------------
        | ELIMINAR PRODUCTO
        |--------------------------------------------------------------------------
        */

        $('.btnEliminar').click(function() {

            // Obtiene ID del producto
            let id = $(this).data('id');

            Swal.fire({

                title: '¿Eliminar producto?',

                text: 'Esta acción no se puede deshacer',

                icon: 'warning',

                showCancelButton: true,

                confirmButtonColor: '#d33',

                cancelButtonColor: '#3085d6',

                confirmButtonText: 'Sí, eliminar',

                cancelButtonText: 'Cancelar'

            }).then((result) => {

                // Si confirma
                if (result.isConfirmed) {

                    window.location =
                        "eliminar.php?id=" + id;

                }

            });

        });
    </script>

</body>

</html>