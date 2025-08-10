<?php
include('../../app/config.php');
include('../../layout/session.php');
include('../../layout/parte1.php');
include('../../app/controller/categorias/listado_de_categorias.php');
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">

      <!-- Título -->
      <div class="row mb-3">
        <div class="col-sm-6">
          <h3 class="mb-0 text-success">
            <i class="bi bi-shield-fill-plus me-2 text-success"></i>Crear Categoría
          </h3>
        </div>
      </div>

      <!-- Card con el formulario -->
      <div class="col-md-8">
        <div class="card card-success card-outline shadow-sm">
          
          <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0 text-success">
              <i class="bi bi-journal-plus me-2 text-success"></i>Llenar los datos para registrar
            </h3>
            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse" aria-label="Expandir/Colapsar">
                <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
              </button>
            </div>
          </div>

          <div class="card-body">
            <form action="<?php echo $URL; ?>/app/controller/categorias/create.php" method="POST">

              <div class="mb-3">
                <label for="categoria" class="form-label">Nombre de la Categoría</label>
                <input type="text" class="form-control" id="categoria" name="categoria" required>
              </div>

              <button type="submit" class="btn btn-success">
                <i class="bi bi-check-circle-fill me-1"></i> Guardar Categoría
              </button>

              <a href="<?php echo $URL; ?>/view/roles" class="btn btn-secondary ms-2">
                <i class="bi bi-x-circle-fill me-1"></i> Cancelar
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
