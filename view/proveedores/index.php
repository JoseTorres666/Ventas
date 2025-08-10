<?php
include('../../app/config.php');
include('../../layout/session.php');
include('../../layout/parte1.php');
include('../../app/controller/proveedores/listado_de_proveedores.php');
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
            <i class="bi bi-people-fill"></i> Listado de Proveedores
          </h3>
        </div>
        <div class="col-sm-6 mt-2 mt-sm-0 text-end">
          <a href="<?php echo $URL; ?>/view/proveedores/create.php" class="btn btn-primary">
            <i class="bi bi-person-plus-fill"></i> Agregar Proveedor
          </a>
        </div>
      </div>

      <div class="row">
        <div class="col-12">
          <div class="card card-primary card-outline shadow-sm">
            <div class="card-header">
              <h3 class="card-title mb-0 text-primary">
                <i class="bi bi-person-lines-fill"></i> Proveedores Registrados
              </h3>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table id="tabla_proveedores" class="table table-bordered table-hover table-striped">
                  <thead class="table-primary text-center">
                    <tr>
                      <th>N°</th>
                      <th>Nombre del Proveedor</th>
                      <th>Celular</th>
                      <th>Empresa</th>
                      <th>Telefono</th>
                      <th>Direccion</th>
                      <th>Acciones</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php 
                    $contador = 1;
                    foreach ($Proveedores_datos as $Proveedores_dato) { 
                        $id_proveedor = $Proveedores_dato['id_proveedor'];
                      ?>
                      <tr class="text-center">
                        <td><?php echo $contador++; ?></td>
                        <td><?php echo $Proveedores_dato['nombre_proveedor']; ?></td>
                        <td><?php echo $Proveedores_dato['celular']; ?></td>
                        <td><?php echo $Proveedores_dato['empresa']; ?></td>
                        <td><?php echo $Proveedores_dato['telefono']; ?></td>
                        <td><?php echo $Proveedores_dato['direccion']; ?></td>
                        <td>
                          
                          <a href="<?php echo $URL; ?>/view/proveedores/update.php?id=<?php echo $id_proveedor; ?>"class="btn btn-success btn-sm" title="Editar">
                            <i class="bi bi-pencil-square"></i>  Editar
                          </a>
                          <a href="<?php echo $URL; ?>/view/proveedores/delete.php?id=<?php echo $id_proveedor; ?>" Class="btn btn-danger btn-sm" title="Borrar">
                            <i class="bi bi-trash"></i>  Eliminar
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
