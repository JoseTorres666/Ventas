<?php
include('../../app/config.php');
include('../../layout/session.php');
include('../../layout/parte1.php');
include('../../app/controller/productos/listado_de_productos.php');
?>

<style>
  thead th {
    text-align: center !important;
  }

  table.dataTable th {
    text-align: center !important;
  }

  .img-producto {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 5px;
  }
</style>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row mb-3">
        <div class="col-sm-6">
          <h3 class="mb-0 text-primary">
            <i class="bi bi-box-seam-fill"></i> Listado de Productos
          </h3>
        </div>
        <div class="col-sm-6 mt-2 mt-sm-0 text-end">
          <a href="<?php echo $URL; ?>/view/productos/create.php" class="btn btn-primary">
            <i class="bi bi-plus-square me-1"></i> Agregar producto
          </a>
        </div>
      </div>

      <div class="row">
        <div class="col-12">
          <div class="card card-primary card-outline shadow-sm">
          <div class="card-header d-flex justify-content-between align-items-center flex-column flex-md-row">
            <h3 class="card-title mb-2 mb-md-0 text-primary">
              <i class="bi bi-archive-fill"></i> Productos registrados
            </h3>
            <div class="input-group" style="max-width: 300px;">
              <input type="text" id="buscador" class="form-control" placeholder="Buscar producto...">
              <span class="input-group-text"><i class="bi bi-search"></i></span>
            </div>
          </div>


            <div class="card-body">
              <div class="table-responsive">
                <table id="tabla_productos" class="table table-bordered table-hover table-striped">
                  <thead class="table-primary text-center">
                    <tr>
                      <th>Código</th>
                      <th>Marca</th>
                      <th>Imagen</th>
                      <th>Nombre</th>
                      <th>Color</th>
                      <th>Talla</th>
                      <th>Stock</th>
                      <th>Precio Venta</th>
                      <th>Categoría</th>
                      <th>Acciones</th>
                    </tr>
                  </thead>
                  <tbody id="resultado-productos">
                    <?php foreach ($productos_datos as $productos_dato) { ?>
                      <tr class="text-center">
                        <td><?php echo $productos_dato['codigo']; ?></td>
                        <td><?php echo $productos_dato['marca']; ?></td>
                        <td><img src="../../public/images/<?php echo $productos_dato['imagen']; ?>" class="img-producto"></td>
                        <td><?php echo $productos_dato['nombre']; ?></td>
                        <td><?php echo $productos_dato['color']; ?></td>
                        <td><?php echo $productos_dato['talla']; ?></td>
                        <?php 
                          $stock_actual = $productos_dato['stock'];
                          $stock_maximo = $productos_dato['stock_maximo'];
                          $stock_minimo = $productos_dato['stock_minimo'];

                          if ($stock_actual >= $stock_maximo) { ?>
                              <td style="background-color:rgb(108, 202, 108)"><?php echo $stock_actual; ?></td>
                          <?php
                          } else if ($stock_actual <= $stock_minimo) { ?>
                              <td style="background-color:rgb(245, 75, 75)"><?php echo $stock_actual; ?></td>
                          <?php
                          } else { ?>
                              <td><?php echo $stock_actual; ?></td>
                          <?php
                          }
                        ?>
                        <td><?php echo number_format(floatval($productos_dato['precio_venta']), 2); ?> Bs</td>
                        <td><?php echo $productos_dato['categoria_nombre']; ?></td>
                        <td>
                          <a href="<?php echo $URL; ?>/view/productos/show.php?id=<?php echo $productos_dato['id_producto']; ?>" class="btn btn-primary btn-sm"><i class="bi bi-eye"></i></a>
                          <a href="<?php echo $URL; ?>/view/productos/update.php?id=<?php echo $productos_dato['id_producto']; ?>" class="btn btn-success btn-sm"><i class="bi bi-pencil-square"></i></a>
                          <a href="<?php echo $URL; ?>/view/productos/delete.php?id=<?php echo $productos_dato['id_producto']; ?>" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></a>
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
    </div>
  </div>
</main>

<script>
  $(document).ready(function() {
    $('#tabla_productos').DataTable({
      dom: 'lrtip',
      pageLength: 10,
      lengthMenu: [[10, 20, -1], [10, 20, 'Todos']],
      language: {
        url: "https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
      }
    });
  });
</script>
<script>
  document.getElementById('buscador').addEventListener('keyup', function () {
    const query = this.value;
    const xhr = new XMLHttpRequest();
    xhr.open('GET', 'buscar_producto_ajax.php?buscar=' + encodeURIComponent(query), true);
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
