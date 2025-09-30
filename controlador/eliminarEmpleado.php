<?php
include_once('../modelo/conexion.php');

if(isset($_GET['id_empleado'])==true) { // Si la variable $_GET['id_empleado'] existe o esta definida (cosa que si lo esta porque envio el id en la URL medainte el boton de eliminar ) 
    $id_empleado=$_GET['id_empleado']; // Guardamos el id en una variable
    $sql=$conexion->query("DELETE FROM empleado WHERE id_empleado = $id_empleado"); // Eliminamos el empleado

    if ($sql==true) {?> <!-- Si se elimino el empleado correctamente, basicamente si la variable $sql es verdadera  o retorna true -->
        <script>
            $(function notificacion(){
                new PNotify({
                    title: 'CORRECTO',
                    text: 'Empleado Eliminado Correctamente',
                    type: 'success',
                    styling: 'bootstrap3'
                });
            });
        </script>
        
<?php }else { ?> <!-- Si no se elimino el empleado , basicamente si la variable $sql es falsa o retorna false -->
        <script>
            $(function notificacion(){
                new PNotify({
                    title: 'INCORRECTO',
                    text: 'Error al Eliminar Empleado',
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





