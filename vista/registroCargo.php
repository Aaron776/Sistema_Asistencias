<?php
session_start();
if (empty($_SESSION['nombre']) && empty($_SESSION['apellido'])) {
  header('location:login/login.php');
}

?>

<style>
  ul li:nth-child(4) .activo {
    background-color: rgb(11, 150, 214) !important;
  }  
</style>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">
  <h4 class="text-center text-secondary">Registro de Cargos</h4>
  <?php
  include ('../controlador/registrarCargo.php');
  ?>
  <div class="row">
    <div class="col-md-6 m-auto">
      <form  method="POST">
        <div class="form-group">
          <label for="txtnombre">Nombre</label>
          <input type="text" class="form-control" id="txtnombre" name="txtnombre" >
        </div>
        <button type="submit"  name="btnregistrar" class="btn btn-primary">Registrar</button>
        <a href="cargo.php" class="btn btn-info">Regresar</a>
      </form>
    </div>
  </div>
</div>

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>
