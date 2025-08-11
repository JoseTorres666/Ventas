<?php
include('../../app/config.php');
include('../../layout/session.php');
include('../../layout/parte1.php');
include('../../app/controller/proveedores/listado_de_proveedores.php');
?>

<style>
  thead th {
    text-align: center;
  }
  .producto-img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
  }
</style>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row mb-3">
        <div class="col-sm-6">
          <h3 class="mb-0 text-primary"><i class="bi bi-eye-fill"></i> Registrar nueva Compra</h3>
        </div>
        <div class="col-sm-6 text-end">
          <a href="<?php echo $URL; ?>/view/compras/" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
          </a>
        </div>
      </div>

      <div class="card card-primary card-outline shadow-sm">
        <div class="card-body">
          <div class="row">

            <!-- Formulario Producto seleccionado -->
            <div class="col-md-6">
              <div class="card-header d-flex justify-content-between align-items-center flex-column flex-md-row">
                <h3 class="card-title mb-2 mb-md-0 text-primary">
                  <i class="bi bi-journal-bookmark-fill me-2"></i> Compras Registradas
                </h3>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalProductos">
                  <i class="bi bi-search"></i>
                  <span>Buscar Productos</span>
                </button>
              </div>

              <div class="row g-3 mt-2">
                <input type="hidden" id="id_producto">

                <div class="col-md-4">
                  <label class="form-label">Código</label>
                  <input type="text" class="form-control" id="codigo" disabled>
                </div>

                <div class="col-md-4">
                  <label class="form-label">Marca</label>
                  <input type="text" class="form-control" id="marca" disabled>
                </div>

                <div class="col-md-4">
                  <label class="form-label">Nombre del producto</label>
                  <input type="text" class="form-control" id="nombre_producto" disabled>
                </div>

                <div class="col-md-4">
                  <label class="form-label">Color</label>
                  <input type="text" class="form-control" id="color" disabled>
                </div>

                <div class="col-md-4">
                  <label class="form-label">Talla</label>
                  <input type="text" class="form-control" id="talla" disabled>
                </div>

                <div class="col-md-4">
                  <label class="form-label">Stock Actual</label>
                  <input type="number" class="form-control" id="stock_actual" disabled>
                </div>

                <div class="col-md-4">
                  <label class="form-label">Precio Compra</label>
                  <input type="text" class="form-control" id="precio_compra" disabled>
                </div>

                <div class="col-md-4">
                  <label class="form-label">Precio Venta</label>
                  <input type="text" class="form-control" id="precio_venta" disabled>
                </div>
              </div>
            </div>

            <!-- Imagen -->
            <div class="col-md-3 text-center">
              <label class="form-label">Imagen del Producto</label>
              <div class="mt-2 border rounded p-2">
                <img id="imagen_producto" src="<?php echo $URL; ?>/public/images/no-image.png" alt="Imagen del producto" class="img-fluid" style="height: 300px; width: auto;">
              </div>
            </div>

            <!-- Formulario Compra -->
            <div class="col-md-3">

              <div class="col-md-12">
                <label for="precio_compra_total" class="form-label">Precio total de la Compra</label>
                <input type="text" name="precio_compra_total" id="precio_compra_total" class="form-control">
              </div>

              <div class="col-md-12">
                <label for="precio_unitario" class="form-label">Precio por unidad</label>
                <input type="text" name="precio_unitario" id="precio_unitario" class="form-control">
              </div>

              <div class="col-md-12">
                <label for="cantidad_compra" class="form-label">Cantidad de la compra</label>
                <input type="number" name="cantidad" id="cantidad_compra" class="form-control" min="0" value="0">
              </div>

              <div class="col-md-12">
                <label for="stock_total" class="form-label">Stock Total</label>
                <input type="number" id="stock_total" class="form-control" disabled>
              </div>

              <div class="col-md-12 mt-3">
                <label class="form-label">Responsable de la compra</label>
                <input type="text" class="form-control" value="<?php echo $nombres_session; ?>" disabled>
                <input type="hidden" name="id_usuario" value="<?php echo $id_usuario_sesion; ?>">
              </div>

              <div class="col-md-12">
                <label for="fecha_compra" class="form-label">Fecha de Compra</label>
                <input type="datetime-local" name="fecha_compra" id="fecha_compra" class="form-control">
              </div>

              <div class="col-md-12 mt-3">
                <button class="btn btn-success shadow-sm" id="btn_guardar_compra" type="button">
                  <i class="bi bi-save2-fill"></i> Guardar Compra
                </button>
              </div>
              <div id="respuesta_create"></div>

              <script>
                $(document).ready(function () {
  // Actualiza stock_total al cambiar cantidad_compra
  $('#cantidad_compra').on('input', function () {
    const stockActual = parseInt($('#stock_actual').val()) || 0;
    const cantidadCompra = parseInt($(this).val()) || 0;
    $('#stock_total').val(stockActual + cantidadCompra);
  });

  // Guardar compra con validaciones
  $('#btn_guardar_compra').click(function (e) {
    e.preventDefault();

    let id_producto = $('#id_producto').val();
    let nro_compra = $('#nro_compra').val();
    let fecha_compra = $('#fecha_compra').val();
    // let id_proveedor = $('#id_proveedor').val(); // QUITADO
    let comprobante = $('#comprobante').val();
    let id_usuario = '<?php echo $id_usuario_sesion ?>';
    let precio_compra_total = $('#precio_compra_total').val();
    let precio_unitario = $('#precio_unitario').val();
    let cantidad_compra = $('#cantidad_compra').val();
    let stock_total = $('#stock_total').val();

    // Validaciones: campos obligatorios (sin id_proveedor)
    if (id_producto === '') return $('#id_producto').focus();
    if (fecha_compra === '') return $('#fecha_compra').focus();
    if (precio_compra_total === '') return $('#precio_compra_total').focus();
    if (precio_unitario === '') return $('#precio_unitario').focus();
    if (cantidad_compra === '') return $('#cantidad_compra').focus();
    if (stock_total === '') return $('#stock_total').focus();

    $.get("../../app/controller/compras/create.php", {
      id_producto,
      nro_compra,
      fecha_compra,
      comprobante,
      id_usuario,
      precio_compra_total,
      precio_unitario,
      cantidad_compra,
      stock_total
    }, function (response) {
      $('#respuesta_create').html(response);
    });
  });
});

              </script>

            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<!-- Modal de productos -->
