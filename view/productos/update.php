<?php
include('../../app/config.php');
include('../../layout/session.php');
include('../../layout/parte1.php');
include('../../app/controller/productos/show_producto.php');
include('../../app/controller/categorias/listado_de_categorias.php');
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row mb-3">
        <div class="col-sm-6">
          <h3 class="mb-0 text-success"><i class="bi bi-pencil-square"></i> Editar Producto</h3>
        </div>
        <div class="col-sm-6 text-end">
          <a href="<?php echo $URL; ?>/view/productos/" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
          </a>
        </div>
      </div>

      <form action="<?php echo $URL; ?>/app/controller/productos/update.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id_producto" value="<?php echo $id_producto_get; ?>">
        <div class="card card-success card-outline shadow-sm">
          <div class="card-body">
            <div class="row">
              <div class="col-md-9">
                <div class="row g-3">

                  <div class="col-md-3">
                    <label class="form-label">Código</label>
                    <input type="text" class="form-control" name="codigo" value="<?php echo $codigo; ?>" required>
                  </div>

                  <div class="col-md-3">
                    <label class="form-label">Marca</label>
                    <input type="text" class="form-control" name="marca" value="<?php echo $marca; ?>" required>
                  </div>

                  <div class="col-md-3">
                    <label class="form-label">Nombre del producto</label>
                    <input type="text" class="form-control" name="nombre" value="<?php echo $nombre; ?>" required>
                  </div>

                  <div class="col-md-3">
                    <label class="form-label">Color</label>
                    <input type="text" class="form-control" name="color" value="<?php echo $color; ?>">
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Talla</label>
                    <input type="text" class="form-control" name="talla" value="<?php echo $talla; ?>" required>
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Stock</label>
                    <input type="number" class="form-control" name="stock" value="<?php echo $stock; ?>" required>
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Stock Mínimo</label>
                    <input type="number" class="form-control" name="stock_minimo" value="<?php echo $stock_minimo; ?>" required>
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Stock Máximo</label>
                    <input type="number" class="form-control" name="stock_maximo" value="<?php echo $stock_maximo; ?>">
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Precio Compra</label>
                    <input type="number" step="0.01" class="form-control" name="precio_compra" value="<?php echo $precio_compra; ?>" required>
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Precio Venta</label>
                    <input type="number" step="0.01" class="form-control" name="precio_venta" value="<?php echo $precio_venta; ?>" required>
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Fecha de Ingreso</label>
                    <input type="datetime-local" class="form-control" name="fecha_ingreso" value="<?php echo date('Y-m-d\TH:i', strtotime($fecha_ingreso)); ?>">
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Usuario</label>
                    <input type="text" class="form-control" value="<?php echo $usuario_nombre; ?>" readonly>
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Categoría</label>
                    <select name="id_categoria" class="form-select" required>
                      <option value="">-- Seleccione --</option>
                      <?php foreach ($categorias_datos as $categoria) { ?>
                        <option value="<?php echo $categoria['id_categoria']; ?>" <?php if ($categoria['id_categoria'] == $id_categoria_actual) echo 'selected'; ?>>
                          <?php echo $categoria['nombre_categoria']; ?>
                        </option>
                      <?php } ?>
                    </select>
                  </div>

                  <div class="col-md-4 mt-3">
                    <button type="submit" class="btn btn-success">
                      <i class="bi bi-save"></i> Guardar Cambios
                    </button>
                  </div>

                </div>
              </div>

              <!-- Imagen -->
              <div class="col-md-3 text-center">
                <label for="imagen" class="form-label">Imagen del Producto</label>
                <input type="file" name="imagen" id="imagen" class="form-control" onchange="previewImage(event)">
                <input type="hidden" name="image_text" value="<?php echo $imagen; ?>">
                <div class="mt-3 border rounded p-2">
                  <img id="imgPreview" src="<?php echo $URL; ?>/public/images/<?php echo $imagen; ?>" alt="Imagen del producto" class="img-fluid" style="max-height: 250px;">
                </div>
              </div>

            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
</main>

<script>
  function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function() {
      const output = document.getElementById('imgPreview');
      output.src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
  }
</script>

<?php
include('../../layout/mensajes.php');
include('../../layout/parte2.php');
?>
