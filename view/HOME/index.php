<?php
require_once("../../config/sesion.php");   // Protección: solo usuarios con sesión
$titulo = "Dashboard";
$menu   = "dashboard";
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
          <a class="breadcrumb-item" href="#">Inicio</a>
          <span class="breadcrumb-item active">Dashboard</span>
        </nav>
      </div><!-- br-pageheader -->
      <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30 d-flex align-items-center justify-content-between">
        <div>
          <h4 class="tx-gray-800 mg-b-5">Dashboard</h4>
          <p class="mg-b-0">Bienvenido/a, <strong class="tx-inverse"><?php echo htmlspecialchars($_SESSION["usu_nom"]); ?></strong>.</p>
        </div>
        <button type="button" id="btnActualizar" class="btn btn-outline-info btn-sm"><i class="fa fa-refresh mg-r-5"></i> Actualizar</button>
      </div>

      <div class="br-pagebody">

        <!-- TARJETAS INFORMATIVAS (valores obtenidos de la base de datos) -->
        <div class="row row-sm">

          <div class="col-sm-6 col-xl-4">
            <div class="card bd-0 shadow-base pd-25 card-indicador card-ind activos">
              <div class="d-flex align-items-center">
                <div class="icono-ind bg-success"><i class="fa fa-check"></i></div>
                <div class="mg-l-20">
                  <p class="tx-11 tx-spacing-1 tx-mont tx-semibold tx-uppercase mg-b-5">Productos Activos</p>
                  <p class="tx-32 tx-inverse tx-lato tx-bold mg-b-0 lh-1" id="lbl_activos">0</p>
                  <span class="tx-11 tx-roboto tx-gray-600">Registros con estado activo</span>
                </div>
              </div>
            </div>
          </div><!-- col -->

          <div class="col-sm-6 col-xl-4 mg-t-20 mg-sm-t-0">
            <div class="card bd-0 shadow-base pd-25 card-indicador card-ind inactivos">
              <div class="d-flex align-items-center">
                <div class="icono-ind bg-danger"><i class="fa fa-ban"></i></div>
                <div class="mg-l-20">
                  <p class="tx-11 tx-spacing-1 tx-mont tx-semibold tx-uppercase mg-b-5">Productos Inactivos</p>
                  <p class="tx-32 tx-inverse tx-lato tx-bold mg-b-0 lh-1" id="lbl_inactivos">0</p>
                  <span class="tx-11 tx-roboto tx-gray-600">Registros eliminados lógicamente</span>
                </div>
              </div>
            </div>
          </div><!-- col -->

          <div class="col-sm-6 col-xl-4 mg-t-20 mg-xl-t-0">
            <div class="card bd-0 shadow-base pd-25 card-indicador card-ind total">
              <div class="d-flex align-items-center">
                <div class="icono-ind "><i class="fa fa-cubes"></i></div>
                <div class="mg-l-20">
                  <p class="tx-11 tx-spacing-1 tx-mont tx-semibold tx-uppercase mg-b-5">Total de Productos</p>
                  <p class="tx-32 tx-inverse tx-lato tx-bold mg-b-0 lh-1" id="lbl_total">0</p>
                  <span class="tx-11 tx-roboto tx-gray-600">Productos registrados</span>
                </div>
              </div>
            </div>
          </div><!-- col -->

        </div><!-- row -->

        <div class="row row-sm mg-t-20">

          <!-- RESUMEN DE PRODUCTOS -->
          <div class="col-lg-7">
            <div class="card bd-0 shadow-base pd-25 ht-100p">
              <h6 class="tx-13 tx-uppercase tx-inverse tx-semibold tx-spacing-1 mg-b-20"><i class="fa fa-pie-chart mg-r-5"></i> Resumen de Productos</h6>
              <div class="d-sm-flex align-items-center">
                <div class="dona-wrapper mg-x-auto mg-sm-x-0">
                  <canvas id="graficoProductos" width="160" height="160"></canvas>
                  <div class="dona-centro">
                    <div class="tx-24 tx-bold tx-inverse" id="lbl_total_dona">0</div>
                    <div class="tx-11">Productos</div>
                  </div>
                </div>
                <div class="flex-fill mg-t-20 mg-sm-t-0 mg-sm-l-40">
                  <div class="d-flex justify-content-between align-items-center pd-y-10 bd-b">
                    <span><span class="leyenda-color bg-success"></span> Activos (<span id="ley_activos">0</span>)</span>
                    <strong class="tx-inverse" id="pct_activos">0%</strong>
                  </div>
                  <div class="d-flex justify-content-between align-items-center pd-y-10">
                    <span><span class="leyenda-color bg-danger"></span> Inactivos (<span id="ley_inactivos">0</span>)</span>
                    <strong class="tx-inverse" id="pct_inactivos">0%</strong>
                  </div>
                </div>
              </div>
            </div>
          </div><!-- col -->

          <!-- INFORMACIÓN DEL SISTEMA -->
          <div class="col-lg-5 mg-t-20 mg-lg-t-0">
            <div class="card bd-0 shadow-base pd-25 ht-100p">
              <h6 class="tx-13 tx-uppercase tx-inverse tx-semibold tx-spacing-1 mg-b-20"><i class="fa fa-info-circle mg-r-5"></i> Información del Sistema</h6>
              <div class="d-flex justify-content-between pd-y-10 bd-b">
                <span><i class="fa fa-user wd-20"></i> Usuario:</span>
                <strong class="tx-inverse"><?php echo htmlspecialchars($_SESSION["usu_nom"]); ?></strong>
              </div>
              <div class="d-flex justify-content-between pd-y-10 bd-b">
                <span><i class="fa fa-id-badge wd-20"></i> Sesión:</span>
                <strong class="tx-inverse"><?php echo htmlspecialchars($_SESSION["usu_sesion"]); ?></strong>
              </div>
              <div class="d-flex justify-content-between pd-y-10 bd-b">
                <span><i class="fa fa-calendar wd-20"></i> Fecha:</span>
                <strong class="tx-inverse" id="lbl_fecha"><?php echo date("d/m/Y"); ?></strong>
              </div>
              <div class="d-flex justify-content-between pd-y-10">
                <span><i class="fa fa-clock-o wd-20"></i> Hora:</span>
                <strong class="tx-inverse" id="lbl_hora"><?php echo date("H:i"); ?> hs</strong>
              </div>
            </div>
          </div><!-- col -->

        </div><!-- row -->

      </div><!-- br-pagebody -->
    </div><!-- br-mainpanel -->
    <!-- ########## END: MAIN PANEL ########## -->

    <?php require_once("../MainHead/js.php"); ?>
    <script src="../../public/lib/chart.js/Chart.js"></script>
    <script src="home.js"></script>

  </body>
</html>
