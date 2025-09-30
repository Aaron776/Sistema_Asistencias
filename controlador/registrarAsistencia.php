<?php
if (isset($_POST['btnentrada'])) {
    if (!empty($_POST['txtdni'])) {
        $dni = $_POST['txtdni'];
        $consulta = $conexion->query("SELECT COUNT(*) as total FROM empleado WHERE dni='$dni'");
        if ($consulta->fetch_object()->total > 0) {
            $fecha_entrada = date("Y-m-d H:i:s");
            $consulta = $conexion->query("SELECT id_empleado FROM empleado WHERE dni='$dni'");
            $id_empleado = $consulta->fetch_object()->id_empleado;
            $consultarFecha = $conexion->query("SELECT entrada FROM asistencia WHERE id_empleado=$id_empleado ORDER BY id_asistencia DESC LIMIT 1");
            $fechaBD = $consultarFecha->fetch_object()->entrada;
            if (substr($fecha_entrada, 0, 10) == substr($fechaBD, 0, 10)) { ?>
                <script>
                    $(function notificacion() {
                        new PNotify({
                            title: 'INCORRECTO',
                            text: 'Asistencia ya registrada anteriormente',
                            type: 'error',
                            styling: 'bootstrap3'
                        });
                    });
                </script>
                <?php
            } else {
                $sql = $conexion->query("INSERT INTO asistencia (id_empleado, entrada) VALUES ( $id_empleado, '$fecha_entrada')");
                if ($sql == true) { ?>
                    <script>
                        $(function notificacion() {
                            new PNotify({
                                title: 'CORRECTO',
                                text: 'Asistencia registrada',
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
                                text: 'Asistencia no registrada',
                                type: 'error',
                                styling: 'bootstrap3'
                            });
                        });
                    </script>
            <?php }
            }
        } else { ?>
            <script>
                $(function notificacion() {
                    new PNotify({
                        title: 'INCORRECTO',
                        text: 'El DNI no existe',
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
                    text: 'El DNI es obligatorio',
                    type: 'error',
                    styling: 'bootstrap3'
                });
            });
        </script>
    <?php } ?>
    <script>
        setTimeout(function() {
            window.history.replaceState(null, null, window.location.pathname);
        }, 0);
    </script>
<?php }

?>

<!-- Registro de Salida -->
<?php
if (isset($_POST['btnsalida'])) {
    if (!empty($_POST['txtdni'])) {
        $dni = $_POST['txtdni'];
        $consulta = $conexion->query("SELECT COUNT(*) as total FROM empleado WHERE dni='$dni'");
        if ($consulta->fetch_object()->total > 0) {
            $fecha = date("Y-m-d H:i:s");
            $consulta = $conexion->query("SELECT id_empleado FROM empleado WHERE dni='$dni'");
            $id_empleado = $consulta->fetch_object()->id_empleado;

            // Obtener el último registro de asistencia del empleado
            $busqueda = $conexion->query("SELECT id_asistencia, entrada, salida 
                                          FROM asistencia 
                                          WHERE id_empleado=$id_empleado 
                                          ORDER BY id_asistencia DESC 
                                          LIMIT 1");

            if ($busqueda->num_rows > 0) {
                $registro = $busqueda->fetch_object();

                // Validar que haya entrada y aún no se haya registrado salida
                if (!empty($registro->entrada) && empty($registro->salida)) {
                    // Validar que sea del mismo día
                    if (substr($fecha, 0, 10) == substr($registro->entrada, 0, 10)) {
                        // Registrar salida
                        $sql = $conexion->query("UPDATE asistencia 
                                                 SET salida='$fecha' 
                                                 WHERE id_asistencia=$registro->id_asistencia");
                        if ($sql == true) { ?>
                            <script>
                                $(function notificacion() {
                                    new PNotify({
                                        title: 'CORRECTO',
                                        text: 'Salida registrada correctamente',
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
                                        text: 'Salida no registrada',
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
                                    text: 'No puedes registrar salida, no corresponde al mismo día de la entrada',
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
                                text: 'No puedes registrar salida sin una entrada válida o ya fue registrada la salida',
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
                            text: 'No existe registro de entrada para este empleado',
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
                        text: 'El DNI no existe',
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
                    text: 'El DNI es obligatorio',
                    type: 'error',
                    styling: 'bootstrap3'
                });
            });
        </script>
    <?php } ?>
    <script>
        setTimeout(function() {
            window.history.replaceState(null, null, window.location.pathname);
        }, 0);
    </script>
<?php }
?>