<div class="modal fade" id="modalProductos" tabindex="-1" aria-labelledby="modalProductosLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">

      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalProductosLabel">
          <i class="bi bi-box-seam-fill"></i> Listado de Productos Activos
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>

      <div class="modal-body">
        <div class="table-responsive">
          <table id="tablaProductos" class="table table-bordered table-hover table-striped" style="width:100%">
            <thead class="table-primary text-center">
              <tr>
                <th>Código</th>
                <th>Imagen</th>
                <th>Marca</th>
                <th>Nombre del producto</th>
                <th>Color</th>
                <th>Talla</th>
                <th>Agregar</th>
              </tr>
            </thead>
            <tbody>
              <?php
              include('../../app/controller/productos/listado_de_productos.php');
              foreach ($productos_datos as $producto) {
                if ($producto['estado'] != 1) continue; // solo activos
              ?>
                <tr class="text-center producto-item">
                  <td><?= htmlspecialchars($producto['codigo']); ?></td>
                  <td>
                    <img src="../../public/images/<?= htmlspecialchars($producto['imagen'] ?: 'default.png'); ?>" alt="Imagen" class="producto-img">
                  </td>
                  <td><?= htmlspecialchars($producto['marca']); ?></td>
                  <td><?= htmlspecialchars($producto['nombre']); ?></td>
                  <td><?= htmlspecialchars($producto['color']); ?></td>
                  <td><?= htmlspecialchars($producto['talla']); ?></td>
                  <td>
                    <button
                      type="button"
                      class="btn btn-success btn-sm btn-agregar-producto"
                      data-producto='<?= htmlspecialchars(json_encode($producto), ENT_QUOTES, 'UTF-8'); ?>'>
                      Agregar
                    </button>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>
</div>

<style>
  .producto-img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
  }
</style>

<!-- DataTables y jQuery -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" />
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
  $(document).ready(function () {
    $('#tablaProductos').DataTable({
      language: {
        url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
      },
      pageLength: 10,
      lengthMenu: [5, 10, 25, 50],
      order: [[3, 'asc']] // ordenar por nombre producto ascendente
    });

    $('#tablaProductos tbody').on('click', '.btn-agregar-producto', function () {
      const producto = $(this).data('producto');

      $('#id_producto').val(producto.id_producto);
      $('#codigo').val(producto.codigo);
      $('#nombre_producto').val(producto.nombre);
      $('#marca').val(producto.marca);
      $('#color').val(producto.color);
      $('#talla').val(producto.talla);
      $('#stock_actual').val(producto.stock);
      $('#precio_compra').val(producto.precio_compra);
      $('#precio_venta').val(producto.precio_venta);
      $('#fecha_ingreso').val(producto.fecha_ingreso);
      $('#usuario_producto').val(producto.usuario_nombre ?? '');
      $('#categoria_producto').val(producto.categoria_nombre ?? '');

      $('#cantidad_compra').val(0);
      $('#stock_total').val(producto.stock);

      $('#imagen_producto').attr('src', '../../public/images/' + (producto.imagen || 'default.png'));

      $('#modalProductos').modal('hide');
    });
  });
</script>

<?php
include('../../layout/mensajes.php');
include('../../layout/parte2.php');
?>
