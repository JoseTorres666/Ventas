<?php
include('../../app/config.php');
include('../../layout/session.php');
include('../../layout/parte1.php');
include('../../app/controller/roles/update_rol.php'); // <- controlador para obtener datos del rol
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">

      <!-- Título -->
      <div class="row mb-3">
        <div class="col-sm-6">
          <h3 class="mb-0 text-success"><i class="bi bi-pencil-fill me-2"></i>Editar Rol</h3>
        </div>
      </div>

      <!-- Card con los datos del rol -->
      <div class="col-md-8">
        <div class="card card-success card-outline shadow-sm">
          
          <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0 text-success"><i class="bi bi-person-bounding-box me-2"></i>Formulario de Edición</h3>
            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
              </button>
            </div>
          </div>

          <div class="card-body">
            <form action="<?php echo $URL; ?>/app/controller/roles/update.php" method="POST">

              <!-- ID oculto para identificar el rol -->
              <input type="hidden" name="id_rol" value="<?php echo $id_rol_get; ?>">

              <div class="mb-3">
                <label for="rol" class="form-label">Nombre del Rol</label>
                <input type="text" value="<?php echo $rol; ?>" class="form-control" id="rol" name="rol" required>
              </div>

              <button type="submit" class="btn btn-success">
                <i class="bi bi-check-circle me-1"></i> Guardar Cambios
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

include('../../layout/parte2.php');
?>
