<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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

                        <form id="frmLogin">

                            <div class="mb-3">
                                <label>Usuario</label>
                                <input type="text" name="usuario" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label>Contraseña</label>
                                <input type="password" name="clave" class="form-control">
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                Ingresar
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
        $("#frmLogin").submit(function(e) {

            e.preventDefault();

            $.ajax({

                url: "validar.php",
                type: "POST",
                data: $(this).serialize(),

                success: function(response) {

                    if (response == "ok") {

                        window.location = "../dashboard.php";

                    } else {

                        alert("Usuario o contraseña incorrectos");

                    }

                }

            });

        });
    </script>

</body>

</html>