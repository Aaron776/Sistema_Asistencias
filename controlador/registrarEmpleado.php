<?php
include_once('../modelo/conexion.php');

if (isset($_POST['btnregistrar'])) {
    if (isset($_POST['txtnombre']) && isset($_POST['txtapellido']) && isset($_POST['txtdni']) && isset($_POST['txtcargo'])) {
        $nombre = $_POST['txtnombre'];
        $apellido = $_POST['txtapellido'];
        $dni = $_POST['txtdni'];
        $cargo = $_POST['txtcargo'];

        $sql=$conexion->query("SELECT count(*) as dni FROM empleado WHERE dni='$dni'");
        if($sql->fetch_object()->dni > 0){?> 
            <script>
                $(function notificacion(){
                    new PNotify({
                        title: 'ERROR',
                        text: 'El DNI <?php echo $dni; ?> ya se encuentra registrado',
                        type: 'error',
                        styling: 'bootstrap3'
                    });
                });
            </script>
            <?php
        }else{
            $sql =$conexion->query("INSERT INTO empleado (nombre, apellido, dni, cargo) VALUES ('$nombre', '$apellido', '$dni', '$cargo')");
            if ($sql==true) { ?>
                <script>
                    $(function notificacion(){
                        new PNotify({
                            title: 'EXITO',
                            text: 'Empleado Registrado Exitosamente',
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
                    text: 'Error al Registrar Empleado',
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
