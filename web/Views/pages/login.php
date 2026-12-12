<!DOCTYPE html>
<html lang="es">
<!-- [Head] start -->

<head>
  <base href="/Views/pages/">
  <title>Iniciar sesión | Produccion</title>
  <!-- [Meta] -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="description" content="Mantis is made using Bootstrap 5 design framework. Download the free admin template & use it for your project.">
  <meta name="keywords" content="Mantis, Dashboard UI Kit, Bootstrap 5, Admin Template, Admin Dashboard, CRM, CMS, Bootstrap Admin Template">
  <meta name="author" content="CodedThemes">

  <!-- [Favicon] icon -->
  <link rel="icon" href="../assets/images/favicon.svg" type="image/x-icon"> <!-- [Google Font] Family -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" id="main-font-link">
<!-- [Tabler Icons] https://tablericons.com -->
<link rel="stylesheet" href="../assets/fonts/tabler-icons.min.css" >
<!-- [Feather Icons] https://feathericons.com -->
<link rel="stylesheet" href="../assets/fonts/feather.css" >
<!-- [Font Awesome Icons] https://fontawesome.com/icons -->
<link rel="stylesheet" href="../assets/fonts/fontawesome.css" >
<!-- [Material Icons] https://fonts.google.com/icons -->
<link rel="stylesheet" href="../assets/fonts/material.css" >
<!-- [Template CSS Files] -->
<link rel="stylesheet" href="../assets/css/style.css" id="main-style-link" >
<link rel="stylesheet" href="../assets/css/style-preset.css" >

</head>
<!-- [Head] end -->
<!-- [Body] Start -->

