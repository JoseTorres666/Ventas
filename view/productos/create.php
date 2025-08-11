<?php
include('../../app/config.php');
include('../../layout/session.php');
include('../../layout/parte1.php');
include('../../app/controller/categorias/listado_de_categorias.php');
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row mb-3">
        <div class="col-sm-6">
          <h3 class="mb-0 text-primary"><i class="bi bi-plus-square-fill"></i> Registrar nuevo producto</h3>
        </div>
        <div class="col-sm-6 mt-2 mt-sm-0 text-end">
          <a href="<?php echo $URL; ?>/view/productos/" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
          </a>
        </div>
      </div>

      <form action="<?php echo $URL; ?>/app/controller/productos/create.php" method="post" enctype="multipart/form-data">
        <div class="card card-primary card-outline shadow-sm">
          <div class="card-body">
            <div class="row">
              <!-- Formulario principal -->
              <div class="col-md-9">
                <div class="row g-3">

                  <div class="col-md-4">
                    <label for="codigo" class="form-label">Código *</label>
                    <input type="text" name="codigo" class="form-control" required>
                  </div>

                  <div class="col-md-4">
                    <label for="marca" class="form-label">Marca *</label>
                    <input type="text" name="marca" class="form-control" required>
                  </div>

                  <div class="col-md-4">
                    <label for="nombre" class="form-label">Nombre del producto *</label>
                    <input type="text" name="nombre" class="form-control" required>
                  </div>

                  <div class="col-md-4">
                    <label for="color" class="form-label">Color</label>
                    <input type="text" name="color" class="form-control" required>
                  </div>

                  <div class="col-md-4">
                    <label for="talla" class="form-label">Talla</label>
                    <input type="text" name="talla" class="form-control" required>
                  </div>

                  <div class="col-md-4">
                    <label for="stock" class="form-label">Stock actual *</label>
                    <input type="number" name="stock" class="form-control" required>
                  </div>

                  <div class="col-md-4">
                    <label for="stock_minimo" class="form-label">Stock Mínimo</label>
                    <input type="number" name="stock_minimo" class="form-control" value="5">
                  </div>

                  <div class="col-md-4">
                    <label for="stock_maximo" class="form-label">Stock Máximo</label>
                    <input type="number" name="stock_maximo" class="form-control">
                  </div>

                  <div class="col-md-4">
                    <label for="precio_compra" class="form-label">Precio Compra *</label>
                    <input type="number" step="0.01" name="precio_compra" class="form-control" required>
                  </div>

                  <div class="col-md-4">
                    <label for="precio_venta" class="form-label">Precio Venta *</label>
                    <input type="number" step="0.01" name="precio_venta" class="form-control" required>
                  </div>

                  <div class="col-md-4">
                    <label for="fecha_ingreso" class="form-label">Fecha de Ingreso *</label>
                    <input type="datetime-local" name="fecha_ingreso" class="form-control" required>
                  </div>

                  <div class="col-md-4">
                    <label for="" class="form-label">Usuario *</label>
                    <input type="text" class="form-control" value="<?php echo $nombres_session; ?>" disabled>
                    <input type="hidden" name="id_usuario" value="<?php echo $id_usuario_sesion; ?>">
                  </div>

                  <div class="col-md-4">
                    <label for="id_categoria" class="form-label">Categoría *</label>
                    <select name="id_categoria" class="form-select" required>
                      <option value="">-- Seleccione --</option>
                      <?php foreach ($categorias_datos as $categoria) { ?>
                        <option value="<?php echo $categoria['id_categoria']; ?>">
                          <?php echo $categoria['nombre_categoria']; ?>
                        </option>
                      <?php } ?>
                    </select>
                  </div>

                </div>
              </div>

              <!-- Imagen -->
              <div class="col-md-3 text-center">
                <label for="imagen" class="form-label">Imagen del Producto</label>
                <input type="file" name="image" id="imagen" class="form-control" onchange="previewImage(event)">
                <div class="mt-3 border rounded p-2">
                  <img id="imgPreview" alt="Vista previa" class="img-fluid" style="max-height: 250px;">
                </div>
              </div>
            </div>
          </div>
          <div class="card-footer text-end">
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button>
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
