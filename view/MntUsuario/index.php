<?php
require_once("../../config/sesion.php");   // Protección: solo usuarios con sesión
$titulo = "Usuarios";
$menu   = "usuarios";
?>
<!DOCTYPE html>
<html lang="es">
  <head>
    <?php require_once("../MainHead/head.php"); ?>
  </head>

  <body>

    <?php require_once("../MainHead/leftpanel.php"); ?>
    <?php require_once("../MainHead/header.php"); ?>

    <!-- ########## START: MAIN PANEL ########## -->
    <div class="br-mainpanel">
      <div class="br-pageheader pd-y-15 pd-l-20">
        <nav class="breadcrumb pd-0 mg-0 tx-12">
          <a class="breadcrumb-item" href="#">Mantenimiento</a>
          <span class="breadcrumb-item active">Usuarios</span>
        </nav>
      </div><!-- br-pageheader -->
      <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <h4 class="tx-gray-800 mg-b-5">Usuarios</h4>
        <p class="mg-b-0">Registro, edición, búsqueda y eliminación de los usuarios del sistema.</p>
      </div>

      <div class="br-pagebody">

        <div class="br-section-wrapper">
          <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-20">Mantenimiento de Usuarios</h6>

          <div class="d-md-flex align-items-center justify-content-between mg-b-20">
            <button id="btnnuevo" type="button" class="btn btn-oblong btn-primary mg-b-10 mg-md-b-0"><i class="fa fa-plus mg-r-5"></i> Nuevo Registro</button>

            <div class="d-flex align-items-center">
              <label for="buscar_usuario" class="mg-b-0 mg-r-10 tx-semibold">Buscar:</label>
              <div class="input-group wd-250">
                <input type="text" id="buscar_usuario" class="form-control" placeholder="Ingrese nombre o sesión...">
                <span class="input-group-addon"><i class="fa fa-search"></i></span>
              </div>
            </div>
          </div>

          <div class="table-wrapper">
            <table id="usuario_data" class="table display responsive nowrap wd-100p">
              <thead>
                <tr>
                  <th class="wd-5p">#</th>
                  <th class="wd-20p">Nombre</th>
                  <th class="wd-15p">Usuario (Sesión)</th>
                  <th class="wd-15p">Fecha de creación</th>
                  <th class="wd-15p">Fecha de modificación</th>
                  <th class="wd-10p">Estado</th>
                  <th class="wd-10p">Acciones</th>
                </tr>
              </thead>
              <tbody>
              </tbody>
            </table>
          </div><!-- table-wrapper -->
        </div><!-- br-section-wrapper -->

      </div><!-- br-pagebody -->
    </div><!-- br-mainpanel -->
    <!-- ########## END: MAIN PANEL ########## -->

    <?php require_once("modalmantenimiento.php"); ?>

    <?php require_once("../MainHead/js.php"); ?>
    <script src="mntusuario.js"></script>

  </body>
</html>
