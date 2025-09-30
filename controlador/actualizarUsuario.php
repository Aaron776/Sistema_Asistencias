<?php
include_once('../modelo/conexion.php');

if (isset($_POST['btnactualizar'])) {
    if (!empty($_POST['txtusuario'])  && !empty($_POST['txtnombre']) && !empty($_POST['txtapellido']) && !empty($_POST['id_usuario'])) {
        $id_usuario = $_POST['id_usuario'];
        $usuario = $_POST['txtusuario'];
        $nombre = $_POST['txtnombre'];
        $apellido = $_POST['txtapellido'];

        $sql=$conexion->query("SELECT COUNT(*) AS total FROM usuario WHERE usuario = '$usuario' AND id_usuario != '$id_usuario'"); // Verificar si el usuario ya existe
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
            $modificar =$conexion->query("UPDATE usuario SET nombre = '$nombre', apellido = '$apellido', usuario = '$usuario' WHERE id_usuario = '$id_usuario'");
            if ($modificar==true) { ?>
                <script>
                    $(function notificacion(){
                        new PNotify({
                            title: 'EXITO',
                            text: 'Usuario actualizado correctamente',
                            type: 'success',
                            styling: 'bootstrap3'
                        });
                    });
                </script>
            <?php }else{ ?>
                <script>
                    $(function notificacion(){
                        new PNotify({
                            title: 'ERROR',
                            text: 'Error al actualizar el usuario',
                            type: 'error',
                            styling: 'bootstrap3'
                        });
                    });
                </script>
            <?php } ?>
            <script>
                setTimeout(function(){
                    window.history.replaceState(null, null, window.location.pathname);
                },0);
            </script>
            <?php
        }
    }
}
?>

