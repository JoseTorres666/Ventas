<?php
include('../../app/config.php');
include('../../layout/session.php');
include('../../layout/parte1.php');
include('../../app/controller/proveedores/listado_de_proveedores.php');
include('../../app/controller/compras/show_compras.php');
?>
<script>
    thead th {
  text-align: center;
}

</script>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row mb-3">
        <div class="col-sm-6">
          <h3 class="mb-0 text-success"><i class="bi bi-eye-fill"></i> Actualizacion de la compra N°<?php echo $compra['nro_compra'];?></h3>
        </div>
        <div class="col-sm-6 text-end">
          <a href="<?php echo $URL; ?>/view/compras/" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
          </a>
        </div>
      </div>

      <div class="card card-success card-outline shadow-sm">
        <div class="card-body">
          <div class="row">
            <div class="col-md-6">
                <div class="card-header d-flex justify-content-between align-items-center flex-column flex-md-row">
                    <h3 class="card-title mb-2 mb-md-0 text-success">
                    <i class="bi bi-journal-bookmark-fill me-2"></i> Compras Registradas
                    </h3>
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalProductos">
                    <i class="bi bi-search"></i>
                    <span>Buscar Productos</span>
                    </button>
              </div>
              <div class="row g-3">
                <div class="col-md-4">  
                  <input type="text"id="id_producto" value="<?php echo $producto['id']?>" hidden>
                  <label class="form-label">Código</label>
                  <input type="text" class="form-control" id="codigo" value="<?php echo $producto['codigo'];?>" disabled>
                </div>

                <div class="col-md-8">
                  <label class="form-label">Nombre del producto</label>
                  <input type="text" class="form-control" id="nombre_producto" value="<?php echo $producto['nombre'];?>" disabled>
                </div>

                <div class="col-12">
                  <label class="form-label">Descripción</label>
                  <textarea class="form-control" id="descripcion_producto"  rows="1"  disabled><?php echo $producto['descripcion'];?></textarea>
                </div>

                <div class="col-md-4">
                  <label class="form-label">Stock</label>
                  <input type="number" class="form-control" id="stock" value="<?php echo $producto['stock'];?>" disabled>
                </div>

                <div class="col-md-4">
                  <label class="form-label">Precio Compra</label>
                  <input type="text" class="form-control" id="precio_compra" value="<?php echo $producto['precio_compra'];?>" disabled>
                </div>

                <div class="col-md-4">
                  <label class="form-label">Precio Venta</label>
                  <input type="text" class="form-control" id="precio_venta" value="<?php echo $producto['precio_venta'];?>" disabled>
                </div>

                <div class="col-md-4">
                  <label class="form-label">Fecha de Ingreso</label>
                  <input type="text" class="form-control" id="fecha_ingreso" value="<?php echo $producto['fecha_ingreso'];?>"disabled>
                </div>

                <div class="col-md-4">
                  <label class="form-label">Usuario</label>
                  <input type="text" class="form-control" id="usuario_producto"value="<?php echo $usuario['nombre'];?>" disabled>
                </div>

                <div class="col-md-4">
                  <label class="form-label">Categoría</label>
                  <input type="text" class="form-control" id="categoria_producto"value="<?php echo $categoria['nombre'];?>" disabled>
                </div>

                <div class="card-header d-flex justify-content-between align-items-center flex-wrap flex-md-nowrap">
                    <h3 class="card-title text-success m-0">
                        <i class="bi bi-people"></i> Datos del Proveedor
                    </h3>
                    <button class="btn btn-success mt-2 mt-md-0" data-bs-toggle="modal" data-bs-target="#modalProveedores">
                        <i class="bi bi-search"></i>
                        <span>Buscar Proveedor</span>
                    </button>
                </div>

                <div class="col-md-8">
                    <label for="nombre" class="form-label">Nombre del proveedor</label>
                    <input type="text" name="nombre" id="nombre" class="form-control" value="<?php echo $proveedor['nombre'];?>" disabled>
                    <input type="text"id="id_proveedor" value="<?php echo $proveedor['id'];?>"; hidden>
                </div>

                <div class="col-md-4">
                    <label for="celular" class="form-label">Celular</label>
                    <input type="text" name="celular" id="celular" class="form-control" value="<?php echo $proveedor['celular'];?>" disabled>
                </div>

                <div class="col-md-8">
                    <label for="empresa" class="form-label">Empresa</label>
                    <input type="text" name="empresa" id="empresa" class="form-control"value="<?php echo $proveedor['empresa'];?>" disabled>
                </div>

                <div class="col-md-4">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <input type="text" name="telefono" id="telefono" class="form-control"value="<?php echo $proveedor['telefono'];?>" disabled>
                </div>

                <div class="col-md-12">
                    <label for="direccion" class="form-label">Dirección</label>
                    <input type="text" name="direccion" id="direccion" class="form-control"value="<?php echo $proveedor['direccion'];?>" disabled>
                </div>

              </div>
            </div>

            <!-- Imagen -->
            <div class="col-md-3 text-center">
              <label class="form-label">Imagen del Producto</label>
              <div class="mt-2 border rounded p-2">
              <img src="<?php echo $URL; ?>/public/images/<?php echo $producto['imagen']; ?>"
                    alt="Imagen del producto" class="img-fluid" style="height: 300px; width: auto;">
              </div>
            </div>

            <div class="col-md-3">
                <div class="col-md-12">
                    
                    <label for="nro_compra" class="form-label">Nro de Compra</label>
                    <input type="text" name="nro_compra" id="nro_compra" class="form-control" value="<?php echo $compra['nro_compra'];?>">
                </div>

                <div class="col-md-12">
                    <label for="tipo_comprobante" class="form-label">Tipo de comprobante</label>
                    <select name="tipo_comprobante" id="comprobante" class="form-select" required>
                        <option value="" disabled <?php echo empty($compra['tipo_comprobante']) ? 'selected' : ''; ?>><?php echo $compra['tipo_comprobante'];?></option>
                        <option value="RECIBO" <?php echo ($compra['tipo_comprobante'] === 'RECIBO') ? 'selected' : ''; ?>>RECIBO</option>
                        <option value="FACTURA" <?php echo ($compra['tipo_comprobante'] === 'FACTURA') ? 'selected' : ''; ?>>FACTURA</option>
                    </select>
                </div>


                <div class="col-md-12">
                    <label for="precio_compra" class="form-label">Precio total de la Compra</label>
                    <input type="text" name="precio_compra" id="precio_compra_controlador" class="form-control"value="<?php echo $compra['precio_total'];?>">
                </div>

                <div class="col-md-12">
                    <label for="precio_compra" class="form-label">Precio por unidad</label>
                    <input type="text" name="precio_compra" id="precio_unitario" class="form-control" value="<?php echo $compra['precio_unitario'];?>">
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <label for="stock_actual" class="form-label">Stock Actual</label>
                        <input type="number" id="stock_actual" class="form-control" value="<?php echo $producto['stock']=$producto['stock']-$compra['cantidad'];?>" disabled>
                    </div>

                    <div class="col-md-6">
                        <label for="stock_total" class="form-label">Stock Total</label>
                        <input type="number" id="stock_total" class="form-control" disabled>
                    </div>
                </div>

                <div class="col-md-12">
                    <label for="cantidad" class="form-label">Cantidad de la compra</label>
                    <input type="number" name="cantidad" id="cantidad_compra" class="form-control"value="<?php echo $compra['cantidad'];?>">
                </div>
                <script>
                    $('#cantidad_compra').keyup(function(){
                        sumacantidades();
                    });
                    sumacantidades();
                    function sumacantidades(){
                        var stock_actual = $('#stock_actual').val();
                        var stock_compta = $('#cantidad_compra').val();
                        var total = parseInt(stock_actual)+parseInt(stock_compta);
                        $('#stock_total').val(total);
                    }
                </script>

                <div class="col-md-12">
                    <label class="form-label">Responsable de la compra</label>
                    <input type="text" class="form-control" value="<?php echo $usuario['nombre']; ?>" disabled>
                </div>


                <div class="col-md-12">
                    <label for="fecha_compra" class="form-label">Fecha de Compra</label>
                    <input type="datetime-local" name="fecha_compra" id="fecha_compra" class="form-control" value="<?php echo $compra['fecha_compra'];?>">
                </div>

                <div class="col-md-12 mt-3 ">
                    <button class="btn btn-success shadow-sm" id="btn_actualizar_compra">
                        <i class="bi bi-save2-fill"></i> Actualizar Compra
                    </button>
                </div>
                <div id="respuesta_update"></div>
                <script>
                    $('#btn_actualizar_compra').click(function (e) {
                    e.preventDefault();

                    var id_compra = '<?php echo $compra['id'];?>';
                    var id_producto = $('#id_producto').val();
                    var nro_compra = $('#nro_compra').val();
                    var fecha_compra = $('#fecha_compra').val();
                    var id_proveedor = $('#id_proveedor').val();
                    var comprobante = $('#comprobante').val();
                    var id_usuario = '<?php echo $id_usuario_sesion ?>';
                    var precio_compra_controlador = $('#precio_compra_controlador').val();
                    var precio_unitario = $('#precio_unitario').val();
                    var cantidad_compra = $('#cantidad_compra').val();
                    var stock_total = $('#stock_total').val();
                    

                    if (id_producto == "") {
                        $('#id_producto').focus();
                    } else if (nro_compra == "") {
                        $('#nro_compra').focus();
                    } else if (fecha_compra == "") {
                        $('#fecha_compra').focus();
                    } else if (id_proveedor == "") {
                        $('#id_proveedor').focus();
                    } else if (comprobante == "") {
                        $('#comprobante').focus();
                    } else if (precio_compra_controlador == "") {
                        $('#precio_compra_controlador').focus();
                    } else if (precio_unitario == "") {
                        $('#precio_unitario').focus();
                    } else if (cantidad_compra == "") {
                        $('#cantidad_compra').focus();
                    }else if (stock_total == "") {
                        $('#stock_total').focus();
                    } else {
                        var url = "../../app/controller/compras/update.php";
                        $.get(url, {
                            id_compra: id_compra,
                            id_producto: id_producto,
                            nro_compra: nro_compra,
                            fecha_compra: fecha_compra,
                            id_proveedor: id_proveedor,
                            comprobante: comprobante,
                            id_usuario: id_usuario,
                            precio_compra_controlador: precio_compra_controlador,
                            precio_unitario: precio_unitario,
                            cantidad_compra: cantidad_compra,
                            stock_total: stock_total
                        }, function(response) {
                            $('#respuesta_update').html(response);
                        });
                    }
                });

                </script>
            </div>

            <div class="col-md-6">
                
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<!-- modal de productos-->
<div class="modal fade" id="modalProductos" tabindex="-1" aria-labelledby="modalProductosLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      
      <!-- Encabezado del modal -->
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="modalProductosLabel">
          <i class="bi bi-box-seam-fill"></i> Listado de Productos
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>

      <!-- Cuerpo del modal -->
      <div class="modal-body">
      <div class="d-flex justify-content-end mb-3">
        <div class="input-group" style="max-width: 300px;">
          <input type="text" id="buscador" class="form-control" placeholder="Buscar producto...">
          <span class="input-group-text"><i class="bi bi-search"></i></span>
        </div>
      </div>

        <!-- Tabla de productos -->
        <div class="table-responsive">
          <table class="table table-bordered table-hover table-striped" id="tablas_modal">
            <thead class="table-success text-center">
              <tr>
                <th>Código</th>
                <th>Imagen</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Stock</th>
                <th>Precio Venta</th>
                <th>Agregar</th>
              </tr>
            </thead>
            <tbody id="resultado-productos">
              <?php
              include('../../app/controller/productos/listado_de_productos.php');
              foreach ($productos_datos as $producto) { ?>
                <tr class="text-center producto-item">
                  <td><?= $producto['codigo']; ?></td>
                  <td>
                    <img src="../../public/images/<?= $producto['imagen']; ?>" class="img-thumbnail producto-img" alt="Imagen del producto">
                  </td>
                  <td><?= $producto['nombre']; ?></td>
                  <td><?= $producto['descripcion']; ?></td>
                  <td><?= $producto['stock']; ?></td>
                  <td><?= number_format((float)$producto['precio_venta'], 2); ?> Bs</td>
                  <td><button 
                        type="button" 
                        class="btn btn-success btn-sm btn-agregar-producto"
                        data-producto='<?= json_encode($producto); ?>'>
                        Agregar
                      </button>
                      <script>
                        $(document).ready(function () {
                        // Delegación de eventos
                        $('#resultado-productos').on('click', '.btn-agregar-producto', function () {
                            // Obtener los datos del producto a través de "data-producto"
                            const producto = $(this).data('producto');

                            // Llenar los campos del formulario con los datos del producto
                            $('#id_producto').val(producto.id_producto);
                            $('#codigo').val(producto.codigo);
                            $('#nombre_producto').val(producto.nombre);
                            $('#descripcion_producto').val(producto.descripcion);
                            $('#stock').val(producto.stock);
                            $('#stock_actual').val(producto.stock);
                            $('#stock_minimo').val(producto.stock_minimo);
                            $('#stock_maximo').val(producto.stock_maximo);
                            $('#precio_compra').val(producto.precio_compra);
                            $('#precio_venta').val(producto.precio_venta);
                            $('#fecha_ingreso').val(producto.fecha_ingreso);
                            $('#usuario_producto').val(producto.usuario_nombre);
                            $('#categoria_producto').val(producto.categoria_nombre);

                            // Cambiar la imagen del producto
                            $('.img-fluid').attr('src', '../../public/images/' + producto.imagen);

                            // Cerrar el modal
                            $('#modalProductos').modal('hide');
                        });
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
</div>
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

<!-- modal de proveedores-->
<div class="modal fade" id="modalProveedores" tabindex="-1" aria-labelledby="modalProveedoresLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      
      <!-- Encabezado del modal -->
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="modalProveedoresLabel">
          <i class="bi bi-box-seam-fill"></i> Listado de Proveedores
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>

      <!-- Cuerpo del modal -->
      <div class="modal-body">
        <!-- Tabla de proveedores -->
        <div class="table-responsive">
          <table id="tabla_proveedores" class="table table-bordered table-hover table-striped">
            <thead class="table-success text-center">
              <tr>
                <th class="text-center">N°</th>
                <th class="d-none">id</th>
                <th class="text-center">Nombre Proveedor</th>
                <th class="text-center">Celular</th>
                <th class="text-center">Empresa</th>
                <th class="text-center">Telefono</th>
                <th class="text-center">Direccion</th>
                <th class="text-center">Seleccionar</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              $contador = 1;
              foreach ($Proveedores_datos as $Proveedores_dato) { 
              ?>
              <tr class="text-center">
                <td><?= $contador++ ?></td>
                <td class="d-none"><?= $Proveedores_dato['id_proveedor'] ?></td>
                <td><?= $Proveedores_dato['nombre_proveedor'] ?></td>
                <td><?= $Proveedores_dato['celular'] ?></td>
                <td><?= $Proveedores_dato['empresa'] ?></td>
                <td><?= $Proveedores_dato['telefono'] ?></td>
                <td><?= $Proveedores_dato['direccion'] ?></td>
                <td>
                  <button type="button" class="btn btn-success btn-sm" 
                  onclick='seleccionarProveedor(
                    "<?= htmlspecialchars($Proveedores_dato['id_proveedor']) ?>",
                    "<?= htmlspecialchars($Proveedores_dato['nombre_proveedor']) ?>",
                    "<?= htmlspecialchars($Proveedores_dato['celular']) ?>",
                    "<?= htmlspecialchars($Proveedores_dato['empresa']) ?>",
                    "<?= htmlspecialchars($Proveedores_dato['telefono']) ?>",
                    "<?= htmlspecialchars($Proveedores_dato['direccion']) ?>"
                    )'>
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

<!-- Función JavaScript fuera del bucle -->
<script>
  function seleccionarProveedor(id_proveedor, nombre, celular, empresa, telefono, direccion) {
    $('#id_proveedor').val(id_proveedor);
    $('#nombre').val(nombre);
    $('#celular').val(celular);
    $('#empresa').val(empresa);
    $('#telefono').val(telefono);
    $('#direccion').val(direccion);

    // Cerramos el modal
    $('#modalProveedores').modal('hide');
  }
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

<script>
  $(document).ready(function() {
    $('#tabla_proveedores').DataTable({
      pageLength: 10,
      lengthMenu: [[10, 20, -1], [10, 20, 'Todos']],
      language: {
        url: "https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json" // Asegúrate de usar https://
      }
    });
  });
</script>
<?php
include('../../layout/mensajes.php');
include('../../layout/parte2.php');
?>
