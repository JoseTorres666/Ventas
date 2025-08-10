<?php
include('../../app/config.php');
include('../../layout/session.php');
include('../../layout/parte1.php');
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row mb-3">
        <div class="col-12 text-center">
          <h3 class="mb-0 text-primary">
            <i class="bi bi-receipt"></i> Reporte de ingresos por fechas
          </h3>
        </div>
      </div>

      <div class="row justify-content-center">
        <div class="col-md-8">
          <div class="card border-primary shadow">
            <div class="card-header bg-primary text-white">
              <h5 class="mb-0">
                <i class="bi bi-journal-bookmark-fill"></i> Seleccione las fechas
              </h5>
            </div>

            <div class="card-body">
              <form action="fechas.php" method="GET" target="_blank">
                <div class="row mb-3 justify-content-center">
                  <div class="col-md-5">
                    <label for="fecha_inicio" class="form-label">Desde:</label>
                    <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control" required>
                  </div>
                  <div class="col-md-5">
                    <label for="fecha_fin" class="form-label">Hasta:</label>
                    <input type="date" name="fecha_fin" id="fecha_fin" class="form-control" required>
                  </div>
                </div>

                <div class="text-center">
                  <button type="submit" class="btn btn-outline-primary">
                    <i class="bi bi-file-earmark-pdf-fill"></i> Generar PDF
                  </button>
                </div>
              </form>
            </div>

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
