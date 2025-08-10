<?php
include('../../app/config.php');
include('../../layout/session.php');
include('../../layout/parte1.php');
include('../../app/controller/compras/listado_de_compras.php');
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
          <i class="bi bi-receipt"></i> Listado de Compras
          </h3>
        </div>
        <div class="col-sm-6 mt-2 mt-sm-0 text-end">
          <a href="<?php echo $URL; ?>/view/compras/create.php" class="btn btn-primary">
          <i class="bi bi-cart-plus-fill"></i> Registrar Compra
          </a>
        </div>
      </div>

      <div class="row">
        <div class="col-12">
          <div class="card card-primary card-outline shadow-sm">
            <div class="card-header">
              <h3 class="card-title mb-0 text-primary">
              <i class="bi bi-journal-bookmark-fill"></i> Compras Registradas
              </h3>
               
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table id="tabla_productos" class="table table-bordered table-hover table-striped">
                  <thead class="table-primary text-center">
                    <tr>
                      <th>N°</th>
                      <th>Producto</th>
                      <th>Imagen</th>
                      <th>Proveedor</th>
                      <th>Responsable</th>
                      <th>Precio Compra</th>
                      <th>Cantidad</th>
                      <th>Acciones</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php 
                    $contador = 1;
                    foreach ($compras_datos as $compras_dato) { 
                        $id_producto = $compras_dato['id_compra'];
                      ?>
                      <tr class="text-center">
                        <td><?php echo $contador++; ?></td>
                        <td><?php echo $compras_dato['nombre_producto']; ?></td>
                        <td>
                          <img src="../../public/images/<?php echo $compras_dato['imagen']?>" width="30px">
                        </td>
                        <td><?php echo $compras_dato['proveedor']; ?></td>
                        <td><?php echo $compras_dato['nombre_usuario']; ?></td>
                        <td><?php echo number_format(floatval($compras_dato['precio_total']), 2); ?> Bs</td>
                        <td><?php echo $compras_dato['cantidad']; ?></td>
                        <td>
                          <a href="<?php echo $URL; ?>/view/compras/show.php?id=<?php echo $id_producto; ?>" class="btn btn-primary btn-sm" title="Ver">
                            <i class="bi bi-eye"></i>
                          </a>
                          <a href="<?php echo $URL; ?>/view/compras/update.php?id=<?php echo $id_producto; ?>"class="btn btn-success btn-sm" title="Editar">
                            <i class="bi bi-pencil-square"></i>
                          </a>
                          <a href="<?php echo $URL; ?>/view/compras/delete.php?id=<?php echo $id_producto; ?>" Class="btn btn-danger btn-sm" title="Borrar">
                            <i class="bi bi-trash"></i> 
                          </a>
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
      //dom: 'lrtip',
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
