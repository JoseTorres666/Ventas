<?php
// Incluye solo las configuraciones y funciones necesarias
include('../../app/config.php');
include('../../layout/session.php');
include('../../app/controller/ventas/listado_de_ventas.php');
include('../../app/controller/clientes/listado_de_clientes.php');
include('../../app/controller/productos/listado_de_productos.php');

include('../../layout/parte1.php'); // Solo carga el layout al final de los includes de lógica
?>

<style>
    th, td { text-align: center; vertical-align: middle; }
    .producto-img { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; }
</style>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row mb-3">
        <div class="col-sm-6">
          <!-- Mejor obtener el número de ventas con SQL COUNT -->
          <?php 
          $contador_de_ventas = count($ventas_datos) + 1; 
          ?>
          <h3 class="mb-0 text-primary"><i class="bi bi-eye-fill"></i> Registrar nueva Venta </h3>
        </div>
        <div class="col-sm-6 text-end">
          <a href="<?= $URL; ?>/view/ventas/" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
          </a>
        </div>
      </div>

      <div class="card card-primary card-outline shadow-sm">
        <div class="card-body">
          <div class="row mb-3">
            <div class="col-12">

              <!-- Header tabla productos en carrito -->
              <div class="card-header d-flex justify-content-between align-items-center flex-column flex-md-row">
                <h3 class="card-title mb-2 mb-md-0 text-primary">
                  <i class="bi bi-journal-bookmark-fill me-2"></i> Registro de Venta N° <?= $contador_de_ventas; ?>
                </h3>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalProductos">
                  <i class="bi bi-search"></i> Buscar Productos
                </button>
              </div>

              <div class="table-responsive">
                <table class="table table-bordered text-center">
                  <thead>
                    <tr>
                      <th>Nro</th><th>Imagen</th><th>Producto</th><th>Color</th><th>Talla</th>
                      <th>Cantidad</th><th>P/Unitario</th><th>Sub Total</th><th>Acción</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    // Traer carrito con consulta preparada (ideal hacerlo en controller)
                    $sql_carrito = "SELECT c.*, p.nombre AS nombre_producto, p.precio_venta, p.color, p.talla, p.imagen, p.stock, p.id_producto
                                    FROM tb_carrito c 
                                    INNER JOIN tb_productos p ON c.id_producto = p.id_producto 
                                    WHERE c.estado = 1 AND c.nro_venta = :nro_venta";
                    $query_carrito = $pdo->prepare($sql_carrito);
                    $query_carrito->execute(['nro_venta' => $contador_de_ventas]);
                    $carrito_datos = $query_carrito->fetchAll(PDO::FETCH_ASSOC);

                    $total = 0;
                    foreach ($carrito_datos as $index => $item):
                      $subtotal = $item['cantidad'] * $item['precio_venta'];
                      $total += $subtotal;
                    ?>
                    <tr>
                      <td><?= $index + 1 ?>
                        <input type="hidden" id="id_producto<?= $index + 1 ?>" value="<?= $item['id_producto'] ?>">
                      </td>
                      <td><img src="../../public/images/<?= htmlspecialchars($item['imagen']) ?>" style="width: 50px; border-radius: 4px;"></td>
                      <td><?= htmlspecialchars($item['nombre_producto']) ?></td>
                      <td><?= htmlspecialchars($item['color']) ?></td>
                      <td><?= htmlspecialchars($item['talla']) ?></td>
                      <td>
                        <input type="number" min="1" value="<?= $item['cantidad'] ?>" class="form-control cantidad_input" data-index="<?= $index + 1 ?>" style="width:80px;">
                        <input type="hidden" id="stock_de_inventario<?= $index + 1 ?>" value="<?= $item['stock'] ?>">
                      </td>
                      <td>
                        <input type="number" step="0.01" min="0" value="<?= number_format($item['precio_venta'], 2, '.', '') ?>" class="form-control precio_venta_input" data-index="<?= $index + 1 ?>" style="width:100px;">
                      </td>
                      <td><?= number_format($subtotal, 2) ?></td>
                      <td>
                        <form action="../../app/controller/ventas/borrar_carrito.php" method="post" onsubmit="return confirm('¿Eliminar este producto del carrito?');" style="margin:0;">
                          <input type="hidden" name="id_carrito" value="<?= $item['id_carrito'] ?>">
                          <button class="btn btn-danger btn-sm" type="submit"><i class="bi bi-trash3"></i> Borrar</button>
                        </form>
                      </td>
                    </tr>
                    <?php endforeach; ?>
                    <tr>
                      <th colspan="5" class="text-end">Total</th>
                      <th colspan="2" id="total_venta"><?= number_format($total, 2); ?></th>
                      <td></td>
                    </tr>

                  </tbody>
                </table>
              </div>

              <!-- Formulario Registrar Venta -->
              <div class="card mt-3">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap flex-md-nowrap">
                  <h3 class="card-title text-primary m-0"><i class="bi bi-cash-coin"></i> Registrar Venta</h3>
                </div>
                <div class="card-body">
                  <div class="row g-3">
                    <div class="col-md-3">
                      <label for="monto_cancelar" class="form-label">Monto a Cancelar</label>
                      <input type="text" id="monto_cancelar" class="form-control" value="<?= number_format($total, 2) ?>" readonly>
                    </div>
                    <div class="col-md-3">
                      <label for="total_pagado" class="form-label">Total Pagado</label>
                      <input type="number" id="total_pagado" name="total_pagado" class="form-control" placeholder="Ingrese el monto pagado" step="0.01" min="0">
                    </div>
                    <div class="col-md-3">
                      <label for="cambio" class="form-label">Cambio</label>
                      <input type="text" id="cambio" name="cambio" class="form-control" value="0.00" disabled>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                      <button class="btn btn-primary w-100" id="btn_guardar_venta">Guardar Venta</button>
                    </div>
                  </div>
                  <div id="respuesta_registro_venta" class="mt-2"></div>
                </div>
              </div>

            </div> <!-- col-12 -->
          </div> <!-- row -->

        </div> <!-- card-body -->
      </div> <!-- card -->
    </div> <!-- container-fluid -->
  </div> <!-- app-content-header -->
