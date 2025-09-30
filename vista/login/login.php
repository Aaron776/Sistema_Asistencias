<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Inicio de Sesión - Sistema de Asistencia</title>

    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap" rel="stylesheet">
    <link href="https://tresplazas.com/web/img/big_punto_de_venta.png" rel="shortcut icon">
</head>

<body>
    <div class="container">
        <div class="img">
            <img src="img/bg.svg" alt="Ilustración de inicio de sesión">
        </div>
        <div class="login-content">
            <form method="POST" action="">
                <div class="login-header">
                    <img src="img/avatar.svg" alt="Avatar de usuario">
                    <h2>BIENVENIDO</h2>
                    <p>Ingrese sus credenciales para acceder al sistema</p>
                    <?php
                    include "../../modelo/conexion.php";
                    include "../../controlador/login.php";
                    ?>
                </div>
                <div class="input-div">
                    <div class="i">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="div">
                        <input id="usuario" type="text" class="input" name="usuario" title="Ingrese su nombre de usuario" value="" placeholder=" ">
                        <h5>Usuario</h5>
                    </div>
                </div>

                <div class="input-div">
                    <div class="i">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="div">
                        <input type="password" id="input" class="input" name="password" title="Ingrese su clave para ingresar" autocomplete="current-password" placeholder=" ">
                        <h5>Contraseña</h5>
                    </div>
                    <div class="view">
                        <i class="fas fa-eye verPassword" onclick="vista()" id="verPassword"></i>
                    </div>
                </div>

                <div class="forgot-password">
                    <a href="">Olvidé mi contraseña</a>
                </div>

                <input name="btningresar" class="btn" title="Click para ingresar" type="submit" value="INICIAR SESIÓN">

                <div class="system-info">
                    <p>Sistema de Asistencia</p>
                    <p>v2.5.1</p>
                </div>
            </form>
        </div>
    </div>

    <script src="js/fontawesome.js"></script>
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.js"></script>
    <script src="js/bootstrap.bundle.js"></script>

    <script>
        // Función para alternar la visibilidad de la contraseña
        function vista() {
            const passwordInput = document.getElementById('input');
            const eyeIcon = document.getElementById('verPassword');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }

        // Mejora de la experiencia del usuario al cargar la página
        document.addEventListener('DOMContentLoaded', function() {
            // Enfocar automáticamente el campo de usuario
            document.getElementById('usuario').focus();

            // Añadir animación sutil al contenedor
            const container = document.querySelector('.container');
            setTimeout(() => {
                container.style.transform = 'translateY(0)';
                container.style.opacity = '1';
            }, 100);

            // Configurar estilos iniciales para la animación
            container.style.transform = 'translateY(20px)';
            container.style.opacity = '0';
            container.style.transition = 'transform 0.5s ease, opacity 0.5s ease';
        });
    </script>
</body>

</html>