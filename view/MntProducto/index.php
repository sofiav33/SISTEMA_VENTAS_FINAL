<?php
require_once("../../config/sesion.php");   // Protección: solo usuarios con sesión
$titulo = "Productos";
$menu   = "productos";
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
          <span class="breadcrumb-item active">Productos</span>
        </nav>
      </div><!-- br-pageheader -->
      <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
        <h4 class="tx-gray-800 mg-b-5">Productos</h4>
        <p class="mg-b-0">Registro, edición y eliminación de los productos del sistema.</p>
      </div>

      <div class="br-pagebody">

        <div class="br-section-wrapper">
          <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-20">Mantenimiento de Productos</h6>

          <button id="btnnuevo" type="button" class="btn btn-oblong btn-primary mg-b-20"><i class="fa fa-plus mg-r-5"></i> Nuevo Registro</button>

          <div class="table-wrapper">
            <table id="producto_data" class="table display responsive nowrap wd-100p">
              <thead>
                <tr>
                  <th class="wd-70p">Nombre Producto</th>
                  <th class="wd-15p">Editar</th>
                  <th class="wd-15p">Eliminar</th>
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
    <script src="mntproducto.js"></script>

  </body>
</html>
