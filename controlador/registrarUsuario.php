<?php
include_once('../modelo/conexion.php');

if (isset($_POST['btnregistrar'])) {
    if (!empty($_POST['txtusuario']) && !empty($_POST['txtpassword']) && !empty($_POST['txtnombre']) && !empty($_POST['txtapellido'])) {
        $nombre = $_POST['txtnombre'];
        $apellido = $_POST['txtapellido'];
        $usuario = $_POST['txtusuario'];
        $password = md5($_POST['txtpassword']);

        $sql=$conexion->query("SELECT COUNT(*) AS total FROM usuario WHERE usuario = '$usuario'");
        if($sql->fetch_object()->total > 0){?> 
            <script>
                $(function notificacion(){
                    new PNotify({
                        title: 'ERROR',
                        text: 'El usuario <?php echo $usuario; ?> ya se encuentra registrado',
                        type: 'error',
                        styling: 'bootstrap3'
                    });
                });
            </script>
            <?php
        }else{
            $sql =$conexion->query("INSERT INTO usuario (nombre, apellido, usuario, password) VALUES ('$nombre', '$apellido', '$usuario', '$password')");
            if ($sql==true) { ?>
                <script>
                    $(function notificacion(){
                        new PNotify({
                            title: 'EXITO',
                            text: 'Usuario registrado correctamente',
                            type: 'success',
                            styling: 'bootstrap3'
                        });
                    });
                </script>
            <?php }
        }  
    } else { ?>
        <script>
            $(function notificacion(){
                new PNotify({
                    title: 'ERROR',
                    text: 'Error al Registrar al Usuario',
                    type: 'error',
                    styling: 'bootstrap3'
                });
            });
        </script>
    <?php }?>
    <script>
        setTimeout(function(){
            window.history.replaceState(null, null, window.location.pathname);
        },0);
    </script>
<?php } 
