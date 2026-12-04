<?php
/*
 * Menú lateral (template BRACKET).
 * $menu indica la opción activa: "dashboard", "productos" o "usuarios".
 */
$menu = isset($menu) ? $menu : "";
$mnt  = ($menu == "productos" || $menu == "usuarios");
?>
    <!-- ########## START: LEFT PANEL ########## -->
    <div class="br-logo"><a href="../HOME/"><span>[</span><i class="fa fa-tags mg-x-5"></i>MI TIENDA<span>]</span></a></div>

    <div class="br-sideleft overflow-y-auto">
      <label class="sidebar-label pd-x-15 mg-t-20">Navegación</label>
      <div class="br-sideleft-menu">

        <a href="../HOME/" class="br-menu-link <?php echo $menu == "dashboard" ? "active" : ""; ?>">
          <div class="br-menu-item">
            <i class="menu-item-icon icon ion-ios-home-outline tx-22"></i>
            <span class="menu-item-label">Dashboard</span>
          </div><!-- menu-item -->
        </a><!-- br-menu-link -->

        <a href="#" class="br-menu-link with-sub <?php echo $mnt ? "active show-sub" : ""; ?>">
          <div class="br-menu-item">
            <i class="menu-item-icon icon ion-ios-filing-outline tx-24"></i>
            <span class="menu-item-label">Mantenimiento</span>
            <i class="menu-item-arrow fa fa-angle-down"></i>
          </div><!-- menu-item -->
        </a><!-- br-menu-link -->
        <ul class="br-menu-sub nav flex-column">
          <li class="nav-item"><a href="../MntProducto/" class="nav-link <?php echo $menu == "productos" ? "active" : ""; ?>">Productos</a></li>
          <li class="nav-item"><a href="../MntUsuario/" class="nav-link <?php echo $menu == "usuarios" ? "active" : ""; ?>">Usuarios</a></li>
        </ul>

        <a href="../../controller/usuario.php?op=salir" class="br-menu-link">
          <div class="br-menu-item">
            <i class="menu-item-icon icon ion-power tx-20"></i>
            <span class="menu-item-label">Cerrar sesión</span>
          </div><!-- menu-item -->
        </a><!-- br-menu-link -->

      </div><!-- br-sideleft-menu -->

      <label class="sidebar-label pd-x-15 mg-t-25 mg-b-20 tx-info op-9">Sistema Ventas UniNorte</label>
      <br>
    </div><!-- br-sideleft -->
    <!-- ########## END: LEFT PANEL ########## -->
