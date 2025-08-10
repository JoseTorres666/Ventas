<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <title>Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
    <!--libreria sweetalert2-->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Custom Styles -->
    <style>
      body, html {
        height: 100%;
      }

      .login-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
      }

      .login-box {
        max-width: 500px;
        width: 100%;
        padding: 2rem;
        background-color: #ffffff;
        border-radius: 0.75rem;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      }

      .login-image {
        height: 50vh;
        object-fit: cover;
        width: 80%;
      }

      .image-wrapper {
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
      }

      .login-title {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
      }
    </style>
  </head>
  <body class="bg-light">
    <div class="container-fluid">
        <?php
            session_start();
            if(isset($_SESSION['mensaje'])){
                $respuesta = $_SESSION['mensaje'];?>
                <script>
                    Swal.fire({
                        title: "<?php echo $respuesta;?>",
                        text: "",
                        icon: "error"
                });
                </script>
            <?php
            }
        ?>
      <div class="row">
        <!-- Login Form -->
        <div class="col-md-6 d-flex align-items-center justify-content-center login-container">
          <div class="login-box">
            <div class="text-center mb-4">
              <div class="login-title">Nombre del <strong>Taller</strong></div>
              <p class="text-muted">Inicia sesión para comenzar</p>
            </div>
            <form action="../../app/controller/login/ingreso.php" method="post">
              <div class="mb-3 input-group">
                <input type="email" name="email" class="form-control" placeholder="Email" required />
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
              </div>
              <div class="mb-3 input-group">
                <input type="password" name="password_user" class="form-control" placeholder="Contraseña" required />
                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
              </div>
              <div class="d-grid">
                <button type="submit" class="btn btn-primary">Iniciar Sesión</button>
              </div>
            </form>
          </div>
        </div>

        <!-- Image Side -->
        <div class="col-md-6 d-none d-md-block p-0">
          <div class="image-wrapper">
            <img
              src="https://img.freepik.com/foto-gratis/imagen-cosechada-mujer-que-introduce-informacion-tarjeta-llave-telefono-o-ordenador-portatil-mientras-que-hace-compras-linea_1423-68.jpg?t=st=1744474622~exp=1744478222~hmac=10037153593f5405005c3068c699256c78a1a4ca77a2e658181f86896f626f8b&w=996"
              alt="Imagen de login"
              class="login-image"
            />
          </div>
        </div>
      </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
