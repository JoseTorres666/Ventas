<!doctype html>
<html lang="es">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>SISTEMA DE VENTAS</title>
    <!--begin::Primary Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="title" content="AdminLTE 4 | Widgets - Small Box" />
    <meta name="author" content="ColorlibHQ" />
    <meta
      name="description"
      content="AdminLTE is a Free Bootstrap 5 Admin Dashboard, 30 example pages using Vanilla JS."
    />
    <meta
      name="keywords"
      content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard"
    />
    <!--end::Primary Meta Tags-->
    <!--begin::Fonts-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
      integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q="
      crossorigin="anonymous"
    />
    <!--end::Fonts-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css"
      integrity="sha256-tZHrRjVqNSRyWg2wbppGnT833E/Ys0DHWGwT04GiqQg="
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(OverlayScrollbars)-->
    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
      integrity="sha256-9kPW/n5nn53j4WMRYAxe9c1rCY96Oogo/MKSVdKzPmI="
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(Bootstrap Icons)-->
    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="<?php echo $URL;?>/public/template/AdminLTE-4.0.0-beta3/dist/css/adminlte.css" />
    <!--end::Required Plugin(AdminLTE)-->
    <!--libreria sweetalert2-->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <!-- jQuery (requerido por DataTables) -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    


  </head>
  <!--end::Head-->
  <!--begin::Body-->
  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
      <!--begin::Header-->
      <nav class="app-header navbar navbar-expand bg-body">
        <!--begin::Container-->
        <div class="container-fluid">
          <!--begin::Start Navbar Links-->
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                <i class="bi bi-list"></i>
              </a>
            </li>
          </ul>
          <ul class="navbar-nav ms-auto">
            <!--begin::User Menu Dropdown-->
            <li class="nav-item dropdown user-menu">
              <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <img
                  src="<?php echo $URL;?>/public/template/AdminLTE-4.0.0-beta3/dist/assets/img/user2-160x160.jpg"
                  class="user-image rounded-circle shadow"
                  alt="User Image"
                />
                <span class="d-none d-md-inline"><?php echo $nombres_session; ?></span>
              </a>
              
            </li>
            <!--end::User Menu Dropdown-->
          </ul>


          <!--end::End Navbar Links-->
        </div>
        <!--end::Container-->
      </nav>
      <!--end::Header-->
      <!--begin::Sidebar-->
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <!--begin::Sidebar Brand-->
        <div class="sidebar-brand">
          <!--begin::Brand Link-->
          <a href="<?php echo $URL;?>/index.php" class="brand-link">
            <!--begin::Brand Image-->
            <img
              src="https://img.freepik.com/vector-gratis/vector-degradado-logotipo-colorido-pajaro_343694-1365.jpg?t=st=1744481496~exp=1744485096~hmac=76290acb9f34b099f62e0e5141227fa368abd3bc378d7d76c6a1ce5c57ca075f&w=740"
              alt="AdminLTE Logo"
              class="brand-image opacity-75 shadow"
            />
            <!--end::Brand Image-->
            <!--begin::Brand Text-->
            <span class="brand-text fw-light">Sistema de Ventas</span>
            <!--end::Brand Text-->
          </a>
          <!--end::Brand Link-->
        </div>
        <!--end::Sidebar Brand-->
        <!--begin::Sidebar Wrapper-->
        <div class="sidebar-wrapper">
          <nav class="mt-2">
            <!--begin::Sidebar Menu-->
            <ul
              class="nav sidebar-menu flex-column"
              data-lte-toggle="treeview"
              role="menu"
              data-accordion="false"
            >
              <li class="nav-header">Módulos</li>


              <?php if ($_SESSION['rol'] === 'Administrador') { ?>
                <li class="nav-item">
                    <a href="<?php echo $URL;?>/view/usuarios/index.php" class="nav-link">
                        <i class="nav-icon bi bi-person-vcard-fill"></i>
                        <p>Usuarios</p>
                    </a>
                </li>
                

              <li class="nav-item">
                <a href="<?php echo $URL;?>/view/roles/index.php" class="nav-link">
                <i class="nav-icon bi bi-shield-shaded"></i>
                  <p>Roles</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="<?php echo $URL; ?>/view/categorias/index.php" class="nav-link">
                  <i class="nav-icon bi bi-tags-fill"></i>
                  <p>Categorías</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="<?php echo $URL; ?>/view/productos/index.php" class="nav-link">
                  <i class="bi bi-box-fill"></i>
                  <p>Productos</p>
                </a>
              </li>

              <!--
              <li class="nav-item">
                <a href="<?php echo $URL; ?>/view/proveedores/index.php" class="nav-link">
                  <i class="bi bi-people-fill"></i>
                  <p>Proveedores</p>
                </a>
              </li>
              -->

              <li class="nav-item">
                <a href="<?php echo $URL; ?>/view/compras/index.php" class="nav-link">
                <i class="bi bi-cart-fill"></i>
                  <p>Compras</p>
                </a>
              </li>

              <?php } ?>

              <li class="nav-item">
                <a href="<?php echo $URL; ?>/view/ventas/index.php" class="nav-link">
                <i class="bi bi-basket-fill"></i>
                  <p>Ventas</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="bi bi-bar-chart-fill"></i>
                  <p>
                  Reportes
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                      <li class="nav-item">
                        <a href="<?php echo $URL; ?>/view/reportes/ingresos_diarios.php" class="nav-link"target="_blank">
                          <i class="nav-icon bi bi-circle"></i>
                          <p>Ingresos Diario</p>
                        </a>
                      </li>
                      <li class="nav-item">
                        <a href="<?php echo $URL; ?>/view/reportes/ingresos_por_fecha.php" class="nav-link">
                          <i class="nav-icon bi bi-circle"></i>
                          <p>Ingresos por fecha</p>
                        </a>
                      </li>
                    </ul>
              </li>

              <li class="nav-header">Cerrar Sesión</li>
              <li class="nav-item">
                <a href="<?php echo $URL; ?>/app/controller/login/cerrar_sesion.php" class="nav-link" style="background-color:rgb(114, 11, 11); color: white;">
                  <i class="nav-icon bi bi-box-arrow-right"></i>
                  <p>Cerrar Sesión</p>
                </a>
              </li>
            </ul>
            <!--end::Sidebar Menu-->
          </nav>
        </div>
        <!--end::Sidebar Wrapper-->
      </aside>