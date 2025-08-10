<?php
include('../../app/config.php');
include('../../layout/session.php');
include('../../layout/parte1.php');
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">

      <div class="row mb-3">
        <div class="col-sm-6">
          <h3 class="mb-0 text-primary">
            <i class="bi bi-plus-square-fill"></i> Registrar nuevo proveedor
          </h3>
        </div>
        <div class="col-sm-6 mt-2 mt-sm-0 ">
          <a href="<?php echo $URL; ?>/view/proveedores/" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
          </a>
        </div>
      </div>

      <form action="<?php echo $URL; ?>/app/controller/proveedores/create.php" method="post" enctype="multipart/form-data">
        <div class="card card-primary card-outline shadow-sm col-md-7">
          <div class="card-body">
            <div class="row g-3">

              <div class="col-md-8">
                <label for="nombre" class="form-label">Nombre del proveedor *</label>
                <input type="text" name="nombre" id="nombre" class="form-control" required>
              </div>

              <div class="col-md-4">
                <label for="celular" class="form-label">Celular</label>
                <input type="text" name="celular" id="celular" class="form-control">
              </div>

              <div class="col-md-8">
                <label for="empresa" class="form-label">Empresa</label>
                <input type="text" name="empresa" id="empresa" class="form-control">
              </div>

              <div class="col-md-4">
                <label for="telefono" class="form-label">Teléfono</label>
                <input type="text" name="telefono" id="telefono" class="form-control">
              </div>

              <div class="col-md-12">
                <label for="direccion" class="form-label">Dirección</label>
                <input type="text" name="direccion" id="direccion" class="form-control">
              </div>

            </div>
          </div>

          <div class="card-footer text-end">
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-save"></i> Guardar
            </button>
          </div>
        </div>
      </form>

    </div>
  </div>
</main>

<?php
include('../../layout/mensajes.php');
include('../../layout/parte2.php');
?>
