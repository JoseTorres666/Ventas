<?php
include('../../app/config.php');
include('../../layout/session.php');
include('../../layout/parte1.php');
include('../../app/controller/roles/listado_de_roles.php');

?>
<style>
  thead th {
    text-align: center !important;
  }

  table.dataTable th {
    text-align: center !important;
  }
</style>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">

      <!-- Encabezado de sección -->
      <div class="row mb-3">
        <div class="col-sm-6">
        <h3 class="mb-0 text-primary">
            <i class="nav-icon bi bi-shield-shaded me-2"></i>Listado de Roles
          </h3>
        </div>
        <div class="col-sm-6  mt-2 mt-sm-0">
          <a href="<?php echo $URL; ?>/view/roles/create.php" class="btn btn-primary">
            <i class="bi bi-person-plus-fill me-1"></i> Crear Rol
          </a>
        </div>
      </div>

      <!-- Tabla de roles -->
      <div class="row">
        <div class="col-8">
          <div class="card card-primary card-outline shadow-sm">
            <div class="card-header">
                <h3 class="card-title mb-0 text-primary">
                <i class="bi bi-table me-2"></i>Roles registrados
              </h3>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table id="tabla_roles" class="table table-bordered table-hover table-striped">
                  <thead class="table-primary text-center">
                    <tr class="text-center">
                      <th>N°</th>
                      <th>Rol</th>
                      <th>Acciones</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php 
                    $contador = 1;
                    foreach ($roles_datos as $roles_dato) {
                      $id_rol=$roles_dato['id_rol']; ?>
                      <tr>
                        <td><?php echo $contador++; ?></td>
                        <td><?php echo $roles_dato['rol']; ?></td>
                        <td class="text-center">
                          <div class="btn-group mb-2" role="group" aria-label="Acciones">
                            
                            <a href="update.php?id=<?php echo $id_rol;?>" type="button" class="btn btn-success btn-sm" title="Editar">
                              <i class="bi bi-pencil-square"></i> Editar
                            </a>
                            <a href="delete.php?id=<?php echo $id_rol;?>" type="button" class="btn btn-danger btn-sm" title="Editar">
                              <i class="bi bi-pencil-square"></i> Eliminar
                            </a>
                            
                          </div>
                        </td>
                      </tr>
                    <?php } ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div> <!-- /.card -->
        </div> <!-- /.col -->
      </div> <!-- /.row -->

    </div> <!-- /.container-fluid -->
  </div>
</main>

<script>
  $(document).ready(function() {
    $('#tabla_roles').DataTable({
      pageLength: 5,
      lengthMenu: [[5, 10, 20, -1], [5, 10, 20, 'Todos']],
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