</main>

<!-- Modal productos -->
<div class="modal fade" id="modalProductos" tabindex="-1" aria-labelledby="modalProductosLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalProductosLabel"><i class="bi bi-box-seam-fill"></i> Listado de Productos</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">

        <div class="d-flex justify-content-end mb-3">
          <input type="text" id="buscador" class="form-control" placeholder="Buscar producto..." style="max-width:300px;">
        </div>

        <div class="table-responsive">
          <table class="table table-bordered table-hover table-striped text-center" id="tablas_modal">
            <thead class="table-primary">
              <tr>
                <th>Código</th><th>Imagen</th><th>Nombre</th><th>Color</th><th>Talla</th><th>Stock</th><th>Precio Venta</th><th>Agregar</th>
              </tr>
            </thead>
            <tbody id="resultado-productos">
              <?php foreach ($productos_datos as $producto): ?>
              <tr class="producto-item align-middle">
                <td><?= htmlspecialchars($producto['codigo']) ?></td>
                <td><img src="../../public/images/<?= htmlspecialchars($producto['imagen']) ?>" class="producto-img" alt="Imagen del producto"></td>
                <td><?= htmlspecialchars($producto['nombre']) ?></td>
                <td><?= htmlspecialchars($producto['color']) ?></td>
                <td><?= htmlspecialchars($producto['talla']) ?></td>
                <td><?= htmlspecialchars($producto['stock']) ?></td>
                <td><?= number_format((float)$producto['precio_venta'], 2) ?> Bs</td>
                <td>
                  <button type="button" class="btn btn-primary btn-sm btn-agregar-producto" data-producto='<?= json_encode($producto, JSON_HEX_APOS|JSON_HEX_QUOT) ?>'>Agregar</button>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>

          <div class="row mt-3">
            <div class="col-md-3">
              <label for="producto" class="form-label fw-bold">Producto</label>
              <input type="text" id="producto" class="form-control text-center" disabled>
              <input type="hidden" id="id_producto">
            </div>
            <div class="col-md-2">
              <label for="cantidad" class="form-label fw-bold">Cantidad</label>
              <input type="number" id="cantidad" class="form-control text-center" min="1" value="1">
            </div>
            <div class="col-md-2">
              <label for="precio_unitario" class="form-label fw-bold">P/Unitario</label>
              <input type="text" id="precio_unitario" class="form-control text-center" disabled>
            </div>
            <div class="col-md-2 d-flex align-items-end">
              <button class="btn btn-primary w-100" id="btn_registrar_carrito">Registrar</button>
            </div>
          </div>
          <div id="respuesta_carrito" class="mt-2"></div>

        </div>

      </div>
    </div>
  </div>
</div>

<?php include('../../layout/mensajes.php'); ?>
<?php include('../../layout/parte2.php'); ?>

