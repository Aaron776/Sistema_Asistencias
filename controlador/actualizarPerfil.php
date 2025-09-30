<?php
include_once('../modelo/conexion.php');

if (isset($_POST['btnactualizar'])) {
    if (!empty($_POST['txtid'])  && !empty($_POST['txtnombre']) && !empty($_POST['txtapellido']) && !empty($_POST['txtusuario'])) {
        $id_usuario = $_POST['txtid'];
        $nombre = $_POST['txtnombre'];
        $apellido = $_POST['txtapellido'];
        $usuario = $_POST['txtusuario'];

        $sql = $conexion->query("SELECT COUNT(*) AS total FROM usuario WHERE usuario = '$usuario' AND id_usuario != '$id_usuario'");
        if ($sql->fetch_object()->total > 0) { ?>
            <script>
                $(function notificacion() {
                    new PNotify({
                        title: 'ERROR',
                        text: 'El nombre de usuario ya existe',
                        type: 'error',
                        styling: 'bootstrap3'
                    });
                });
            </script>
            <?php
        } else {
            $modificar = $conexion->query("UPDATE usuario SET nombre = '$nombre', apellido = '$apellido', usuario = '$usuario' WHERE id_usuario = '$id_usuario'");
            if ($modificar == true) { ?>
                <script>
                    $(function notificacion() {
                        new PNotify({
                            title: 'EXITO',
                            text: 'Datos del usuario actualizados correctamente',
                            type: 'success',
                            styling: 'bootstrap3'
                        });
                    });
                </script>
            <?php } else { ?>
                <script>
                    $(function notificacion() {
                        new PNotify({
                            title: 'ERROR',
                            text: 'Error al actualizar los datos del usuario',
                            type: 'error',
                            styling: 'bootstrap3'
                        });
                    });
                </script>
            <?php } ?>
            <script>
                setTimeout(function() {
                    window.history.replaceState(null, null, window.location.pathname);
                }, 0);
            </script>
    <?php
        }
    }
}
?>