<?php
$id_venta_get=$_GET['id_venta'];
$nro_venta_get=$_GET['nro_venta'];
include('../../app/config.php');
include('../../layout/session.php');
include('../../layout/parte1.php');
include('../../app/controller/ventas/listado_de_ventas.php');
include('../../app/controller/productos/listado_de_productos.php');
include('../../app/controller/clientes/listado_de_clientes.php');
include('../../app/controller/ventas/cargar_venta.php');
include('../../app/controller/clientes/cargar_cliente.php');
?>
<style>
    th, td {
        text-align: center;
        vertical-align: middle;
    }
</style>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row mb-3">
        <div class="col-sm-8">
          <?php 
          $contador_de_ventas = 1;
          foreach ($ventas_datos as $ventas_dato) {
              $contador_de_ventas++;
          }
          ?>
          <h3 class="mb-0 text-danger"><i class="bi bi-eye-fill"></i> Venta N° <?= $nro_venta;?> ¿estas seguro que quieres eliminar?</h3>
        </div>
        <div class="col-sm-4 text-end">
          <a href="<?php echo $URL; ?>/view/ventas/" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
          </a>
        </div>
      </div>

      <div class="card card-danger card-outline shadow-sm">
        <div class="card-body">
          <div class="row mb-3">
            <div class="col-12">
              <div class="card-header d-flex justify-content-between align-items-center flex-column flex-md-row">
                <h3 class="card-title mb-2 mb-md-0 text-danger">
                  <i class="bi bi-journal-bookmark-fill me-2"></i> Registro de Venta N° <?= $nro_venta; ?>
                </h3>
              </div>

              <div class="table-responsive">
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th>Nro</th>
                      <th>Producto</th>
                      <th>Detalle</th>
                      <th>Imagen</th>
                      <th>Cantidad</th>
                      <th>P/Unitario</th>
                      <th>Sub Total</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $contador_de_carrito = 0; 

                    $sql_carrito = "SELECT c.*, p.nombre AS nombre_producto, p.precio_venta, p.descripcion, p.imagen, p.stock, p.id_producto
                                    FROM tb_carrito c 
                                    INNER JOIN tb_productos p ON c.id_producto = p.id_producto 
                                    WHERE c.estado = 1 AND c.nro_venta = $nro_venta";

                    $query_carrito = $pdo->prepare($sql_carrito);
                    $query_carrito->execute();
                    $carrito_datos = $query_carrito->fetchAll(PDO::FETCH_ASSOC);

                    $total = 0;

                    foreach ($carrito_datos as $carrito_dato) {
                      $id_carrito = $carrito_dato['id_carrito'];
                      $id_producto = $carrito_dato['id_producto'];
                      $contador_de_carrito++;
                      $subtotal = $carrito_dato['cantidad'] * $carrito_dato['precio_unitario'];
                      $total += $subtotal;
                    ?>
                    <tr>
                      <td><?= $contador_de_carrito; ?>
                            <input type="text" value="<?php echo $id_producto;?> "id="id_producto<?php echo $contador_de_carrito;?>"hidden>
                    </td>
                      <td><?= htmlspecialchars($carrito_dato['nombre_producto']); ?></td>
                      <td><?= htmlspecialchars($carrito_dato['descripcion']); ?></td>
                      <td>
                        <img src="../../public/images/<?= htmlspecialchars($carrito_dato['imagen']); ?>" style="width: 50px; height: auto; object-fit: cover; border-radius: 4px;">
                      </td>
                      <td><span id="cantidad_Carrito<?php echo $contador_de_carrito; ?>"><?= $carrito_dato['cantidad']; ?></span>
                        <input type="text" value="<?php echo $carrito_dato['stock'];?>" id="stock_de_inventario<?php echo $contador_de_carrito;?>" hidden>
                    </td>
                      <td><?= number_format($carrito_dato['precio_unitario'], 2); ?></td>
                      <td><?= number_format($subtotal, 2); ?></td>
                    </tr>
                    <?php } ?>
                    <tr>
                      <th colspan="6" class="text-end">Total</th>
                      <th colspan="1"><?= number_format($total, 2); ?></th>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <!-- Nueva fila para cliente y registrar venta -->
          <div class="row">
            <!-- Datos del Cliente -->
            <div class="col-md-9 mb-3">
              <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap flex-md-nowrap">
                  <h3 class="card-title text-danger m-0">
                    <i class="bi bi-people"></i> Datos del Cliente
                  </h3>
                </div>
                <?php
                foreach($cargar_clientes as $cargar_cliente){
                    $nombre_cliente = $cargar_cliente['nombre'];
                    $ci_nit = $cargar_cliente['ci_nit'];
                    $celular = $cargar_cliente['celular'];
                }
                ?>
                <div class="card-body">
                  <div class="row g-3">
                    <div class="col-md-4">
                        <input type="text" id="id_cliente" hidden>
                      <label for="nombre_cliente" class="form-label text-center w-100">Nombre del Cliente</label>
                      <input type="text" id="nombre_cliente" name="nombre_cliente" class="form-control" value="<?php echo $nombre_cliente; ?>" disabled>
                    </div>
                    <div class="col-md-4">
                      <label for="ci_nit_cliente" class="form-label text-center w-100">CI/NIT</label>
                      <input type="text" id="ci_nit_cliente" name="ci_nit_cliente" class="form-control"value="<?php echo $ci_nit; ?>" disabled>
                    </div>
                    <div class="col-md-4">
                      <label for="celular_cliente" class="form-label text-center w-100">Celular</label>
                      <input type="text" id="celular_cliente" name="celular_cliente" class="form-control" value="<?php echo $celular; ?>" disabled>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Registrar Venta -->
            <div class="col-md-3 mb-3">
              <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap flex-md-nowrap">
                  <h3 class="card-title text-danger m-0">
                    <i class="bi bi-cash-coin"></i> Registrar Venta
                  </h3>
                </div>
                <div class="card-body">
                <div class="row mb-3">
                    <!-- Monto a Cancelar -->
                    <div class="col-12">
                        <label for="monto_cancelar">Monto Cancelado</label>
                        <input 
                        type="text" 
                        class="form-control" 
                        id="monto_cancelar" 
                        value="<?php echo number_format($ventas_dato['total_pagado'], 2); ?>" 
                        disabled
                        >
                    </div>
                    <div class="col-12 mt-2">
                        <button class="btn btn-danger w-100" id="btn_borrar_venta">
                            Eliminar Venta
                        </button>
                        <div id="btn_borrar_venta"></div>
                        <script>
                            $('#btn_borrar_venta').click(function(){
                            var id_venta = '<?php echo $id_venta_get?>';
                            var nro_venta = '<?= $nro_venta_get;?>';

                            actualizar_stock();

                            function actualizar_stock() {
                                var n = '<?php echo $contador_de_carrito; ?>';

                                for (var i = 1; i <= n; i++) {
                                    var a = '#stock_de_inventario' + i;
                                    var b = '#cantidad_Carrito' + i;
                                    var c = '#id_producto' + i;

                                    var stock_de_inventario = parseInt($(a).val());
                                    var cantidad_carrito = parseInt($(b).html());
                                    var id_producto = parseInt($(c).val());

                                    var stock_calculado = stock_de_inventario + cantidad_carrito;

                                    var url2 = "../../app/controller/ventas/actualizar_stock.php";
                                    $.get(url2, {
                                        id_producto: id_producto,
                                        stock_calculado: stock_calculado
                                    }, function(response) {
                                        // Si se necesita procesar la respuesta, hacerlo aquí
                                    });
                                }
                            }

                            borrar();  // Llamamos a la función borrar

                            function borrar(){
                                var url = "../../app/controller/ventas/borrar_venta.php";
                                $.get(url, {
                                    id_venta: id_venta,
                                    nro_venta: nro_venta
                                }, function(response) {
                                    $('#btn_borrar_venta').html(response);
                                });
                            }
                        });

                        </script>
                        
                    </div>

                    
                </div>
              </div>
            </div>
          </div> <!-- row -->
        </div> <!-- card-body -->
      </div> <!-- card -->
    </div> <!-- container-fluid -->
  </div> <!-- app-content-header -->
