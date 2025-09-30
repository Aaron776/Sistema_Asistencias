<?php
session_start();
if (empty($_SESSION['nombre']) && empty($_SESSION['apellido'])) {
  header('location:login/login.php');
}

?>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">
  <h4 class="text-center text-secondary">Cambiar Contraseña</h4>
  <?php
  include_once "../modelo/conexion.php";
  include_once "../controlador/actualizarPassword.php";

  $id_usuario = $_SESSION['id_usuario'];
  $sql = $conexion->query("SELECT id_usuario FROM usuario WHERE id_usuario = '$id_usuario'");
  ?>
  <div class="row">
    <div class="col-md-6 m-auto">
      <form method="POST">
        <?php while ($datos = $sql->fetch_object()) { ?>
          <input type="hidden" name="txtid" value="<?php echo $datos->id_usuario; ?>">
          <div class="form-group">
            <label for="txtnombre">Contraseña Actual</label>
            <input type="password" class="form-control" id="txtpassword" name="txtpassword">
          </div>
          <div class="form-group">
            <label for="txtapellido">Contraseña Nueva</label>
            <input type="password" class="form-control" id="txtpassword_nueva" name="txtpassword_nueva">
          </div>
          <button type="submit" class="btn btn-primary" name="btnactualizar" value="Actualizar">Actualizar</button>
        <?php } ?>
      </form>
    </div>
  </div>
</div>

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>