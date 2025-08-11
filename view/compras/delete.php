<?php
include('../../app/config.php');
include('../../layout/session.php');
include('../../layout/parte1.php');
include('../../app/controller/proveedores/listado_de_proveedores.php');
include('../../app/controller/compras/show_compras.php');
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row mb-3">
        <div class="col-sm-6">
          <h3 class="mb-0 text-danger"><i class="bi bi-eye-fill"></i> Eliminar la compra n°<?= htmlspecialchars($compra['id']); ?></h3>
        </div>
        <div class="col-sm-6 text-end">
          <a href="<?= $URL; ?>/view/compras/" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
          </a>
        </div>
      </div>

      <div class="card border-danger card-outline shadow-sm">
        <div class="card-body">
          <div class="row">
            <div class="col-md-6">
              <div class="row g-3">
                <input type="hidden" id="id_producto" value="<?= htmlspecialchars($producto['id']); ?>">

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
                  <label class="form-label">Stock anterior</label>
                  <input type="text" class="form-control" value="<?= htmlspecialchars($producto['stock'] - $compra['cantidad']); ?>" disabled>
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
                <img src="<?= $URL; ?>/public/images/<?= htmlspecialchars($producto['imagen'] ?: 'default.png'); ?>" alt="Imagen del producto" class="img-fluid" style="height: 300px; width: auto;">
              </div>
            </div>

            <div class="col-md-3">
              <div class="col-md-12">
                <label for="precio_compra" class="form-label">Precio total de la Compra</label>
                <input type="text" name="precio_compra" id="precio_compra_controlador" class="form-control" value="<?= htmlspecialchars($compra['precio_total']); ?>" disabled>
              </div>

              <div class="col-md-12">
                <label for="precio_unitario" class="form-label">Precio por unidad</label>
                <input type="text" name="precio_unitario" id="precio_unitario" class="form-control" value="<?= htmlspecialchars($compra['precio_unitario']); ?>" disabled>
              </div>

              <div class="row">
                <div class="col-md-6">
                  <label for="stock_actual" class="form-label">Stock Actual</label>
                  <input type="number" id="stock_actual" class="form-control" value="<?= htmlspecialchars($producto['stock'] - $compra['cantidad']); ?>" disabled>
                </div>

                <div class="col-md-6">
                  <label for="stock_total" class="form-label">Stock Total</label>
                  <input type="number" id="stock_total" class="form-control" value="<?= htmlspecialchars($producto['stock']); ?>" disabled>
                </div>
              </div>

              <div class="col-md-12">
                <label for="cantidad" class="form-label">Cantidad de la compra</label>
                <input type="number" name="cantidad" id="cantidad_compra" class="form-control" value="<?= htmlspecialchars($compra['cantidad']); ?>" disabled>
              </div>

              <div class="col-md-12">
                <label class="form-label">Responsable de la compra</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($usuario['nombre']); ?>" disabled>
              </div>

              <div class="col-md-12">
                <label for="fecha_compra" class="form-label">Fecha de Compra</label>
                <input type="datetime-local" name="fecha_compra" id="fecha_compra" class="form-control" value="<?= htmlspecialchars($compra['fecha_compra']); ?>" disabled>
              </div>

              <!-- Formulario para eliminar -->
              <div class="col-md-12 mt-3">
                <form action="../../app/controller/compras/delete.php" method="POST" onsubmit="return">
                  <input type="hidden" name="id_compra" value="<?= $compra['id']; ?>">
                  <input type="hidden" name="id_producto" value="<?= $producto['id']; ?>">
                  <input type="hidden" name="stock_total" value="<?= $producto['stock']; ?>">
                  <input type="hidden" name="cantidad_compra" value="<?= $compra['cantidad']; ?>">

                  <button type="submit" class="btn btn-danger shadow-sm">
                    <i class="bi bi-save2-fill"></i> Eliminar Compra
                  </button>
                </form>
              </div>
            </div>

            <div class="col-md-6"></div>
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
