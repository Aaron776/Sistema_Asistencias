<?php
include_once('../modelo/conexion.php');

if (isset($_POST['btnregistrar'])) {
    if (!empty($_POST['txtnombre'])) {
        $nombre = $_POST['txtnombre'];

        $sql=$conexion->query("SELECT COUNT(*) AS total_cargos FROM cargo WHERE nombre = '$nombre'");
        if($sql->fetch_object()->total_cargos > 0){?> 
            <script>
                $(function notificacion(){
                    new PNotify({
                        title: 'ERROR',
                        text: 'El cargo de <?php echo $nombre; ?> ya se encuentra registrado',
                        type: 'error',
                        styling: 'bootstrap3'
                    });
                });
            </script>
            <?php
        }else{
            $sql =$conexion->query("INSERT INTO cargo (nombre) VALUES ('$nombre')");
            if ($sql==true) { ?>
                <script>
                    $(function notificacion(){
                        new PNotify({
                            title: 'EXITO',
                            text: 'Cargo registrado correctamente',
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
                    text: 'Error al Registrar el Cargo',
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
