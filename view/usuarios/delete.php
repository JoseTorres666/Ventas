<?php
include('../../app/config.php');
include('../../layout/session.php');
include('../../layout/parte1.php');
include('../../app/controller/usuarios/show_usuario.php');
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">

      <!-- Título -->
      <div class="row mb-3">
        <div class="col-sm-6">
          <h3 class="mb-0 text-danger"><i class="bi bi-person-x-fill me-2"></i>Eliminar Usuario</h3>
        </div>
      </div>

      <!-- Card con los datos del usuario -->
      <div class="col-md-8">
        <div class="card card-danger card-outline shadow-sm">
          
          <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0 text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i>Confirmar Eliminación</h3>
            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
              </button>
            </div>
          </div>

          <div class="card-body">
            <form action="<?php echo $URL; ?>/app/controller/usuarios/delete_usuario.php" method="POST">

              <!-- ID oculto para identificar al usuario -->
              <input type="hidden" name="id_usuario" value="<?php echo $id_usuario_get; ?>">

              <div class="mb-3">
                <label for="nombres" class="form-label">Nombre completo</label>
                <input type="text" value="<?php echo $nombres; ?>" class="form-control" id="nombres" name="nombres" readonly>
              </div>

              <div class="mb-3">
                <label for="email" class="form-label">Correo electrónico</label>
                <input type="email" value="<?php echo $email; ?>" class="form-control" id="email" name="email" readonly>
              </div>

              <div class="mb-3">
                <label for="email" class="form-label">Rol del Usuario</label>
                <input type="email" value="<?php echo $rol; ?>" class="form-control" id="email" name="email" readonly>
              </div>

                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-trash3-fill"></i> Confirmar Eliminación
                </button>

              <a href="<?php echo $URL; ?>/view/usuarios" class="btn btn-secondary ms-2">
                <i class="bi bi-arrow-left"></i> Cancelar
              </a>

            </form>
          </div>

        </div>
      </div>

    </div>
  </div>
</main>

<?php
include('../../layout/mensajes.php');
include('../../layout/parte2.php');