<!-- Scripts agrupados y organizados -->
<script>
  $(document).ready(function() {
    // DataTable inicialización
    $('#tabla_cliente').DataTable({
      pageLength: 10,
      lengthMenu: [[10, 20, -1], [10, 20, 'Todos']],
      language: { url: "https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json" }
    });

    // Variables para recalcular total
    function recalcularTotal() {
  let total = 0;

  $('.cantidad_input').each(function() {
    let index = $(this).data('index');
    let cantidad = parseInt($(this).val()) || 0;
    let precio = parseFloat($(`.precio_venta_input[data-index="${index}"]`).val()) || 0;

    let subtotal = cantidad * precio;

    // Actualizar el subtotal en la celda correspondiente (columna 8)
    $(this).closest('tr').find('td').eq(7).text(subtotal.toFixed(2));

    total += subtotal;
  });

  // Actualizar el monto total a cancelar
  $('#monto_cancelar').val(total.toFixed(2));

  // Si tienes un campo o celda para mostrar total visible en la tabla, actualízalo aquí:
  $('#total_venta').text(total.toFixed(2));
}

// Inicializar el cálculo al cargar la página
recalcularTotal();

// Recalcular al cambiar cantidad o precio unitario
$(document).on('input', '.cantidad_input, .precio_venta_input', recalcularTotal);

// Cálculo de cambio al ingresar total pagado
$('#total_pagado').on('input', function() {
  const pagado = parseFloat($(this).val()) || 0;
  const montoCancelar = parseFloat($('#monto_cancelar').val()) || 0;
  const cambio = pagado - montoCancelar;
  $('#cambio').val(cambio >= 0 ? cambio.toFixed(2) : '0.00');
});



    // Botón guardar venta
    $('#btn_guardar_venta').click(function() {
      const nro_venta = <?= json_encode($contador_de_ventas) ?>;
      const total_pagado = $('#monto_cancelar').val();

      if (!nro_venta) {
        alert("Debe llenar los datos de la venta");
        return;
      }

      // Actualizar stock para cada producto
      $('.cantidad_input').each(function() {
        const index = $(this).data('index');
        const stock_inventario = parseInt($(`#stock_de_inventario${index}`).val());
        const cantidad = parseInt($(this).val());
        const id_producto = parseInt($(`#id_producto${index}`).val());

        const stock_calculado = stock_inventario - cantidad;

        $.get("../../app/controller/ventas/actualizar_stock.php", {
          id_producto: id_producto,
          stock_calculado: stock_calculado
        });
      });

      // Guardar venta
      $.get("../../app/controller/ventas/registrar_ventas.php", {
        nro_venta: nro_venta,
        total_pagado: total_pagado
      }, function(response) {
        $('#respuesta_registro_venta').html(response);
      });
    });

    // Agregar producto modal
    $('#resultado-productos').on('click', '.btn-agregar-producto', function() {
      const producto = $(this).data('producto');
      $('#id_producto').val(producto.id_producto);
      $('#producto').val(producto.nombre);
      $('#cantidad').val(1);
      $('#precio_unitario').val(producto.precio_venta);
      // Puedes cerrar modal si quieres: $('#modalProductos').modal('hide');
    });

    // Registrar producto al carrito
    $('#btn_registrar_carrito').click(function() {
      const nro_venta = <?= json_encode($contador_de_ventas) ?>;
      const id_producto = $('#id_producto').val();
      const cantidad = $('#cantidad').val();
      const precio_unitario = $('#precio_unitario').val();

      if (!id_producto) {
        alert("Debe seleccionar un producto.");
        return;
      }
      if (!cantidad || cantidad <= 0) {
        alert("Ingrese una cantidad válida.");
        return;
      }
      if (!precio_unitario || precio_unitario <= 0) {
        alert("Ingrese un precio unitario válido.");
        return;
      }

      $.get("../../app/controller/ventas/registrar_carrito.php", {
        nro_venta: nro_venta,
        id_producto: id_producto,
        cantidad: cantidad,
        precio_unitario: precio_unitario
      }, function(response) {
        $('#respuesta_carrito').html(response);
        // Opcional: refrescar la página o actualizar la tabla carrito
      });
    });

    // Buscador productos (usa debounce para evitar muchas peticiones)
    let timeout = null;
    $('#buscador').on('keyup', function() {
      clearTimeout(timeout);
      const query = $(this).val();
      timeout = setTimeout(() => {
        $.get('../productos/buscar_producto_ajax_compra.php', { buscar: query }, function(data) {
          $('#resultado-productos').html(data);
        });
      }, 300);
    });

  });
</script>



<?php
include('../../layout/mensajes.php');
include('../../layout/parte2.php');
?>
