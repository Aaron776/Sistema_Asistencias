<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Asistencia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="public/estilos/estilos.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
     <!-- pNotify -->
    <link href="public/pnotify/css/pnotify.css" rel="stylesheet" />
    <link href="public/pnotify/css/pnotify.buttons.css" rel="stylesheet" />
    <link href="public/pnotify/css/custom.min.css" rel="stylesheet" />
    <!-- pnotify -->
    <script src="public/pnotify/js/jquery.min.js">
    </script>
    <script src="public/pnotify/js/pnotify.js">
    </script>
    <script src="public/pnotify/js/pnotify.buttons.js">
    </script>

</head>
<body>
    <div class="header-container">
        <h1>Registro de Asistencia</h1>
        <h2 id="fecha"></h2>
    </div>

    <div class="container">
        <a href="vista/login/login.php" class="main-btn acceso">
            <i class="fas fa-sign-in-alt"></i> Ingresar al Sistema
        </a>
        
        <div class="divider">
            <span>o</span>
        </div>
        
        <div class="form-group">
            <p>Registro Rápido</p>
            <?php 
                include ('modelo/conexion.php');
                include ('controlador/registrarAsistencia.php'); 
            ?>
            <form action="#" method="post">
                <div class="input-container">
                    <i class="fas fa-id-card input-icon"></i>
                    <input type="number" id="txtdni" maxlength="10" name="txtdni" placeholder="Ingrese su DNI" class="form-input">
                </div>
                
                <div class="btn-group">
                    <button name="btnentrada" type="submit" class="btn entrada">
                        <i class="fas fa-sign-in-alt"></i> Entrada
                    </button>
                    <button name="btnsalida" class="btn salida" type="submit" name="btnsalida">
                        <i class="fas fa-sign-out-alt"></i> Salida
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="features">
        <div class="feature">
            <i class="fas fa-clock feature-icon"></i>
            <span class="feature-text">Registro en tiempo real</span>
        </div>
        <div class="feature">
            <i class="fas fa-shield-alt feature-icon"></i>
            <span class="feature-text">Protección de datos</span>
        </div>
        <div class="feature">
            <i class="fas fa-mobile-alt feature-icon"></i>
            <span class="feature-text">Acceso móvil</span>
        </div>
        <div class="feature">
            <i class="fas fa-chart-line feature-icon"></i>
            <span class="feature-text">Reportes detallados</span>
        </div>
    </div>

    <footer>
        <p>Sistema de Asistencia Profesional &copy; 2023 | Todos los derechos reservados</p>
    </footer>

    <script>
        setInterval(() => {
            let fecha = new Date();
            let opciones = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            };
            let fechaHora = fecha.toLocaleDateString('es-ES', opciones);
            document.getElementById("fecha").textContent = fechaHora;
        }, 1000);
    </script>

    <script>
        let dni=document.getElementById('txtdni');
        dni.addEventListener('input', function(e) {
            if(this.value.length > 10) {
                this.value = this.value.slice(0, 10); // Limitar a 10 caracteres
            }else{
                this.value = this.value.replace(/[^0-9]/g, '');
            }
        });
    </script>
</body>
</html>