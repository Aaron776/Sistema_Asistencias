<?php
include_once('../modelo/conexion.php');

if (isset($_POST['btnactualizar'])) {
    if (!empty($_POST['txtid'])  && !empty($_POST['txtnombre']) && !empty($_POST['txttelefono']) && !empty($_POST['txtubicacion']) && !empty($_POST['txtruc']) ) {
        $id_empresa = $_POST['txtid'];
        $nombre = $_POST['txtnombre'];
        $telefono = $_POST['txttelefono'];
        $ubicacion = $_POST['txtubicacion'];
        $ruc = $_POST['txtruc'];
        
        $sql=$conexion->query("SELECT COUNT(*) AS total FROM empresa WHERE nombre = '$nombre' AND id_empresa != '$id_empresa'");
        if($sql->fetch_object()->total > 0){?> 
            <script>
                $(function notificacion(){
                    new PNotify({
                        title: 'ERROR',
                        text: 'El nombre de la empresa ya existe',
                        type: 'error',
                        styling: 'bootstrap3'
                    });
                });
            </script>
            <?php
        }else{
            $modificar =$conexion->query("UPDATE empresa SET nombre = '$nombre', telefono = '$telefono', ubicacion = '$ubicacion', ruc = '$ruc' WHERE id_empresa = '$id_empresa'");
            if ($modificar==true) { ?>
                <script>
                    $(function notificacion(){
                        new PNotify({
                            title: 'EXITO',
                            text: 'Empresa actualizada con exito',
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
                            text: 'Error al actualizar la empresa',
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

