<?php
include('../../app/config.php');
include('../../layout/session.php');
include('../../layout/parte1.php');
include('../../app/controller/categorias/update_categoria.php');
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">

      <!-- Título -->
      <div class="row mb-3">
        <div class="col-sm-6">
          <h3 class="mb-0 text-danger"><i class="bi bi-trash-fill me-2"></i>Eliminar Categoría</h3>
        </div>
      </div>

      <div class="col-md-8">
        <div class="card card-danger card-outline shadow-sm">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0 text-danger"><i class="bi bi-exclamation-triangle me-2"></i>Confirmar Eliminación</h3>
            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
              </button>
            </div>
          </div>

          <div class="card-body">
            <form action="<?php echo $URL; ?>/app/controller/categorias/delete_categorias.php" method="POST">

              <input type="hidden" name="id_categoria" value="<?php echo $id_categoria_get; ?>">

              <div class="mb-3">
                <label for="nombre_categoria" class="form-label">Nombre de la Categoría</label>
                <input type="text" value="<?php echo $nombre_categoria; ?>" class="form-control" id="nombre_categoria" name="nombre_categoria" readonly>
              </div>

              <button type="submit" class="btn btn-danger">
                <i class="bi bi-trash me-1"></i> Eliminar Categoría
              </button>

              <a href="<?php echo $URL; ?>/view/categorias" class="btn btn-secondary ms-2">
                <i class="bi bi-arrow-left-circle-fill me-1"></i> Cancelar
              </a>

            </form>
          </div>
        </div>
      </div>

    </div>
  </div>
</main>

<?php include('../../layout/parte2.php'); ?>
