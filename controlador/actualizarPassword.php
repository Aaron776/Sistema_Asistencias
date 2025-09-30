<?php
include_once('../modelo/conexion.php');

if (isset($_POST['btnactualizar'])) {
    if (!empty($_POST['txtid']) && !empty($_POST['txtpassword']) && !empty($_POST['txtpassword_nueva'])) {

        $id_usuario       = $_POST['txtid'];
        $password_actual  = md5($_POST['txtpassword']);       // Contraseña actual en md5
        $password_nueva   = md5($_POST['txtpassword_nueva']); // Nueva contraseña en md5

        // Verificar si la contraseña actual es correcta
        $verificarClaveActual = $conexion->query("
            SELECT password 
            FROM usuario 
            WHERE id_usuario = '$id_usuario' 
              AND password = '$password_actual'
        ");

        $resultado = $verificarClaveActual->fetch_object();

        if ($resultado) {
            // La contraseña actual es correcta → actualizar
            $sql = $conexion->query("UPDATE usuario SET password = '$password_nueva' WHERE id_usuario = '$id_usuario'");

            if ($sql) { ?>
                <script>
                    $(function notificacion() {
                        new PNotify({
                            title: 'CORRECTO',
                            text: 'La contraseña se ha actualizado correctamente',
                            type: 'success',
                            styling: 'bootstrap3'
                        });
                    });
                </script>
            <?php } else { ?>
                <script>
                    $(function notificacion() {
                        new PNotify({
                            title: 'INCORRECTO',
                            text: 'La contraseña no se ha actualizado',
                            type: 'error',
                            styling: 'bootstrap3'
                        });
                    });
                </script>
            <?php }
        } else { ?>
            <script>
                $(function notificacion() {
                    new PNotify({
                        title: 'INCORRECTO',
                        text: 'La contraseña actual es incorrecta',
                        type: 'error',
                        styling: 'bootstrap3'
                    });
                });
            </script>
        <?php }
    } else { ?>
        <script>
            $(function notificacion() {
                new PNotify({
                    title: 'INCORRECTO',
                    text: 'Todos los campos son obligatorios',
                    type: 'error',
                    styling: 'bootstrap3'
                });
            });
        </script>
    <?php }
}
?>
