<?php
session_start();
include_once ('../controlador/registrarEmpleado.php');
include_once ('../modelo/conexion.php');

if (empty($_SESSION['nombre']) && empty($_SESSION['apellido'])) {
  header('location:login/login.php');
}

?>

<style>
  ul li:nth-child(3) .activo {
    background-color: rgb(11, 150, 214) !important;
  }  
</style>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">
  <h4 class="text-center text-secondary">Registro de Empleados</h4>
  <div class="row">
    <div class="col-md-6 m-auto">
      <form  method="POST">
        <div class="form-group">
          <label for="txtnombre">Nombre</label>
          <input type="text" class="form-control" id="txtnombre" name="txtnombre" >
        </div>
        <div class="form-group">        
          <label for="txtapellido">Apellido</label>
          <input type="text" class="form-control" id="txtapellido" name="txtapellido" >
        </div>
        <div class="form-group">
          <label for="txtusuario">DNI</label>
          <input type="text" class="form-control" id="txtdni" name="txtdni" >
        </div>
        <div class="form-group">
          <label for="password">Cargo</label>
          <select class="form-control" name="txtcargo" id="txtcargo">
           <?php $cargos=$conexion->query("SELECT * FROM cargo");
            while ($item=$cargos->fetch_object()) { ?>
              <option value="<?php echo $item->id_cargo; ?>"><?php echo $item->nombre; ?></option>
            <?php } ?>
          </select>
        </div>
        <button type="submit"  name="btnregistrar" class="btn btn-primary">Registrar</button>
        <a href="empleado.php" class="btn btn-info">Regresar</a>
      </form>
    </div>
  </div>
</div>

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>
