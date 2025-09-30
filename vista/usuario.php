<?php
session_start();
if (empty($_SESSION['nombre']) && empty($_SESSION['apellido'])) {
  header('location:login/login.php');
}

?>

<style>
  ul li:nth-child(2) .activo {
    background-color: rgb(11, 150, 214) !important;
  }
</style>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">

  <!-- Código para mostrar notificaciones con PNotify -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      <?php if (isset($_SESSION['success'])) : ?>
        new PNotify({
          title: 'Éxito',
          text: '<?php echo $_SESSION["success"]; ?>',
          type: 'success',
          styling: 'bootstrap3'
        });
        <?php unset($_SESSION['success']); ?>
      <?php endif; ?>

      <?php if (isset($_SESSION['error'])) : ?>
        new PNotify({
          title: 'Error',
          text: '<?php echo $_SESSION["error"]; ?>',
          type: 'error',
          styling: 'bootstrap3'
        });
        <?php unset($_SESSION['error']); ?>
      <?php endif; ?>
    });
  </script>

  <h4 class="text-center text-secondary">Lista de Usuarios</h4>
  <div class="table-responsive">
    <?php
    include_once('../modelo/conexion.php');
    include_once('../controlador/eliminarAsistencia.php');
    include_once('../controlador/actualizarUsuario.php');
    include_once('../controlador/eliminarUsuario.php');

    $sql = $conexion->query("SELECT * FROM usuario");
    ?>
    <a href="registroUsuario.php" class="btn btn-primary btn-rounded mb-4"> <i class="fas fa-user-plus"></i> Agregar Usuario</a>
    <div class="add-button-container mb-3">
      <a href="../vista/fpdf/ReporteUsuario.php" target="_blank" class="btn btn-success"><i class="fas fa-file-pdf"></i> Generar Reporte</a>
    </div>
    <table class="table table-hover table-bordered" id="example">
      <thead>
        <tr>
          <th scope="col">ID</th>
          <th scope="col">Nombre</th>
          <th scope="col">Apellido</th>
          <th scope="col">Usuario</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($datos = $sql->fetch_object()) { ?>
          <tr>
            <td scope="row"><?php echo $datos->id_usuario; ?></td>
            <td><?php echo $datos->nombre; ?></td>
            <td><?php echo $datos->apellido; ?></td>
            <td><?php echo $datos->usuario; ?></td>
            <td>
              <a href="usuario.php?id_usuario=<?php echo $datos->id_usuario; ?>" onclick="advertencia(event)" class="btn btn-danger btn-sm">
                <icon class="fas fa-trash-alt"></icon>
              </a>
              <button data-toggle="modal" data-target="#exampleModal<?php echo $datos->id_usuario; ?>" class="btn btn-warning btn-sm">
                <icon class="fas fa-edit"></icon>
              </button>
            </td>
          </tr>

          <!-- Modal para actualizar un usuario -->
          <div class="modal fade" id="exampleModal<?php echo $datos->id_usuario; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
              <div class="modal-content">
                <div class="modal-header d-flex justify-content-between">
                  <h5 class="modal-title w-100" id="exampleModalLabel">Modal title</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
                  <form  method="POST">
                    <input type="hidden" name="id_usuario" value="<?php echo $datos->id_usuario; ?>">
                    <div class="form-group">
                      <label for="txtnombre">Nombre</label>
                      <input type="text" class="form-control" id="txtnombre" name="txtnombre" value="<?php echo $datos->nombre; ?>">
                    </div>
                    <div class="form-group">
                      <label for="txtapellido">Apellido</label>
                      <input type="text" class="form-control" id="txtapellido" name="txtapellido" value="<?php echo $datos->apellido; ?>">
                    </div>
                    <div class="form-group">
                      <label for="txtusuario">Usuario</label>
                      <input type="text" class="form-control" id="txtusuario" name="txtusuario" value="<?php echo $datos->usuario; ?>">
                    </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  <button type="submit"  name="btnactualizar" class="btn btn-primary">Actualizar</button>
                  </form>
                </div>
              </div>
            </div>
          </div>

        <?php } ?>
      </tbody>
    </table>
  </div>
</div>


<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>