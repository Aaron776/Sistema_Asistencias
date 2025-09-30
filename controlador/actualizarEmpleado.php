<?php
include_once('../modelo/conexion.php');

if(isset($_POST['btnactualizar'])){ // Verificar si se ha enviado el formulario
    $id_empleado = $_POST['txtid'];
    $nombre = $_POST['txtnombre'];
    $apellido = $_POST['txtapellido'];
    $cargo = $_POST['txtcargo'];
    
    if(!empty($nombre) && !empty($apellido) && !empty($cargo) && !empty($id_empleado)){ // Verificar que los campos no estén vacíos
        $sql = $conexion->query("UPDATE empleado SET nombre = '$nombre', apellido = '$apellido', cargo = $cargo WHERE id_empleado = '$id_empleado'");
        if ($sql==true) { ?>
            <script>
                $(function notificacion(){
                    new PNotify({
                        title: 'EXITO',
                        text: 'Empleado Actualizado Exitosamente',
                        type: 'success',
                        styling: 'bootstrap3'
                    });
                });
            </script>
            <?php
        }
    }else{ ?>
        <script>
            $(function notificacion(){
                new PNotify({
                    title: 'ERROR',
                    text: 'Empleado No Actualizado',
                    type: 'error',
                    styling: 'bootstrap3'
                });
            });
        </script>
        <?php
    }
}
?>