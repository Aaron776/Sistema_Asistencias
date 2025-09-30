<?php
include_once('../modelo/conexion.php');

if(!empty($_GET['id_asistencia'])) { // Si la variable $_GET['id_asistencia'] no esta vacia
    $id_asistencia = $_GET['id_asistencia']; 
    $sql=$conexion->query("DELETE FROM asistencia WHERE id_asistencia = $id_asistencia");

    if ($sql==true) {?>
        <script>
            $(function notificacion(){
                new PNotify({
                    title: 'CORRECTO',
                    text: 'Asistencia Eliminada Correctamente',
                    type: 'success',
                    styling: 'bootstrap3'
                });
            });
        </script>
        
<?php }else { ?>
        <script>
            $(function notificacion(){
                new PNotify({
                    title: 'INCORRECTO',
                    text: 'Error al Eliminar Asistencia',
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





