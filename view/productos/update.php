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

                  <div class="col-md-4">
                    <label class="form-label">Código</label>
                    <input type="text" class="form-control" name="codigo" value="<?php echo $codigo; ?>" required>
                  </div>

                  <div class="col-md-8">
                    <label class="form-label">Nombre del producto</label>
                    <input type="text" class="form-control" name="nombre" value="<?php echo $nombre; ?>" required>
                  </div>

                  <div class="col-12">
                    <label class="form-label">Descripción</label>
                    <textarea class="form-control" name="descripcion" rows="3"><?php echo $descripcion; ?></textarea>
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Stock</label>
                    <input type="number" class="form-control" name="stock" value="<?php echo $stock; ?>" required>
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
                    <input type="datetime" class="form-control" name="fecha_ingreso" value="<?php echo $fecha_ingreso; ?>">
                  </div>

                  <div class="col-md-4">
                    <label class="form-label">Usuario</label>
                    <input type="text" class="form-control" value="<?php echo $nombres; ?>" readonly>
                  </div>

                  <div class="col-md-4">
                    <div class="form-group">
                      <label class="form-label">Categoría</label>
                      <div style="display: flex">
                        <select name="id_categoria" class="form-select">
                          <?php foreach ($categorias_datos as $categoria) { ?>
                            <option value="<?php echo $categoria['id_categoria']; ?>" 
                              <?php if ($categoria['id_categoria'] == $id_categoria_actual) echo 'selected'; ?>>
                              <?php echo $categoria['nombre_categoria']; ?>
                            </option>
                          <?php } ?>
                        </select>
                      </div>
                    </div>
                  </div>

                  <div class="col-md-4 ">
                    <div class="form-group">
                      <label class="form-label"></label>
                      <div style="display: flex">
                        <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Guardar Cambios</button>
                      </div>
                    </div>
                  </div>

                </div>
              </div>
              <!-- Imagen -->
              <div class="col-md-3 text-center">
                <label for="imagen" class="form-label">Imagen del Producto</label>
                <input type="file" name="imagen" id="imagen" class="form-control" onchange="previewImage(event)">
                <input type="hidden" name="image_text" value="<?php echo $imagen; ?>">
                <div class="mt-3 border rounded p-2">
                <img id="imgPreview" src="<?php echo $URL; ?>/public/images/<?php echo $imagen; ?>"
                  alt="Imagen del producto" class="img-fluid" style="max-height: 250px;">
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