</main>


<!-- script del buscador-->
<script>
  document.getElementById('buscador').addEventListener('keyup', function () {
    const query = this.value;
    const xhr = new XMLHttpRequest();
    xhr.open('GET', '../productos/buscar_producto_ajax_compra.php?buscar=' + encodeURIComponent(query), true);
    xhr.onload = function () {
      if (xhr.status === 200) {
        document.getElementById('resultado-productos').innerHTML = xhr.responseText;
      }
    };
    xhr.send();
  });
</script>

<!-- Modal Buscar Cliente -->
<div class="modal fade" id="modalcliente" tabindex="-1" aria-labelledby="modalClienteLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="modalClienteLabel">
          <i class="bi bi-people"></i> Lista de Clientes
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <div class="d-flex justify-content-end mb-3">
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalRegistrarCliente">
                <i class="bi bi-person-plus-fill"></i> Registrar nuevo Cliente
            </button>
        </div>
        <table id="tabla_cliente" class="table table-bordered table-hover table-striped">
          <thead class="table-danger text-center">
            <tr>
              <th>N°</th>
              <th>Nombre Completo</th>
              <th>CI/Nit</th>
              <th>Celular</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php 
            $contador = 1;
            foreach ($clientes_datos as $cliente) {
              $id_cliente = $cliente['id_cliente']; ?>
              <tr>
                <td class="text-center"><?php echo $contador++; ?></td>
                <td><?php echo $cliente['nombre']; ?></td>
                <td><?php echo $cliente['ci_nit']; ?></td>
                <td><?php echo $cliente['celular']; ?></td>
                <td class="text-center">
                  <button class="btn btn-danger" id="btn_pasar_cliente<?php echo $id_cliente; ?>" >
                    <i class="bi bi-check-circle"></i> Seleccionar
                  </button>
                    <script>
                        // Evento para el botón de seleccionar
                        $('#btn_pasar_cliente<?php echo $id_cliente; ?>').click(function() {
                            var id_cliente = '<?php echo $cliente['id_cliente']; ?>';
                            $('#id_cliente').val(id_cliente);
                            var nombre_cliente = '<?php echo $cliente['nombre']; ?>';
                            $('#nombre_cliente').val(nombre_cliente);
                            var ci_nit_cliente = '<?php echo $cliente['ci_nit']; ?>';
                            $('#ci_nit_cliente').val(ci_nit_cliente);
                            var celular_cliente = '<?php echo $cliente['celular']; ?>';
                            $('#celular_cliente').val(celular_cliente);

                            $('#modalcliente').modal('toggle');

                        });
                    </script>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal Registrar Cliente -->
<div class="modal fade" id="modalRegistrarCliente" tabindex="-1" aria-labelledby="modalRegistrarClienteLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered" style="max-width: 400px;">
    <div class="modal-content shadow-lg border-0 rounded-4">
      <!-- Encabezado -->
      <div class="modal-header bg-success text-white rounded-top-4">
        <h5 class="modal-title" id="modalRegistrarClienteLabel">
          <i class="bi bi-person-plus-fill"></i> Registrar Cliente
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <!-- Cuerpo -->
      <div class="modal-body px-4 py-3">
        <form id="form_registro_cliente" method="POST" action="../../app/controller/clientes/guardar_clientes.php">
          <!-- Nombre -->
          <div class="mb-3">
            <label for="nombre_cliente" class="form-label fw-semibold">Nombre Completo</label>
            <input type="text" class="form-control" id="nombre_cliente" name="nombre" placeholder="Ej: Juan Pérez" required>
          </div>
          <!-- CI/NIT -->
          <div class="mb-3">
            <label for="ci_nit_cliente" class="form-label fw-semibold">CI/NIT</label>
            <input type="text" class="form-control" id="ci_nit_cliente" name="ci_nit" placeholder="Ej: 12345678" required>
          </div>
          <!-- Celular -->
          <div class="mb-3">
            <label for="celular_cliente" class="form-label fw-semibold">Celular</label>
            <input type="text" class="form-control" id="celular_cliente" name="celular" placeholder="Ej: 71234567" required>
          </div>
          <!-- Footer del Formulario -->
          <div class="modal-footer px-0 mt-3">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-success">Guardar Cliente</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>




<script>
  $(document).ready(function() {
    $('#tabla_cliente').DataTable({
      pageLength: 10,
      lengthMenu: [[10, 20, -1], [10, 20, 'Todos']],
      language: {
        url: "https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
      }
    });
  });
</script>


<style>
  .producto-img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
  }
</style>
<!-- script del buscador-->
<script>
  document.getElementById('buscador').addEventListener('keyup', function () {
    const query = this.value;
    const xhr = new XMLHttpRequest();
    xhr.open('GET', '../productos/buscar_ajax_compra.php?buscar=' + encodeURIComponent(query), true);
    xhr.onload = function () {
      if (xhr.status === 200) {
        document.getElementById('resultado-productos').innerHTML = xhr.responseText;
      }
    };
    xhr.send();
  });
</script>


<?php
include('../../layout/mensajes.php');
include('../../layout/parte2.php');
?>
