<?php
include('../../app/config.php');
include('../../layout/session.php');
include('../../layout/parte1.php');
include('../../app/controller/productos/show_producto.php');
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row mb-3">
        <div class="col-sm-6">
          <h3 class="mb-0 text-danger"><i class="bi bi-eye-fill"></i> Detalles del Producto a eliminar</h3>
        </div>
        <div class="col-sm-6 text-end">
          <a href="<?php echo $URL; ?>/view/productos/" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
          </a>
        </div>
      </div>

      <div class="card card-danger card-outline shadow-sm">
        <div class="card-body">
          <form action="<?php echo $URL; ?>/app/controller/productos/delete_producto.php" method="POST">
            <input type="hidden" name="id_producto" value="<?php echo $id_producto_get; ?>">
            <div class="row">
              <div class="col-md-9">
                <div class="row g-3">

                  <div class="col-md-3">
                    <label class="form-label">Código</label>
                    <input type="text" class="form-control" value="<?php echo $producto['codigo']; ?>" disabled>
                  </div>

                  <div class="col-md-3">
                    <label class="form-label">Marca</label>
                    <input type="text" class="form-control" value="<?php echo $producto['marca']; ?>" disabled>
                  </div>

                  <div class="col-md-3">
                    <label class="form-label">Nombre del producto</label>
                    <input type="text" class="form-control" value="<?php echo $producto['nombre']; ?>" disabled>
                  </div>

                  <div class="col-md-3">
                    <label class="form-label">Color</label>
                    <input type="text" class="form-control" value="<?php echo $producto['color']; ?>" disabled>
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Talla</label>
                    <input type="text" class="form-control" value="<?php echo $producto['talla']; ?>" disabled>
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Stock</label>
                    <input type="number" class="form-control" value="<?php echo $producto['stock']; ?>" disabled>
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Stock Mínimo</label>
                    <input type="number" class="form-control" value="<?php echo $producto['stock_minimo']; ?>" disabled>
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Stock Máximo</label>
                    <input type="number" class="form-control" value="<?php echo $producto['stock_maximo']; ?>" disabled>
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Precio Compra</label>
                    <input type="text" class="form-control" value="<?php echo $producto['precio_compra']; ?>" disabled>
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Precio Venta</label>
                    <input type="text" class="form-control" value="<?php echo $producto['precio_venta']; ?>" disabled>
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Fecha de Ingreso</label>
                    <input type="text" class="form-control" value="<?php echo $producto['fecha_ingreso']; ?>" disabled>
                  </div>

                  <div class="col-md-4">
                  <label class="form-label">Usuario</label>
                  <input type="text" class="form-control" value="<?php echo $producto['usuario_nombre']; ?>" disabled>
                </div>

                  <div class="col-md-4">
                  <label class="form-label">Categoría</label>
                  <input type="text" class="form-control" value="<?php echo $producto['categoria_nombre']; ?>" disabled>
                </div>

                  <div class="col-12 mt-3">
                    <button type="submit" class="btn btn-danger">
                      <i class="bi bi-trash3-fill"></i> Confirmar Eliminación
                    </button>
                  </div>

                </div>
              </div>

              <!-- Imagen -->
              <div class="col-md-3 text-center">
                <label class="form-label">Imagen del Producto</label>
                <div class="mt-2 border rounded p-2">
                  <img src="<?php echo $URL; ?>/public/images/<?php echo $producto['imagen']; ?>"
                       alt="Imagen del producto" class="img-fluid" style="max-height: 250px;">
                </div>
              </div>

            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</main>

<?php
include('../../layout/mensajes.php');
include('../../layout/parte2.php');
?>
