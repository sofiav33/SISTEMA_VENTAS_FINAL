<?php
require_once("config/conexion.php");

// Si ya inició sesión, va directo al Dashboard
if (isset($_SESSION["usu_id"])) {
    header("Location: view/HOME/");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Sistema de Ventas - Programación IV">
    <title>Inicio de Sesión | Sistema de Ventas</title>

    <!-- vendor css -->
    <link href="public/lib/font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="public/lib/Ionicons/css/ionicons.css" rel="stylesheet">

    <!-- Bracket CSS -->
    <link rel="stylesheet" href="public/css/bracket.css">
    <link rel="stylesheet" href="public/css/app.css">
  </head>

  <body>

    <div class="d-flex align-items-center justify-content-center bg-br-primary ht-100v login-fondo">

      <div class="login-wrapper wd-300 wd-xs-350 pd-25 pd-xs-40 bg-white rounded shadow-base">

        <form id="login_form" method="post" autocomplete="off">

          <div class="signin-logo tx-center tx-inverse">
            <div class="login-icono tx-info mg-b-10"><i class="fa fa-tags"></i></div>
            <h4 class="tx-bold tx-inverse mg-b-0"><span class="tx-normal">[</span> Sistema de Ventas <span class="tx-normal">]</span></h4>
          </div>
          <div class="tx-center mg-b-40">Inicio de Sesión</div>

          <div class="form-group">
            <div class="input-group">
              <span class="input-group-addon"><i class="fa fa-user tx-16 lh-0 op-6"></i></span>
              <input type="text" class="form-control" id="login_sesion" name="usu_sesion" placeholder="Usuario (nombre de sesión)">
            </div>
          </div><!-- form-group -->

          <div class="form-group">
            <div class="input-group">
              <span class="input-group-addon"><i class="fa fa-lock tx-16 lh-0 op-6"></i></span>
              <input type="password" class="form-control" id="login_clave" name="usu_clave" placeholder="Contraseña">
              <span class="input-group-btn">
                <button type="button" class="btn bd bg-white tx-gray-600 btn-ver-clave-addon" data-target="#login_clave" title="Mostrar / ocultar"><i class="fa fa-eye"></i></button>
              </span>
            </div>
          </div><!-- form-group -->

          <button type="submit" id="btnIngresar" class="btn btn-warning btn-block mg-t-30 tx-white"><i class="fa fa-sign-in mg-r-5"></i> Iniciar Sesión</button>

          <!-- Solo visible cuando todavía no existe ningún usuario activo -->
          <div id="bloquePrimerUsuario" class="tx-center mg-t-20" style="display:none;">
            <p class="tx-12 mg-b-5">Todavía no hay usuarios registrados.</p>
            <a href="#" id="btnPrimerUsuario" class="tx-info tx-semibold"><i class="fa fa-user-plus mg-r-5"></i>Registrar el primer usuario</a>
          </div>

        </form>

      </div><!-- login-wrapper -->
    </div><!-- d-flex -->

    <!-- Formulario del módulo de usuarios (mismo modal del CRUD) -->
    <?php require_once("view/MntUsuario/modalmantenimiento.php"); ?>

    <script src="public/lib/jquery/jquery.js"></script>
    <script src="public/lib/popper.js/popper.js"></script>
    <script src="public/lib/bootstrap/bootstrap.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script src="view/Login/login.js"></script>

  </body>
</html>
