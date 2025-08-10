<?php
include('../../app/config.php');
include('../../layout/session.php');
include('../../layout/parte1.php');
include('../../app/controller/usuarios/update_usuario.php');
include('../../app/controller/roles/listado_de_roles.php');
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">

      <!-- Título -->
      <div class="row mb-3">
        <div class="col-sm-6">
          <h3 class="mb-0 text-success"><i class="bi bi-pencil-fill me-2"></i>Editar Usuario</h3>
        </div>
      </div>

      <!-- Card con los datos del usuario -->
      <div class="col-md-8">
        <div class="card card-success card-outline shadow-sm">
          
          <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0 text-success"><i class="bi bi-person-bounding-box me-2"></i>Formulario de Edición</h3>
            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
              </button>
            </div>
          </div>

          <div class="card-body">
            <form action="<?php echo $URL; ?>/app/controller/usuarios/update.php" method="POST">

              <!-- ID oculto para identificar al usuario -->
              <input type="hidden" name="id_usuario" value="<?php echo $id_usuario_get; ?>">

              <div class="mb-3">
                <label for="nombres" class="form-label">Nombre completo</label>
                <input type="text" value="<?php echo $nombres; ?>" class="form-control" id="nombres" name="nombres" required>
              </div>

              <div class="mb-3">
                <label for="email" class="form-label">Correo electrónico</label>
                <input type="email" value="<?php echo $email; ?>" class="form-control" id="email" name="email" required>
              </div>

              <div class="mb-3">
                <label for="" class="form-label">Rol del Usuario</label>
                <select name="rol" id="" class="form-select" required>
                  <?php foreach($roles_datos as $roles_dato) { 
                    $rol_tabla = $roles_dato['rol'];
                    $id_rol=$roles_dato['id_rol'];
                    ?>
                    <option value="<?php echo $id_rol; ?>" 
                    <?php if($rol_tabla == $rol) {?>
                        selected = "selected"
                      <?php  
                      } 
                      ?>>
                      <?php echo $rol_tabla; ?>
                    </option>
                  <?php } ?>
                </select>
              </div>

              <div class="mb-3">
                <label for="password" class="form-label">Contraseña <i class="bi bi-key"></i></label>
                <input type="password" class="form-control" id="password" name="password_user" placeholder="Nueva contraseña">
              </div>

              <div class="mb-3">
                <label for="password_repeat" class="form-label">Repetir Contraseña <i class="bi bi-key-fill"></i></label>
                <input type="password" class="form-control" id="password_repeat" name="password_repeat" placeholder="Repita la nueva contraseña">
              </div>

              <button type="submit" class="btn btn-success">
                <i class="bi bi-check-circle me-1"></i> Guardar Cambios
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