<?php
include('../../app/config.php');
include('../../layout/session.php');
include('../../layout/parte1.php');
include('../../app/controller/roles/listado_de_roles.php');
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">

      <!-- Título -->
      <div class="row mb-3">
        <div class="col-sm-6">
          <h3 class="mb-0 text-success"><i class="bi bi-shield-plus me-2"></i>Crear Rol</h3>
        </div>
      </div>

      <!-- Card con el formulario -->
      <div class="col-md-8">
        <div class="card card-success card-outline shadow-sm">
          
          <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0 text-success"><i class="bi bi-pencil-square me-2"></i>Llenar los datos para registrar</h3>
            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
              </button>
            </div>
          </div>

          <div class="card-body">
            <form action="<?php echo $URL; ?>/app/controller/roles/create.php" method="POST">

              <div class="mb-3">
                <label for="rol" class="form-label">Nombre del rol</label>
                <input type="text" class="form-control" id="rol" name="rol" required>
              </div>

              <button type="submit" class="btn btn-success">
                <i class="bi bi-save me-1"></i> Guardar Rol
              </button>

              <a href="<?php echo $URL; ?>/view/roles" class="btn btn-secondary ms-2">
                <i class="bi bi-arrow-left"></i> Cancelar
              </a>

            </form>
          </div>

        </div>
      </div>

    </div>
  </div>
</main>

<?php
include('../../layout/mensajes.php');
include('../../layout/parte2.php');
?>
