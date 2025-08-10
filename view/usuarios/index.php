<?php
include('../../app/config.php');
include('../../layout/session.php');
include('../../layout/parte1.php');
include('../../app/controller/usuarios/listado_de_usuarios.php');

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
          <h3 class="mb-0 text-primary"><i class="bi bi-people-fill me-2"></i>Listado de Usuarios</h3>
        </div>
        <div class="col-sm-6 text-sm-end mt-2 mt-sm-0">
          <a href="<?php echo $URL; ?>/view/usuarios/create.php" class="btn btn-primary">
            <i class="bi bi-person-plus-fill me-1"></i> Crear Usuario
          </a>
        </div>
      </div>

      <!-- Tabla de usuarios -->
      <div class="row">
        <div class="col-12">
          <div class="card card-primary card-outline shadow-sm">
            <div class="card-header">
              <h3 class="card-title mb-0 text-primary"><i class="bi bi-table me-2"></i>Usuarios registrados</h3>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table id="tabla_usuarios" class="table table-bordered table-hover table-striped">
                  <thead class="table-primary text-center">
                    <tr class="text-center">
                      <th>N°</th>
                      <th>Nombre Completo</th>
                      <th>Email</th>
                      <th>Roles</th>
                      <th>Acciones</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php 
                    $contador = 1;
                    foreach ($usuarios_datos as $usuarios_dato) {
                      $id_usuario=$usuarios_dato['id_usuario']; ?>
                      <tr>
                        <td><?php echo $contador++; ?></td>
                        <td><?php echo $usuarios_dato['nombres']; ?></td>
                        <td><?php echo $usuarios_dato['email']; ?></td>
                        <td><?php echo $usuarios_dato['rol']; ?></td>
                        <td class="text-center">
                          <div class="btn-group mb-2" role="group" aria-label="Acciones">
                            <a href="show.php?id=<?php echo $id_usuario;?>" type="button" class="btn btn-primary btn-sm" title="Ver">
                              <i class="bi bi-eye"></i> Ver
                            </a>
                            <a href="update.php?id=<?php echo $id_usuario;?>" type="button" class="btn btn-success btn-sm" title="Editar">
                              <i class="bi bi-pencil-square"></i> Editar
                            </a>
                            <a href="delete.php?id=<?php echo $id_usuario;?>" type="button" class="btn btn-danger btn-sm" title="Borrar">
                              <i class="bi bi-trash"></i> Borrar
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
    $('#tabla_usuarios').DataTable({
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
