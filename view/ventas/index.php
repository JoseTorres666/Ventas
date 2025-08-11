<?php
include('../../app/config.php');
include('../../layout/session.php');
include('../../layout/parte1.php');

// Consulta ventas sin cliente
$sql =  "SELECT 
            id_venta,
            nro_venta,
            total_pagado,
            fyh_creacion
        FROM tb_ventas
        WHERE estado = 1
        ORDER BY id_venta DESC";

$query_ventas = $pdo->prepare($sql);
$query_ventas->execute();
$ventas_datos = $query_ventas->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
  thead th, table.dataTable th {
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
            <i class="bi bi-receipt"></i> Listado de Ventas realizadas
          </h3>
        </div>
        <div class="col-sm-6 mt-2 mt-sm-0 text-end">
          <a href="<?= $URL ?>/view/ventas/create.php" class="btn btn-primary">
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
                <table id="tabla_productos" class="table table-bordered table-hover table-striped text-center">
                  <thead class="table-primary">
                    <tr>
                      <th>Nro de venta</th>
                      <th>Monto total</th>
                      <th>Fecha de Venta</th>
                      <th>Acciones</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($ventas_datos as $venta): ?>
                      <tr>
                        <td><?= htmlspecialchars($venta['nro_venta']); ?></td>
                        <td class="text-end"><?= number_format($venta['total_pagado'], 2, '.', ','); ?> Bs</td>
                        <td><?= htmlspecialchars(date('d/m/Y H:i:s', strtotime($venta['fyh_creacion']))); ?></td>
                        <td>
                          <a href="<?= $URL ?>/view/ventas/show.php?id_venta=<?= $venta['id_venta']; ?>" class="btn btn-primary btn-sm" title="Ver">
                            <i class="bi bi-eye"></i> Ver
                          </a>
                          <a href="<?= $URL ?>/view/ventas/delete.php?id_venta=<?= $venta['id_venta']; ?>&nro_venta=<?= $venta['nro_venta']; ?>" class="btn btn-danger btn-sm" title="Eliminar">
                            <i class="bi bi-trash"></i> Eliminar
                          </a>
                          <a href="<?= $URL ?>/view/ventas/factura.php?id_venta=<?= $venta['id_venta']; ?>&nro_venta=<?= $venta['nro_venta']; ?>" class="btn btn-success btn-sm" title="Imprimir" target="_blank">
                            <i class="bi bi-printer-fill"></i> Imprimir
                          </a>
                        </td>
                      </tr>
                    <?php endforeach; ?>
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
      pageLength: 10,
      lengthMenu: [[10, 20, -1], [10, 20, 'Todos']],
      language: {
        url: "https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
      }
    });
  });
</script>

<?php
include('../../layout/mensajes.php'); 
include('../../layout/parte2.php'); 
?>
