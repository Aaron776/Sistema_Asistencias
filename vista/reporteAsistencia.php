<?php
session_start();
if (empty($_SESSION['nombre']) && empty($_SESSION['apellido'])) {
  header('location:login/login.php');
}

?>

<style>

  ul li:nth-child(1) .activo {
    background-color: rgb(11, 150, 214) !important;
  }
    .grades-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
      margin-top: 40px;
    }

    .grade-button {
      background-color: #3498db;
      color: white;
      border: none;
      border-radius: 10px;
      padding: 45px 50px;
      font-size: 18px;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      text-decoration: none;
      min-width: 200px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .grade-button:hover {
      background-color: #2980b9;
      transform: translateY(-5px);
      box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
      color: white;
    }

    .empty-message {
      color: #e74c3c;
      font-size: 18px;
      padding: 20px;
      background-color: #fdeaea;
      border-radius: 8px;
      display: inline-block;
      margin-top: 30px;
    }

    .section-title {
      color: #2c3e50;
      margin-bottom: 30px;
      font-size: 2rem;
      text-align: center;
    }

    /* Estilos para el contenedor de grado-sección */
    .grade-section-container {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 10px;
      margin-bottom: 10px;
    }

    /* Estilos para el switch toggle */
    .switch {
      position: relative;
      display: inline-block;
      width: 60px;
      height: 30px;
    }

    .switch input {
      opacity: 0;
      width: 0;
      height: 0;
    }

    .slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: #ccc;
      transition: .4s;
      border-radius: 34px;
    }

    .slider:before {
      position: absolute;
      content: "";
      height: 22px;
      width: 22px;
      left: 4px;
      bottom: 4px;
      background-color: white;
      transition: .4s;
      border-radius: 50%;
    }

    input:checked+.slider {
      background-color: #2196F3;
    }

    input:focus+.slider {
      box-shadow: 0 0 1px #2196F3;
    }

    input:checked+.slider:before {
      transform: translateX(30px);
    }

    .status-text {
      font-size: 12px;
      font-weight: bold;
      margin-top: 5px;
    }

    .disabled-grade {
      opacity: 0.3;
      pointer-events: none;
    }

    ul li:nth-child(1) .activo {
      background: rgb(11, 150, 214) !important;
    }

    /* Nuevos estilos para los botones de acción */
    .grade-actions {
      display: flex;
      gap: 6px;
      margin-top: 10px;
      width: 100%;
    }

    .action-button {
      padding: 6px 10px;
      border-radius: 4px;
      color: white;
      text-decoration: none;
      font-size: 12px;
      font-weight: bold;
      text-align: center;
      transition: all 0.3s ease;
      flex: 1;
    }

    .edit-button {
      background-color: #3498db;
    }

    .edit-button:hover {
      background-color: #2980b9;
      color: white;
    }

    .delete-button {
      background-color: #e74c3c;
    }

    .delete-button:hover {
      background-color: #c0392b;
      color: white;
    }

    .new-grade-button {
      background-color: #27ae60;
      color: white;
      border: none;
      border-radius: 5px;
      padding: 12px 25px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-top: 30px;
      display: inline-block;
      text-decoration: none;
    }

    .new-grade-button:hover {
      background-color: #219955;
      transform: translateY(-2px);
      color: white;
    }

    .add-button-container {
      text-align: center;
      margin-top: 20px;
    }
  </style>

<!-- primero se carga el topbar -->
<?php require('./layout/topbar.php'); ?>
<!-- luego se carga el sidebar -->
<?php require('./layout/sidebar.php'); ?>

<!-- inicio del contenido principal -->
<div class="page-content">
  <?php include_once('../modelo/conexion.php'); ?>

  <h4 class="text-center text-secondary">Asistencia de Empleados</h4>
  <form action="fpdf/reporteAsistenciasFecha.php" method="POST">
    <div class="form-group">
      <label for="date">Fecha Inicio:</label>
      <input type="date" class="form-control" id="date" name="txtfechainicio" required>
    </div>
    <div class="form-group">
      <label for="date">Fecha Final:</label>
      <input type="date" class="form-control" id="date" name="txtfechafinal" required>
    </div>
    <div class="form-group">
      <label for="status">Empleados:</label>
      <select class="form-control" name="txtempleados" id="status" required>
        <option value="todos">Todos los Empleados</option>
        <?php
        $sql = $conexion->query("SELECT * FROM empleado");
        while ($datos = $sql->fetch_object()) {
          echo "<option value='{$datos->id_empleado}'>{$datos->nombre} {$datos->apellido}</option>";
        }
        ?>
      </select>
    </div>
    <div class="form-group">
      <button type="submit" name="btngenerar" class="btn btn-primary ">Generar Reporte</button>
    </div>
  </form>
</div>

<!-- por ultimo se carga el footer -->
<?php require('./layout/footer.php'); ?>