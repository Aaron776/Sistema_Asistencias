<?php
session_start();
if (empty($_SESSION['nombre']) && empty($_SESSION['apellido'])) {
  header('location:login/login.php');
}

?>

<style>
  ul li:nth-child(5) .activo {
    background-color: rgb(11, 150, 214) !important;
  }  
</style>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">
  <h4 class="text-center text-secondary">Datos de la Empresa</h4>
  <?php
  include ('../modelo/conexion.php');
  include ('../controlador/actualizarEmpresa.php');
  $sql=$conexion->query("SELECT * FROM empresa");
  ?>
  <div class="row">
    <div class="col-md-6 m-auto">
      <form  method="POST">
        <?php while($datos=$sql->fetch_object()){ ?>
            <input type="hidden" name="txtid" value="<?php echo $datos->id_empresa; ?>">
            <div class="form-group">
            <label for="txtnombre">Nombre</label>
            <input type="text" class="form-control" id="txtnombre" name="txtnombre" value="<?php echo $datos->nombre; ?>" >
            </div>
            <div class="form-group">        
            <label for="txtapellido">Telefono</label>
            <input type="text" class="form-control" id="txttelefono" name="txttelefono" value="<?php echo $datos->telefono; ?>" >
            </div>
            <div class="form-group">
            <label for="txtusuario">Ubicacion</label>
            <input type="text" class="form-control" id="txtubicacion" name="txtubicacion" value="<?php echo $datos->ubicacion; ?>" >
            </div>
            <div class="form-group">
            <label for="password">RUC</label>
            <input type="text" class="form-control" id="txtruc" name="txtruc" value="<?php echo $datos->ruc; ?>">
            </div>
            <button type="submit" class="btn btn-primary" name="btnactualizar" value="Actualizar">Actualizar</button>
        <?php } ?>
      </form>
    </div>
  </div>
</div>

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>
