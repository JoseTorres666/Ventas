<?php
include('../../app/config.php');
include('../../layout/session.php');
include('../../layout/parte1.php');
include('../../app/controller/proveedores/show_proveedores.php');
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">

      <div class="row mb-3">
        <div class="col-sm-6">
          <h3 class="mb-0 text-success">
            <i class="bi bi-pencil-square"></i> Editar proveedor
          </h3>
        </div>
        <div class="col-sm-6 mt-2 mt-sm-0 ">
          <a href="<?php echo $URL; ?>/view/proveedores/" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
          </a>
        </div>
      </div>

      <form action="<?php echo $URL; ?>/app/controller/proveedores/update.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id_proveedor" value="<?php echo $proveedor['id_proveedor']; ?>">

        <div class="card card-success card-outline shadow-sm col-md-7">
          <div class="card-body">
            <div class="row g-3">

              <div class="col-md-8">
                <label for="nombre" class="form-label">Nombre del proveedor *</label>
                <input type="text" name="nombre" id="nombre" class="form-control" required
                       value="<?php echo $proveedor['nombre_proveedor']; ?>">
              </div>

              <div class="col-md-4">
                <label for="celular" class="form-label">Celular</label>
                <input type="text" name="celular" id="celular" class="form-control"
                       value="<?php echo $proveedor['celular']; ?>">
              </div>

              <div class="col-md-8">
                <label for="empresa" class="form-label">Empresa</label>
                <input type="text" name="empresa" id="empresa" class="form-control"
                       value="<?php echo $proveedor['empresa']; ?>">
              </div>

              <div class="col-md-4">
                <label for="telefono" class="form-label">Teléfono</label>
                <input type="text" name="telefono" id="telefono" class="form-control"
                       value="<?php echo $proveedor['telefono']; ?>">
              </div>

              <div class="col-md-12">
                <label for="direccion" class="form-label">Dirección</label>
                <input type="text" name="direccion" id="direccion" class="form-control"
                       value="<?php echo $proveedor['direccion']; ?>">
              </div>

            </div>
          </div>

          <div class="card-footer text-end">
            <button type="submit" class="btn btn-success">
              <i class="bi bi-save"></i> Guardar Cambios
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
