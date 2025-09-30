<?php
include_once('../modelo/conexion.php');

if(isset($_GET['id_cargo'])==true) { // Si la variable $_GET['id_cargo'] existe o esta definida (cosa que si lo esta porque envio el id en la URL medainte el boton de eliminar ) 
    $id_cargo=$_GET['id_cargo']; // Guardamos el id en una variable
    $nombre=$_GET['nombre'];
    $sql=$conexion->query("DELETE FROM cargo WHERE id_cargo = $id_cargo"); // Eliminamos el cargo

    if ($sql==true) {?> <!-- Si se elimino el cargo correctamente, basicamente si la variable $sql es verdadera  o retorna true -->
        <script>
            $(function notificacion(){
                new PNotify({
                    title: 'CORRECTO',
                    text: 'El Cargo <?php echo $nombre; ?> Fue Eliminado Correctamente',
                    type: 'success',
                    styling: 'bootstrap3'
                });
            });
        </script>
        
<?php }else { ?> <!-- Si no se elimino el cargo , basicamente si la variable $sql es falsa o retorna false -->
        <script>
            $(function notificacion(){
                new PNotify({
                    title: 'INCORRECTO',
                    text: 'Error al Eliminar el Cargo <?php echo $nombre; ?>',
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





