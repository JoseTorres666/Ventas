<?php
include('../../app/config.php');
include('../../layout/session.php');
include('../../layout/parte1.php');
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
<?php

// Prepara la consulta SQL
$sql =  "SELECT 
            v.id_venta,
            v.nro_venta AS nro_venta_ventas,  -- << ESTE es el que usarás
            v.total_pagado,
            c.nombre AS nombre_cliente,
            c.ci_nit,
            c.celular
        FROM tb_ventas v
        INNER JOIN tb_cliente c ON v.id_cliente = c.id_cliente
        WHERE v.estado = 1
        ORDER BY v.id_venta DESC";



// Prepara y ejecuta
$query_ventas = $pdo->prepare($sql);
$query_ventas->execute();
$ventas_datos = $query_ventas->fetchAll(PDO::FETCH_ASSOC);
?>
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">

      <div class="row mb-3">
        <div class="col-sm-6">
          <h3 class="mb-0 text-primary">
          <i class="bi bi-receipt"></i> Listado de Ventas realizadas
          </h3>
        </div>
        <div class="col-sm-6 mt-2 mt-sm-0 text-end">
          <a href="<?php echo $URL; ?>/view/ventas/create.php" class="btn btn-primary">
          <i class="bi bi-cart-plus-fill"></i> Registrar venta
          </a>
        </div>
      </div>

      <div class="row">
        <div class="col-12">
          <div class="card card-primary card-outline shadow-sm">
            <div class="card-header">
              <h3 class="card-title mb-0 text-primary">
              <i class="bi bi-journal-bookmark-fill"></i> Ventas Registradas
              </h3>
               
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table id="tabla_productos" class="table table-bordered table-hover table-striped">
                  <thead class="table-primary text-center">
                    <tr>
                      <th>Nro de venta</th>
                      <th>Cliente</th>
                      <th>Monto total</th>
                      <th>Acciones</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php 
                    $contador = 1;
                    foreach ($ventas_datos as $ventas_dato) { 
                        $id_venta  = $ventas_dato['id_venta'];
                        $nro_venta = $ventas_dato['nro_venta_ventas'];
                      ?>
                      <tr class="text-center">
                        <td><?php echo $ventas_dato['nro_venta_ventas']; ?></td>
                        <td><?php echo $ventas_dato['nombre_cliente']; ?></td>
                        <td class="text-end"><?= number_format($ventas_dato['total_pagado'], 2, '.', ','); ?> Bs</td>
                        <td>
                          <a href="<?php echo $URL; ?>/view/ventas/show.php?id_venta=<?php echo $id_venta; ?>" class="btn btn-primary btn-sm" title="Ver">
                            <i class="bi bi-eye"></i> Ver
                          </a>
                          <a href="<?php echo $URL; ?>/view/ventas/delete.php?id_venta=<?php echo $id_venta; ?>&nro_venta=<?php echo $nro_venta; ?>" Class="btn btn-danger btn-sm" title="Borrar">
                            <i class="bi bi-trash"></i> Eliminar
                          </a>
                          <a href="<?php echo $URL; ?>/view/ventas/factura.php?id_venta=<?php echo $id_venta; ?>&nro_venta=<?php echo $nro_venta; ?>" class="btn btn-success btn-sm" title="imprimir" target="_blank">
                              <i class="bi bi-printer-fill"></i> Imprimir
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