<body>
  <!-- [ Pre-loader ] start -->
  <div class="loader-bg">
    <div class="loader-track">
      <div class="loader-fill"></div>
    </div>
  </div>
  <!-- [ Pre-loader ] End -->

  <div class="auth-main">
    <div class="auth-wrapper v3">
      <div class="auth-form">
        <div class="auth-header">
          <!-- <a href="#"><img src="../assets/images/Logo.png" alt="img"width="100" ></a> -->
        </div>
        <div class="card my-5">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-end mb-4">
              <h3 class="mb-0"><b>Login</b></h3>
              <!-- <a href="#" class="link-primary">Don't have an account?</a> -->
            </div>
            <form id="login-form" novalidate>
            <div class="form-group mb-3">
              <label class="form-label" for="usuario">Usuario</label>
              <input id="usuario" name="usuario" type="text" class="form-control" placeholder="Usuario" autocomplete="username" required>
            </div>
            <div class="form-group mb-3">
              <label class="form-label" for="password">Contraseña</label>
              <input id="password" name="password" type="password" class="form-control" placeholder="Contraseña" autocomplete="current-password" required>
            </div>
            <div class="d-flex mt-1 justify-content-between">
              <div class="form-check">
               <!-- <input class="form-check-input input-primary" type="checkbox" id="customCheckc1" checked="">
                 <label class="form-check-label text-muted" for="customCheckc1">Keep me sign in</label>-->
              </div>
              <!-- <h5 class="text-secondary f-w-400">Forgot Password?</h5> -->
            </div>
            <div class="d-grid mt-4">
              <button id="login-button" type="submit" class="btn btn-primary">Iniciar sesión</button>
            </div>
            <div id="login-error" class="alert alert-danger mt-3 d-none" role="alert"></div>
            </form>
            
          </div>
        </div>
        <div class="auth-footer row">
        </div>
      </div>
    </div>
  </div>
  <!-- [ Main Content ] end -->
  <!-- Required Js -->
  <script src="../assets/js/plugins/popper.min.js"></script>
  <script src="../assets/js/plugins/simplebar.min.js"></script>
  <script src="../assets/js/plugins/bootstrap.min.js"></script>
  <script src="../assets/js/fonts/custom-font.js"></script>
  <script src="../assets/js/pcoded.js"></script>
  <script src="../assets/js/plugins/feather.min.js"></script>

  
  
  
  
  <script>layout_change('light');</script>
  
  
  
  
  <script>change_box_container('false');</script>
  
  
  
  <script>layout_rtl_change('false');</script>
  
  
  <script>preset_change("preset-1");</script>
  
  
  <script>font_change("Public-Sans");</script>
  <script>
    const loginForm = document.getElementById('login-form');
    const loginButton = document.getElementById('login-button');
    const loginError = document.getElementById('login-error');

    const getVarFromUser = (usuario, aliases) => {
      if (!usuario || typeof usuario !== 'object') {
        return undefined;
      }

      const direct = aliases.find((alias) => usuario[alias] !== undefined && usuario[alias] !== null && usuario[alias] !== '');
      if (direct) {
        return usuario[direct];
      }

      const normalizedKeys = Object.keys(usuario).reduce((acc, key) => {
        acc[key.toLowerCase()] = usuario[key];
        return acc;
      }, {});

      const normalizedAlias = aliases.find((alias) => {
        const key = alias.toLowerCase();
        return normalizedKeys[key] !== undefined && normalizedKeys[key] !== null && normalizedKeys[key] !== '';
      });

      return normalizedAlias ? normalizedKeys[normalizedAlias.toLowerCase()] : undefined;
    };

     const saveUserDataInLocalStorage = (usuario) => {
      if (!usuario || typeof usuario !== 'object') {
        return;
      }

      const idEmpleado = getVarFromUser(usuario, ['idEmpleado', 'id_empleado', 'idempleado']);
      const fechaF1 = getVarFromUser(usuario, ['Fecha_F1', 'fecha_f1', 'fechaF1', 'fechaInicial', 'fecha_inicial', 'fechainicial']);
      const fechaF2 = getVarFromUser(usuario, ['Fecha_F2', 'fecha_f2', 'fechaF2', 'fechaFinal', 'fecha_final', 'fechafinal']);
      const userRole = getVarFromUser(usuario, ['rol', 'role', 'rolUsuario']);

      if (idEmpleado !== undefined) {
        localStorage.setItem('idEmpleado', String(idEmpleado));
      }
      if (userRole !== undefined) {
        localStorage.setItem('rol', String(userRole));
      }
      if (fechaF1 !== undefined) {
        localStorage.setItem('Fecha_F1', String(fechaF1));
      }
      if (fechaF2 !== undefined) {
        localStorage.setItem('Fecha_F2', String(fechaF2));
      }
    };

    loginForm.addEventListener('submit', async (event) => {
      event.preventDefault();
      loginError.classList.add('d-none');
      loginButton.disabled = true;
      loginButton.textContent = 'Validando...';

      try {
        const response = await fetch('/Produccion/api/auth/login', {
          method: 'POST',
          credentials: 'include',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            usuario: document.getElementById('usuario').value.trim(),
            password: document.getElementById('password').value
          })
        });
        const result = await response.json();

        if (!response.ok || !result.success) {
          throw new Error(result.message || 'No fue posible iniciar sesión.');
        }

        const usuario = result.usuario || result;
        saveUserDataInLocalStorage(usuario);

        const redirectAfterLoginKey = 'produccion.redirectAfterLogin';
        const redirectAfterLogin = sessionStorage.getItem(redirectAfterLoginKey);
        sessionStorage.removeItem(redirectAfterLoginKey);

        if (
          redirectAfterLogin
          && (
            redirectAfterLogin.startsWith('/dashboard')
            || redirectAfterLogin.startsWith('/Produccion/dashboard')
          )
          && !redirectAfterLogin.startsWith('//')
        ) {
          window.location.replace(redirectAfterLogin);
        } else {
          window.location.replace('/Produccion/dashboard');
        }
      } catch (error) {
        loginError.textContent = error instanceof Error
          ? error.message
          : 'No fue posible conectar con el servicio de autenticación.';
        loginError.classList.remove('d-none');
        loginButton.disabled = false;
        loginButton.textContent = 'Iniciar sesión';
      }
    });
  </script>
  
    
 
</body>
<!-- [Body] end -->

</html>