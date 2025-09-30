<?php
include_once('../modelo/conexion.php');

if(isset($_GET['id_usuario'])==true) { // Si la variable $_GET['id_usuario'] existe o esta definida (cosa que si lo esta porque envio el id en la URL medainte el boton de eliminar ) 
    $id_usuario = $_GET['id_usuario']; // Guardamos el id en una variable
    $sql=$conexion->query("DELETE FROM usuario WHERE id_usuario = $id_usuario"); // Eliminamos el usuario

    if ($sql==true) {?> <!-- Si se elimino el usuario correctamente, basicamente si la variable $sql es verdadera  o retorna true -->
        <script>
            $(function notificacion(){
                new PNotify({
                    title: 'CORRECTO',
                    text: 'Usuario Eliminado Correctamente',
                    type: 'success',
                    styling: 'bootstrap3'
                });
            });
        </script>
        
<?php }else { ?> <!-- Si no se elimino el usuario , basicamente si la variable $sql es falsa o retorna false -->
        <script>
            $(function notificacion(){
                new PNotify({
                    title: 'INCORRECTO',
                    text: 'Error al Eliminar Usuario',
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





