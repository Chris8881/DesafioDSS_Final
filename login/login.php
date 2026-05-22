<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Login</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>

<body class="bg-dark">

    <div class="container">

        <div class="row justify-content-center mt-5">

            <div class="col-md-4">

                <div class="card shadow">

                    <div class="card-header text-center">

                        <h3>Iniciar Sesión</h3>

                    </div>

                    <div class="card-body">

                        <!-- Formulario Login -->

                        <form id="frmLogin">

                            <div class="mb-3">

                                <label>Usuario</label>

                                <input
                                    type="text"
                                    name="usuario"
                                    class="form-control"
                                    required>

                            </div>

                            <div class="mb-3">

                                <label>Contraseña</label>

                                <input
                                    type="password"
                                    name="clave"
                                    class="form-control"
                                    required>

                            </div>

                            <button
                                type="submit"
                                class="btn btn-primary w-100">

                                Ingresar

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Evento submit del formulario
        $("#frmLogin").submit(function(e) {

            // Evita recargar la página
            e.preventDefault();

            $.ajax({

                // Archivo que valida login
                url: "validar.php",

                type: "POST",

                // Envía datos del formulario
                data: $(this).serialize(),

                success: function(response) {

                    // Login correcto
                    if (response == "ok") {

                        window.location =
                            "../dashboard.php";

                    } else {

                        // Error de login
                        Swal.fire({

                            icon: 'error',

                            title: 'Error',

                            text: 'Usuario o contraseña incorrectos'

                        });

                    }

                }

            });

        });
    </script>

</body>

</html>