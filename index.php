<?php
include('app/config.php');
include('layout/session.php');
include('layout/parte1.php');
include('app/controller/usuarios/listado_de_usuarios.php');
include('app/controller/productos/listado_de_productos.php');
include('app/controller/proveedores/listado_de_proveedores.php');
include('app/controller/compras/listado_de_compras.php');

?>
      <!--begin::App Main-->
      <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row mb-4">
              <div class="col-sm-12 text-center">
                <h2 class="fw-bold text-primary">Bienvenido al <span class="text-dark">SISTEMA DE VENTAS</span></h2>
                
              </div>
            </div>
            <!--end::Row-->
            <div class="row">
              <!--begin::Col-->
              <div class="col-lg-3 col-6">
                <!--begin::Small Box Widget 1-->
                <div class="small-box text-bg-primary">
                  <div class="inner">
                    <?php
                    $contador_de_usuarios = 0;
                    foreach($usuarios_datos as $usuarios_dato){
                      $contador_de_usuarios ++;
                    }
                    
                    ?>
                    <h3><?php echo $contador_de_usuarios; ?></h3>
                    <p>Ventas</p>
                  </div>
                  <a href="<?php echo $URL;?>/view/usuarios/create.php">
                  <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                   <path fill-rule="evenodd" d="M8.25 6.75a3.75 3.75 0 1 1 7.5 0 3.75 3.75 0 0 1-7.5 0ZM15.75 9.75a3 3 0 1 1 6 0 3 3 0 0 1-6 0ZM2.25 9.75a3 3 0 1 1 6 0 3 3 0 0 1-6 0ZM6.31 15.117A6.745 6.745 0 0 1 12 12a6.745 6.745 0 0 1 6.709 7.498.75.75 0 0 1-.372.568A12.696 12.696 0 0 1 12 21.75c-2.305 0-4.47-.612-6.337-1.684a.75.75 0 0 1-.372-.568 6.787 6.787 0 0 1 1.019-4.38Z" clip-rule="evenodd" />
                    <path d="M5.082 14.254a8.287 8.287 0 0 0-1.308 5.135 9.687 9.687 0 0 1-1.764-.44l-.115-.04a.563.563 0 0 1-.373-.487l-.01-.121a3.75 3.75 0 0 1 3.57-4.047ZM20.226 19.389a8.287 8.287 0 0 0-1.308-5.135 3.75 3.75 0 0 1 3.57 4.047l-.01.121a.563.563 0 0 1-.373.486l-.115.04c-.567.2-1.156.349-1.764.441Z" />
                  </svg>

                  </a>
                  <a href="<?php echo $URL;?>/view/ventas" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                    Mas información <i class="bi bi-link-45deg"></i>
                  </a>
                </div>
                <!--end::Small Box Widget 1-->
              </div>
              <!--end::Col-->
              <?php if ($_SESSION['rol'] === 'Administrador') { ?>
              <div class="col-lg-3 col-6">
                <!--begin::Small Box Widget 1-->
                <div class="small-box text-bg-success">
                  <div class="inner">
                    <?php
                    $contador_de_productos = 0;
                    foreach($productos_datos as $productos_dato){
                      $contador_de_productos ++;
                    }
                    
                    ?>
                    <h3><?php echo $contador_de_productos; ?></h3>
                    <p>Productos</p>
                  </div>
                  <a href="<?php echo $URL;?>/view/productos/create.php">
                  <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M5.223 2.25c-.497 0-.974.198-1.325.55l-1.3 1.298A3.75 3.75 0 0 0 7.5 9.75c.627.47 1.406.75 2.25.75.844 0 1.624-.28 2.25-.75.626.47 1.406.75 2.25.75.844 0 1.623-.28 2.25-.75a3.75 3.75 0 0 0 4.902-5.652l-1.3-1.299a1.875 1.875 0 0 0-1.325-.549H5.223Z" />
                    <path fill-rule="evenodd" d="M3 20.25v-8.755c1.42.674 3.08.673 4.5 0A5.234 5.234 0 0 0 9.75 12c.804 0 1.568-.182 2.25-.506a5.234 5.234 0 0 0 2.25.506c.804 0 1.567-.182 2.25-.506 1.42.674 3.08.675 4.5.001v8.755h.75a.75.75 0 0 1 0 1.5H2.25a.75.75 0 0 1 0-1.5H3Zm3-6a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75v3a.75.75 0 0 1-.75.75h-3a.75.75 0 0 1-.75-.75v-3Zm8.25-.75a.75.75 0 0 0-.75.75v5.25c0 .414.336.75.75.75h3a.75.75 0 0 0 .75-.75v-5.25a.75.75 0 0 0-.75-.75h-3Z" clip-rule="evenodd" />
                  </svg>

                  </a>
                  <a href="<?php echo $URL;?>/view/productos" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                    Mas información <i class="bi bi-link-45deg"></i>
                  </a>
                </div>
                <!--end::Small Box Widget 1-->
              </div>
              <!--end::Col-->
              <div class="col-lg-3 col-6">
                <!--begin::Small Box Widget 1-->
                <div class="small-box text-bg-secondary">
                  <div class="inner">
                    <?php
                    $contador_de_proveedores = 0;
                    foreach($Proveedores_datos as $proveedores_dato){
                      $contador_de_proveedores ++;
                    }
                    
                    ?>
                    <h3><?php echo $contador_de_proveedores; ?></h3>
                    <p>Proveedores</p>
                  </div>
                  <a href="<?php echo $URL;?>/view/proveedores/create.php">
                  <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M3.375 4.5C2.339 4.5 1.5 5.34 1.5 6.375V13.5h12V6.375c0-1.036-.84-1.875-1.875-1.875h-8.25ZM13.5 15h-12v2.625c0 1.035.84 1.875 1.875 1.875h.375a3 3 0 1 1 6 0h3a.75.75 0 0 0 .75-.75V15Z" />
                    <path d="M8.25 19.5a1.5 1.5 0 1 0-3 0 1.5 1.5 0 0 0 3 0ZM15.75 6.75a.75.75 0 0 0-.75.75v11.25c0 .087.015.17.042.248a3 3 0 0 1 5.958.464c.853-.175 1.522-.935 1.464-1.883a18.659 18.659 0 0 0-3.732-10.104 1.837 1.837 0 0 0-1.47-.725H15.75Z" />
                    <path d="M19.5 19.5a1.5 1.5 0 1 0-3 0 1.5 1.5 0 0 0 3 0Z" />
                  </svg>

                  </a>
                  <a href="<?php echo $URL;?>/view/proveedores" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                    Mas información <i class="bi bi-link-45deg"></i>
                  </a>
                </div>
                <!--end::Small Box Widget 1-->
              </div>
              <!--end::Col-->
              <div class="col-lg-3 col-6">
                <!--begin::Small Box Widget 1-->
                <div class="small-box bg-warning">
                  <div class="inner">
                    <?php
                    $contador_de_compras = 0;
                    foreach($compras_datos as $compras_dato){
                      $contador_de_compras ++;
                    }
                    
                    ?>
                    <h3><?php echo $contador_de_compras; ?></h3>
                    <p>Compras</p>
                  </div>
                  <a href="<?php echo $URL;?>/view/compras/create.php">
                  <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M0 1.5A.5.5 0 0 1 .5 1h1a.5.5 0 0 1 .485.379L2.89 5H14.5a.5.5 0 0 1 .49.598l-1.5 7A.5.5 0 0 1 13 13H4a.5.5 0 0 1-.491-.408L1.01 2H.5a.5.5 0 0 1-.5-.5zm3.14 4l1.25 6h8.22l1.25-6H3.14z"/>
                    <path d="M5.5 16a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3zm7 0a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3z"/>
                  </svg>
                  </a>
                  <a href="<?php echo $URL;?>/view/compras" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                    Mas información <i class="bi bi-link-45deg"></i>
                  </a>
                </div>
                <!--end::Small Box Widget 1-->
              </div>
              <?php } ?>
              <!--end::Col-->
            </div>
          </div>
        </div>
        <!--end::App Content-->
      </main>
      <!--end::App Main-->
      
<?php
include('layout/parte2.php');

?>      