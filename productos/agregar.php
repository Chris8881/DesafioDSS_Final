<?php

// Verifica si el usuario inició sesión
include("../includes/auth.php");

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Agregar Producto</title>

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
                            href="listar.php">
                            Productos
                        </a>

                    </li>

                </ul>

                <!-- Usuario -->

                <div class="d-flex align-items-center text-white">

                    <img
                        src="../assets/img/usuarios/<?php echo $_SESSION['foto']; ?>"
                        width="40"
                        height="40"
                        class="rounded-circle me-2"
                        style="object-fit: cover;">

                    <span class="me-3">

                        <?php
                        echo $_SESSION['nombre'];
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

    <div class="container mt-5">

        <div class="card shadow">

            <div class="card-header bg-primary text-white">

                <h3>Agregar Producto</h3>

            </div>

            <div class="card-body">

                <!-- Formulario -->

                <form
                    action="guardar.php"
                    method="POST"
                    enctype="multipart/form-data">

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label>Nombre</label>

                            <input
                                type="text"
                                name="nombre"
                                class="form-control"
                                required>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>Marca</label>

                            <input
                                type="text"
                                name="marca"
                                class="form-control"
                                required>

                        </div>

                    </div>

                    <div class="mb-3">

                        <label>Descripción</label>

                        <textarea
                            name="descripcion"
                            class="form-control"
                            rows="4"
                            required></textarea>

                    </div>

                    <div class="row">

                        <div class="col-md-4 mb-3">

                            <label>Categoría</label>

                            <select
                                name="categoria"
                                class="form-control"
                                required>

                                <option value="">
                                    Seleccione
                                </option>

                                <option>
                                    Periféricos
                                </option>

                                <option>
                                    Monitores
                                </option>

                                <option>
                                    Audio
                                </option>

                                <option>
                                    Gaming
                                </option>

                                <option>
                                    Componentes
                                </option>

                            </select>

                        </div>

                        <div class="col-md-4 mb-3">

                            <label>Proveedor</label>

                            <input
                                type="text"
                                name="proveedor"
                                class="form-control"
                                required>

                        </div>

                        <div class="col-md-4 mb-3">

                            <label>Código Producto</label>

                            <input
                                type="text"
                                name="codigo_producto"
                                class="form-control"
                                required>

                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-4 mb-3">

                            <label>Precio</label>

                            <input
                                type="number"
                                step="0.01"
                                name="precio"
                                class="form-control"
                                required>

                        </div>

                        <div class="col-md-4 mb-3">

                            <label>Stock</label>

                            <input
                                type="number"
                                name="stock"
                                class="form-control"
                                required>

                        </div>

                        <div class="col-md-4 mb-3">

                            <label>Estado</label>

                            <select
                                name="estado"
                                class="form-control"
                                required>

                                <option value="1">
                                    Activo
                                </option>

                                <option value="0">
                                    Inactivo
                                </option>

                            </select>

                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label>Fecha Ingreso</label>

                            <input
                                type="date"
                                name="fecha_ingreso"
                                class="form-control"
                                required>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>Imagen</label>

                            <input
                                type="file"
                                name="imagen"
                                class="form-control"
                                required>

                        </div>

                    </div>

                    <!-- BOTONES -->

                    <button
                        type="submit"
                        class="btn btn-success">

                        Guardar Producto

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