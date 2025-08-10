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
          <h3 class="mb-0 text-primary">
            <i class="bi bi-eye-fill"></i> Detalle del Producto n°<?php echo $compra['nro_compra']; ?>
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
                  <input type="text" class="form-control" value="<?= $producto['codigo']; ?>" disabled>
                </div>

                <div class="col-md-8">
                  <label class="form-label">Nombre del producto</label>
                  <input type="text" class="form-control" value="<?= $producto['nombre']; ?>" disabled>
                </div>

                <div class="col-12">
                  <label class="form-label">Descripción</label>
                  <textarea class="form-control" rows="1" disabled><?= $producto['descripcion']; ?></textarea>
                </div>

                <div class="col-md-4">
                  <label class="form-label">Stock</label>
                  <input type="number" class="form-control" value="<?= $producto['stock']; ?>" disabled>
                </div>

                <div class="col-md-4">
                  <label class="form-label">Precio Compra</label>
                  <input type="text" class="form-control" value="<?= $producto['precio_compra']; ?>" disabled>
                </div>

                <div class="col-md-4">
                  <label class="form-label">Precio Venta</label>
                  <input type="text" class="form-control" value="<?= $producto['precio_venta']; ?>" disabled>
                </div>

                <div class="col-md-4">
                  <label class="form-label">Fecha de Ingreso</label>
                  <input type="text" class="form-control" value="<?= $producto['fecha_ingreso']; ?>" disabled>
                </div>

                <div class="col-md-4">
                  <label class="form-label">Usuario</label>
                  <input type="text" class="form-control" value="<?= $usuario['nombre']; ?>" disabled>
                </div>

                <div class="col-md-4">
                  <label class="form-label">Categoría</label>
                  <input type="text" class="form-control" value="<?= $categoria['nombre']; ?>" disabled>
                </div>

                <!-- Proveedor -->
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap flex-md-nowrap mt-4">
                  <h3 class="card-title text-primary m-0">
                    <i class="bi bi-people"></i> Datos del Proveedor
                  </h3>
                </div>

                <div class="col-md-8">
                  <label class="form-label">Nombre del proveedor</label>
                  <input type="text" class="form-control" value="<?= $proveedor['nombre']; ?>" disabled>
                </div>

                <div class="col-md-4">
                  <label class="form-label">Celular</label>
                  <input type="text" class="form-control" value="<?= $proveedor['celular']; ?>" disabled>
                </div>

                <div class="col-md-8">
                  <label class="form-label">Empresa</label>
                  <input type="text" class="form-control" value="<?= $proveedor['empresa']; ?>" disabled>
                </div>

                <div class="col-md-4">
                  <label class="form-label">Teléfono</label>
                  <input type="text" class="form-control" value="<?= $proveedor['telefono']; ?>" disabled>
                </div>

                <div class="col-md-12">
                  <label class="form-label">Dirección</label>
                  <input type="text" class="form-control" value="<?= $proveedor['direccion']; ?>" disabled>
                </div>
              </div>
            </div>

            <!-- Imagen -->
            <div class="col-md-3 text-center">
              <label class="form-label">Imagen del Producto</label>
              <div class="mt-2 border rounded p-2">
                <img src="<?= $URL; ?>/public/images/<?= $compras_datos['imagen']; ?>"
                     alt="Imagen del producto" class="img-fluid" style="height: 300px; width: auto;">
              </div>
            </div>

            <!-- Información de la compra -->
            <div class="col-md-3">
              <div class="col-md-12">
                <label class="form-label">Nro de Compra</label>
                <input type="text" class="form-control" value="<?= $compra['nro_compra']; ?>" disabled>
              </div>

              <div class="col-md-12">
                <label class="form-label">Tipo de comprobante</label>
                <input type="text" class="form-control" value="<?= $compra['tipo_comprobante']; ?>" disabled>
              </div>

              <div class="col-md-12">
                <label class="form-label">Precio total de la Compra</label>
                <input type="text" class="form-control" value="<?= $compra['precio_total']; ?>" disabled>
              </div>

              <div class="col-md-12">
                <label class="form-label">Precio por unidad</label>
                <input type="text" class="form-control" value="<?= $compra['precio_unitario']; ?>" disabled>
              </div>


              <div class="col-md-12">
                <label class="form-label">Cantidad de la compra</label>
                <input type="number" class="form-control" value="<?= $compra['cantidad']; ?>" disabled>
              </div>

              <div class="col-md-12">
                <label class="form-label">Responsable de la compra</label>
                <input type="text" class="form-control" value="<?= $usuario['nombre']; ?>" disabled>
              </div>

              <div class="col-md-12">
                <label class="form-label">Fecha de Compra</label>
                <input type="datetime-local" class="form-control" value="<?= $compra['fecha_compra']; ?>" disabled>
              </div>
            </div>

          </div>
        </div>
      </div>

    </div>
  </div>
</main>

<?php include('../../layout/parte2.php'); ?>
