<?php /* Barra superior (template BRACKET) con el usuario de la sesión. */ ?>
    <!-- ########## START: HEAD PANEL ########## -->
    <div class="br-header">
      <div class="br-header-left">
        <div class="navicon-left hidden-md-down"><a id="btnLeftMenu" href=""><i class="icon ion-navicon-round"></i></a></div>
        <div class="navicon-left hidden-lg-up"><a id="btnLeftMenuMobile" href=""><i class="icon ion-navicon-round"></i></a></div>
        <div class="input-group hidden-xs-down wd-170 transition">
          <input id="searchbox" type="text" class="form-control" placeholder="Buscar...">
          <span class="input-group-btn">
            <button class="btn btn-secondary" type="button"><i class="fa fa-search"></i></button>
          </span>
        </div><!-- input-group -->
      </div><!-- br-header-left -->
      <div class="br-header-right">
        <nav class="nav">
          <div class="dropdown">
            <a href="" class="nav-link nav-link-profile" data-toggle="dropdown">
              <span class="logged-name hidden-md-down"><?php echo htmlspecialchars($_SESSION["usu_nom"]); ?></span>
              <span class="avatar-ini wd-32 ht-32 rounded-circle"><?php echo htmlspecialchars(mb_strtoupper(mb_substr($_SESSION["usu_nom"], 0, 1))); ?></span>
              <span class="square-10 bg-success"></span>
            </a>
            <div class="dropdown-menu dropdown-menu-header wd-220">
              <div class="tx-center pd-y-15 bd-b">
                <h6 class="logged-fullname mg-b-2"><?php echo htmlspecialchars($_SESSION["usu_nom"]); ?></h6>
                <p class="tx-12 mg-b-0">@<?php echo htmlspecialchars($_SESSION["usu_sesion"]); ?></p>
              </div>
              <ul class="list-unstyled user-profile-nav">
                <li><a href="../HOME/"><i class="icon ion-ios-home-outline"></i> Dashboard</a></li>
                <li><a href="../../controller/usuario.php?op=salir"><i class="icon ion-power"></i> Cerrar sesión</a></li>
              </ul>
            </div><!-- dropdown-menu -->
          </div><!-- dropdown -->
        </nav>
      </div><!-- br-header-right -->
    </div><!-- br-header -->
    <!-- ########## END: HEAD PANEL ########## -->
