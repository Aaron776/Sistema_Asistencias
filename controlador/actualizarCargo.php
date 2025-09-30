<?php
include_once('../modelo/conexion.php');

if (isset($_POST['btnactualizar'])) {
    if (!empty(!empty($_POST['txtnombre']) && !empty($_POST['txtid']))) {
        $id_cargo = $_POST['txtid'];
        $nombre = $_POST['txtnombre'];
        

        $sql=$conexion->query("SELECT COUNT(*) AS total FROM cargo WHERE nombre = '$nombre' AND id_cargo != '$id_cargo'"); // Verificar si el cargo ya existe en la base de datos
        if($sql->fetch_object()->total > 0){?> 
            <script>
                $(function notificacion(){
                    new PNotify({
                        title: 'ERROR',
                        text: 'El cargo <?php echo $nombre; ?> ya se encuentra registrado',
                        type: 'error',
                        styling: 'bootstrap3'
                    });
                });
            </script>
            <?php
        }else{
            $modificar =$conexion->query("UPDATE cargo SET nombre = '$nombre' WHERE id_cargo = '$id_cargo'");
            if ($modificar==true) { ?>
                <script>
                    $(function notificacion(){
                        new PNotify({
                            title: 'EXITO',
                            text: 'El cargo <?php echo $nombre; ?> fue actualizado correctamente',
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
                            text: 'El cargo <?php echo $nombre; ?> no pudo ser actualizado',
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

