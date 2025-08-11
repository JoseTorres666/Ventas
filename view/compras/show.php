<?php
include('../../app/config.php');
include('../../layout/session.php');
include('../../layout/parte1.php');
include('../../app/controller/proveedores/listado_de_proveedores.php');
include('../../app/controller/compras/show_compras.php');

function formatoFechaLocal($fecha_mysql) {
    // Convierte 'YYYY-MM-DD HH:MM:SS' a 'YYYY-MM-DDTHH:MM' para input datetime-local
    if (!$fecha_mysql) return '';
    $dt = new DateTime($fecha_mysql);
    return $dt->format('Y-m-d\TH:i');
}
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row mb-3">
        <div class="col-sm-6">
          <h3 class="mb-0 text-primary">
            <i class="bi bi-eye-fill"></i> Detalle del Producto n°<?= htmlspecialchars($compra['id']); ?>
          </h3>
        </div>
        <div class="col-sm-6 text-end">
          <a href="<?= $URL; ?>/view/compras/" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
          </a>
        </div>
      </div>

      <div class="card card-primary card-outline shadow-sm">
        <div class="card-body">
          <div class="row">

            <!-- Datos de la compra -->
            <div class="col-md-6">
              <div class="card-header d-flex justify-content-between align-items-center flex-column flex-md-row">
                <h3 class="card-title mb-2 mb-md-0 text-primary">
                  <i class="bi bi-journal-bookmark-fill me-2"></i> Datos de la compra 
                </h3>
              </div>

              <div class="row g-3">
                <!-- Producto -->
                <div class="col-md-4">
                  <label class="form-label">Código</label>
                  <input type="text" class="form-control" value="<?= htmlspecialchars($producto['codigo']); ?>" disabled>
                </div>

                <div class="col-md-4">
                  <label class="form-label">Nombre del producto</label>
                  <input type="text" class="form-control" value="<?= htmlspecialchars($producto['nombre']); ?>" disabled>
                </div>

                <div class="col-md-4">
                  <label class="form-label">Stock</label>
                  <input type="number" class="form-control" value="<?= htmlspecialchars($producto['stock']); ?>" disabled>
                </div>

                <div class="col-md-4">
                  <label class="form-label">Color</label>
                  <input type="text" class="form-control" value="<?= htmlspecialchars($producto['color'] ?? ''); ?>" disabled>
                </div>

                <div class="col-md-4">
                  <label class="form-label">Talla</label>
                  <input type="text" class="form-control" value="<?= htmlspecialchars($producto['talla'] ?? ''); ?>" disabled>
                </div>
                
                <div class="col-md-4">
                  <label class="form-label">Fecha de Ingreso</label>
                  <input type="text" class="form-control" value="<?= htmlspecialchars($producto['fecha_ingreso']); ?>" disabled>
                </div>

                <div class="col-md-4">
                  <label class="form-label">Usuario</label>
                  <input type="text" class="form-control" value="<?= htmlspecialchars($usuario['nombre']); ?>" disabled>
                </div>

                <div class="col-md-4">
                  <label class="form-label">Categoría</label>
                  <input type="text" class="form-control" value="<?= htmlspecialchars($categoria['nombre']); ?>" disabled>
                </div>
              </div>
            </div>

            <!-- Imagen -->
            <div class="col-md-3 text-center">
              <label class="form-label">Imagen del Producto</label>
              <div class="mt-2 border rounded p-2">
                <img src="<?= $URL; ?>/public/images/<?= htmlspecialchars($producto['imagen'] ?: 'default.png'); ?>"
                     alt="Imagen del producto" class="img-fluid" style="height: 300px; width: auto;">
              </div>
            </div>

            <!-- Información de la compra -->
            <div class="col-md-3">
              <div class="col-md-12">
                <label class="form-label">Precio total de la Compra</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($compra['precio_total']); ?>" disabled>
              </div>

              <div class="col-md-12">
                <label class="form-label">Precio por unidad</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($compra['precio_unitario']); ?>" disabled>
              </div>

              <div class="col-md-12">
                <label class="form-label">Cantidad de la compra</label>
                <input type="number" class="form-control" value="<?= htmlspecialchars($compra['cantidad']); ?>" disabled>
              </div>

              <div class="col-md-12">
                <label class="form-label">Responsable de la compra</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($usuario['nombre']); ?>" disabled>
              </div>

              <div class="col-md-12">
                <label class="form-label">Fecha de Compra</label>
                <input type="datetime-local" class="form-control" value="<?= formatoFechaLocal($compra['fecha_compra']); ?>" disabled>
              </div>
            </div>

          </div>
        </div>
      </div>

    </div>
  </div>
</main>

<?php include('../../layout/parte2.php'); ?>
