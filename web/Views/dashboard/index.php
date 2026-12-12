<!DOCTYPE html>
<html lang="es" translate="no">
<!-- [Head] start -->

<head>
  <base href="/Views/dashboard/">
  <title>Dashboard | Produccion</title>
  <!-- [Meta] -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="description" content="Panel de producción y gestión de horas.">
  <meta name="keywords" content="Producción, horas hombre, horas máquina, personal, proyectos, labores">
  <meta name="google" content="notranslate">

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
<link rel="stylesheet" href="../assets/css/plugins/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="../assets/css/plugins/buttons.bootstrap5.min.css">
<link rel="stylesheet" href="../assets/css/plugins/responsive.bootstrap5.min.css">
<link rel="stylesheet" href="../assets/css/plugins/datepicker-bs5.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="../assets/js/plugins/popper.min.js"></script>
<script src="../assets/js/plugins/bootstrap.min.js"></script>
<script src="../assets/js/plugins/jquery.dataTables.min.js"></script>
<script src="../assets/js/plugins/dataTables.bootstrap5.min.js"></script>
<script src="../assets/js/plugins/dataTables.buttons.min.js"></script>
<script src="../assets/js/plugins/buttons.bootstrap5.min.js"></script>
<script src="../assets/js/plugins/jszip.min.js"></script>
<script src="../assets/js/plugins/pdfmake.min.js"></script>
<script src="../assets/js/plugins/vfs_fonts.js"></script>
<script src="../assets/js/plugins/buttons.html5.min.js"></script>
<script src="../assets/js/plugins/buttons.print.min.js"></script>
<script src="../assets/js/plugins/dataTables.responsive.min.js"></script>
<script src="../assets/js/plugins/responsive.bootstrap5.min.js"></script>
<script src="../assets/js/plugins/datepicker-full.min.js"></script>
<script src="../assets/js/plugins/sweetalert2.all.min.js"></script>
<script>
  const showSweetAlert = (options) => {
    const onOpen = options.didOpen;
    return Swal.fire(Object.assign({}, options, {
      target: document.body,
      didOpen: (popup) => {
        const container = popup.closest('.swal2-container');
        if (container) {
          if (container.parentElement !== document.body) {
            document.body.appendChild(container);
          }
          container.style.setProperty('position', 'fixed', 'important');
          container.style.setProperty('z-index', '20000', 'important');
        }
        if (typeof onOpen === 'function') onOpen(popup);
      }
    }));
  };

  window.AppAlert = {
    error(message) {
      return showSweetAlert({
        icon: 'error',
        title: 'Error',
        text: message || 'La operación no pudo completarse.'
      });
    },
    success(message) {
      return showSweetAlert({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: message,
        showConfirmButton: false,
        timer: 2500,
        timerProgressBar: true
      });
    },
    confirm(message) {
      return showSweetAlert({
        icon: 'warning',
        title: '¿Estás seguro?',
        text: message,
        showCancelButton: true,
        buttonsStyling: false,
        customClass: {
          cancelButton: 'btn btn-danger me-2 app-alert-cancel',
          confirmButton: 'btn btn-success app-alert-confirm'
        },
        confirmButtonText: 'Sí, continuar',
        cancelButtonText: 'Cancelar',
        reverseButtons: true
      }).then((result) => result.isConfirmed);
    }
  };
</script>
<style>
  .swal2-container {
    z-index: 20000 !important;
  }

  .swal2-actions .app-alert-cancel {
    background-color: #e53935 !important;
    border-color: #e53935 !important;
  }

  .swal2-actions .app-alert-cancel:hover,
  .swal2-actions .app-alert-cancel:focus {
    background-color: #d32f2f !important;
    border-color: #d32f2f !important;
  }

  .swal2-actions .app-alert-confirm {
    background-color: #43a047 !important;
    border-color: #43a047 !important;
  }

  .swal2-actions .app-alert-confirm:hover,
  .swal2-actions .app-alert-confirm:focus {
    background-color: #388e3c !important;
    border-color: #388e3c !important;
  }

  .pc-footer {
    position: fixed;
    right: 0;
    bottom: 0;
    left: 260px;
    z-index: 1030;
    margin: 0;
    padding: 12px 0;
    background: var(--bs-body-bg, #fff);
    border-top: 1px solid var(--bs-border-color, #e9ecef);
    box-shadow: 0 -2px 8px rgba(0, 0, 0, 0.05);
  }

  .pc-container {
    padding-bottom: 70px;
  }

  .pc-sidebar .m-header .logo-lg {
    display: block;
    width: auto;
    max-width: 190px;
    height: 48px;
    object-fit: contain;
    margin: 0 auto;
  }

  .pc-header .header-user-profile {
    min-width: 0;
  }

  .pc-header .header-user-profile > .pc-head-link {
    max-width: 100%;
    min-width: 0;
  }

  .pc-header .header-user-profile > .pc-head-link > span {
    display: block;
    max-width: clamp(8rem, 22vw, 22rem);
    min-width: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  .pc-header .dropdown-user-profile .dropdown-header {
    white-space: normal;
  }

  .pc-header .dropdown-user-profile .dropdown-header > .d-flex {
    align-items: center;
    min-width: 0;
  }

  .pc-header .dropdown-user-profile .dropdown-header .flex-grow-1 {
    flex: 1 1 0%;
    min-width: 0;
    width: 0;
    overflow-wrap: anywhere;
  }

  .pc-header .dropdown-user-profile .dropdown-header .flex-grow-1 h6,
  .pc-header .dropdown-user-profile .dropdown-header .flex-grow-1 span {
    white-space: normal;
    overflow-wrap: anywhere;
  }

  .pc-header .dropdown-user-profile .dropdown-header .profile-logout {
    flex: 0 0 34px;
    width: 34px;
    height: 34px;
    margin-left: 8px;
  }

  @media (max-width: 1024px) {
    .pc-footer {
      left: 0;
    }
  }

  body.auth-pending,
  body.auth-ready {
    visibility: visible;
  }

  body.auth-pending .header-user-profile {
    visibility: hidden;
  }

  body.auth-pending:not(.menu-ready) .pc-sidebar {
    visibility: hidden;
  }

  .loader-bg {
    display: none !important;
  }

  .dt-buttons .buttons-excel.btn-success {
    color: #fff !important;
    background-color: #198754 !important;
    border-color: #198754 !important;
  }

  .dt-buttons .buttons-excel.btn-success:hover,
  .dt-buttons .buttons-excel.btn-success:focus {
    color: #fff !important;
    background-color: #157347 !important;
    border-color: #146c43 !important;
  }

  @media (max-width: 575.98px) {
    .pc-header .header-user-profile > .pc-head-link {
      width: auto;
    }

    .pc-header .header-user-profile > .pc-head-link .user-avtar {
      margin-right: 8px;
    }

    .pc-header .header-user-profile > .pc-head-link > span {
      display: block;
      max-width: min(42vw, 220px);
    }

    .pc-header .header-user-profile .dropdown-user-profile {
      left: 15px !important;
      right: 15px !important;
      width: auto;
      min-width: 0;
      max-width: none;
    }
  }

</style>

</head>
<!-- [Head] end -->
<!-- [Body] Start -->

<body class="auth-pending" data-pc-preset="preset-1" data-pc-direction="ltr" data-pc-theme="light">
<script>
  (() => {
    const idleLimitMs = 60 * 60 * 1000;
    const sessionRefreshIntervalMs = 10 * 60 * 1000;
    const sessionRefreshRetryMs = 60 * 1000;
    let idleTimer;
    let signingOut = false;
    let refreshingSession = false;
    let refreshTimer;
    let nextRefreshAt = 0;

    const redirectAfterLoginKey = 'produccion.redirectAfterLogin';
    const saveCurrentLocationForLogin = () => {
      sessionStorage.setItem(
        redirectAfterLoginKey,
        `${window.location.pathname}${window.location.search}${window.location.hash}`
      );
    };

    const resetIdleTimer = () => {
      if (signingOut) return;
      window.clearTimeout(idleTimer);
      idleTimer = window.setTimeout(async () => {
        if (signingOut) return;
        signingOut = true;
        saveCurrentLocationForLogin();

        try {
          await fetch('/Produccion/api/auth/logout', {
            method: 'POST',
            credentials: 'include'
          });
        } finally {
          window.location.replace('/Produccion/login');
        }
      }, idleLimitMs);
    };

    const scheduleSessionRefresh = (delayMs) => {
      window.clearTimeout(refreshTimer);
      nextRefreshAt = Date.now() + delayMs;
      refreshTimer = window.setTimeout(refreshSession, delayMs);
    };

    const refreshSession = async () => {
      if (signingOut || refreshingSession || document.visibilityState !== 'visible') return;

      refreshingSession = true;
      try {
        const response = await fetch('/Produccion/api/auth/refresh', {
          method: 'POST',
          credentials: 'include',
          headers: { Accept: 'application/json' }
        });
        if (response.status === 401) {
          signingOut = true;
          saveCurrentLocationForLogin();
          window.location.replace('/Produccion/login');
          return;
        }
        if (!response.ok) {
          console.warn('No fue posible renovar la sesión.', response.status);
          scheduleSessionRefresh(sessionRefreshRetryMs);
          return;
        }
        scheduleSessionRefresh(sessionRefreshIntervalMs);
      } catch (error) {
        console.warn('No fue posible renovar la sesión.', error);
        scheduleSessionRefresh(sessionRefreshRetryMs);
      } finally {
        refreshingSession = false;
      }
    };

    ['mousemove', 'mousedown', 'keydown', 'scroll', 'touchstart', 'click'].forEach((eventName) => {
      window.addEventListener(eventName, resetIdleTimer, { passive: true });
    });
    resetIdleTimer();
    document.addEventListener('visibilitychange', () => {
      if (document.visibilityState === 'visible' && Date.now() >= nextRefreshAt) {
        window.clearTimeout(refreshTimer);
        refreshSession();
      }
    });
    refreshSession();
  })();

  
  /*
   * Filtro global de fechas.
   * Los módulos que lo necesitan leen el rango desde localStorage y filtran
   * sus registros después de consultar sus respectivos endpoints.
   */
  window.produccionDateFilter = {
    getRange() {
      return {
        start: localStorage.getItem('Fecha_F1') || '',
        end: localStorage.getItem('Fecha_F2') || ''
      };
    },
    apply(rows) {
      const { start, end } = this.getRange();
      if ((!start && !end) || !Array.isArray(rows)) return rows;

      return rows.filter((row) => {
        const lastUpdateKey = Object.keys(row || {}).find((key) =>
          key.toLowerCase().replace(/[^a-z0-9]/g, '') === 'ultimaactualizacion'
        );
        if (!lastUpdateKey || row[lastUpdateKey] === null || row[lastUpdateKey] === '') {
          return false;
        }

        const lastUpdateDate = String(row[lastUpdateKey]).replace('T', ' ').slice(0, 10);
        if (!/^\d{4}-\d{2}-\d{2}$/.test(lastUpdateDate)) return false;

        return (!start || lastUpdateDate >= start) && (!end || lastUpdateDate <= end);
      });
    }
  };

  window.applyProductionMenuRole = (role) => {
    const normalizedRole = String(role || '').trim();
    const isProjectsRole = normalizedRole === 'Proyectos';
    document.body.dataset.userRole = normalizedRole;
    document.querySelectorAll('[data-roles]').forEach((item) => {
      const allowedRoles = item.dataset.roles.split(',').map((value) => value.trim());
      const isAllowed = allowedRoles.includes('*')
        ? !isProjectsRole || item.dataset.projectsAllowed === 'true'
        : allowedRoles.includes(normalizedRole);
      item.hidden = !isAllowed;
    });
    document.body.classList.add('menu-ready');
  };

  // Valida la sesión y prepara la identidad, permisos y navegación del usuario.
  window.produccionAuthReady = (async () => {
    try {
      const apiBase = '/Produccion/api';
      const response = await fetch(`${apiBase}/auth/me`, {
        credentials: 'include'
      });
      if (!response.ok) {
        window.location.replace('/Produccion/login');
        return;
      }
      const result = await response.json();
      const usuario = result.usuario || result;

      const getVarFromUser = (data, aliases) => {
        if (!data || typeof data !== 'object') {
          return undefined;
        }

        const direct = aliases.find((alias) => data[alias] !== undefined && data[alias] !== null && data[alias] !== '');
        if (direct) {
          return data[direct];
        }

        const normalizedKeys = Object.keys(data).reduce((acc, key) => {
          acc[key.toLowerCase()] = data[key];
          return acc;
        }, {});

        const match = aliases.find((alias) => {
          const key = alias.toLowerCase();
          return normalizedKeys[key] !== undefined && normalizedKeys[key] !== null && normalizedKeys[key] !== '';
        });

        return match ? normalizedKeys[match.toLowerCase()] : undefined;
      };

      const saveUserDataInLocalStorage = (data) => {
        if (!data || typeof data !== 'object') {
          return;
        }

        const idUsuario = getVarFromUser(data, ['idUsuario', 'id_usuario', 'IdUsuario']);
        const username = getVarFromUser(data, ['Usuario', 'usuario', 'username']);
        const idEmpleado = getVarFromUser(data, ['idEmpleado', 'id_empleado', 'idempleado']);
        const userRole = getVarFromUser(data, ['rol', 'role', 'rolUsuario']);
        const fechaF1 = getVarFromUser(data, ['Fecha_F1', 'fecha_f1', 'fechaF1', 'fechaInicial', 'fecha_inicial', 'fechainicial']);
        const fechaF2 = getVarFromUser(data, ['Fecha_F2', 'fecha_f2', 'fechaF2', 'fechaFinal', 'fecha_final', 'fechafinal']);
        const imagen = getVarFromUser(data, ['Imagen', 'imagen', 'image', 'foto', 'avatar']);

        if (idUsuario !== undefined) {
          localStorage.setItem('idUsuario', String(idUsuario));
        }
        if (username !== undefined) {
          localStorage.setItem('Usuario', String(username));
        }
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
        if (imagen !== undefined) {
          localStorage.setItem('Imagen', String(imagen));
        }
      };

      saveUserDataInLocalStorage(usuario);

      const userName = String(getVarFromUser(result.usuario || result, [
        'nombre',
        'nombres',
        'name',
        'nombreUsuario',
        'usuario',
        'userName'
      ]) || '').trim() || 'Usuario';
      localStorage.setItem('nombreUsuario', userName);
      const role = getVarFromUser(result.usuario || result, ['rol', 'role', 'rolUsuario']) || '';
      const rawUserImage = getVarFromUser(result.usuario || result, ['Imagen', 'imagen', 'image', 'foto', 'avatar']) || '';
      if (!rawUserImage) {
        localStorage.removeItem('Imagen');
      }
      const userImage = rawUserImage && !/^data:image\//i.test(String(rawUserImage)) && !/^(https?:|\/|\.\/)/i.test(String(rawUserImage))
        ? `data:image/jpeg;base64,${rawUserImage}`
        : rawUserImage;
      const normalizedRole = String(role).trim();
      window.applyProductionMenuRole(normalizedRole);
      const isProjectsRole = normalizedRole === 'Proyectos';
      const page = new URLSearchParams(window.location.search).get('page') || 'dashboard';
      const projectsAllowedPages = [
        'dashboard',
        'horas-inspector',
        'horas-inspector-reporte',
        'horas-hombre-proyecto',
        'reportes-horas-mes',
        'reporte-horas-sap',
        'reportes-novedades',
        'novedades-calendario',
        'dashboard-novedades',
        'alertas-diarias',
        'proyectos',
        'actividades-inspector',
      ];
      const pageRoles = {
        'horas-hombre': ['Desarrollo', 'Administrador', 'Supervisor', 'Jefe de Producción', 'Gerencia'],
        'horas-inspector': ['Desarrollo', 'Administrador', 'Jefe de Producción', 'Calidad', 'Gerencia', 'SSTA', 'Proyectos'],
        'inspectores': ['Desarrollo', 'Administrador', 'Gerencia'],
        'horas-inspector-reporte': ['Desarrollo', 'Administrador', 'Jefe de Producción', 'Calidad', 'Gerencia', 'TalentoHumano', 'SSTA', 'Proyectos'],
        'horas-hombre-proyecto': ['Desarrollo', 'Administrador', 'Supervisor', 'Jefe de Producción', 'Gerencia', 'SSTA'],
        'reportes-horas-mes': ['Desarrollo', 'Administrador', 'Supervisor', 'Jefe de Producción', 'Gerencia', 'TalentoHumano', 'SSTA'],
        'reporte-horas-sap': ['Desarrollo', 'Administrador', 'Supervisor', 'Jefe de Producción', 'Gerencia', 'TalentoHumano', 'SSTA'],
        'novedades': ['Desarrollo', 'Administrador', 'Supervisor', 'Jefe de Producción', 'Gerencia', 'TalentoHumano','SSTA'],
        'novedades-registro': ['Desarrollo', 'Administrador', 'Supervisor', 'Jefe de Producción', 'Gerencia' ,'TalentoHumano','SSTA'],
        'novedades-calendario': ['Desarrollo', 'Administrador', 'TalentoHumano', 'SSTA', 'Supervisor', 'Proyectos'],
        'horarios': ['Desarrollo', 'Administrador', 'Gerencia'],
        festivos: ['Desarrollo', 'Administrador', 'Gerencia'],
        'reportes-novedades': ['Desarrollo', 'Administrador', 'Supervisor', 'Jefe de Producción', 'Gerencia', 'TalentoHumano', 'SSTA'],
        'dashboard-novedades': ['Desarrollo', 'Administrador', 'Supervisor', 'Jefe de Producción', 'Gerencia', 'TalentoHumano', 'SSTA'],
        'alertas-diarias': ['Desarrollo', 'Administrador', 'Gerencia', 'TalentoHumano', 'SSTA'],
        'horas-maquina': ['*'],
        personal: ['Desarrollo', 'Administrador', 'Supervisor', 'Jefe de Producción', 'Gerencia', 'TalentoHumano','SSTA'],
        maquinas: ['Desarrollo', 'Administrador', 'Supervisor', 'Jefe de Producción', 'Gerencia'],
        proyectos: ['Desarrollo', 'Administrador', 'Supervisor', 'Jefe de Producción', 'Gerencia','SSTA'],
        labores: ['Desarrollo', 'Administrador', 'Supervisor', 'Jefe de Producción', 'Gerencia','SSTA'],
        actividades: ['Desarrollo', 'Administrador', 'Supervisor', 'Jefe de Producción', 'Gerencia', 'TalentoHumano','SSTA'],
        'actividades-inspector': ['Desarrollo', 'Administrador', 'Supervisor', 'Jefe de Producción', 'Gerencia', 'TalentoHumano', 'SSTA', 'Calidad', 'Proyectos'],
        usuarios: ['Desarrollo', 'Administrador'],
        cargos: ['Desarrollo', 'Administrador', 'Supervisor', 'Jefe de Producción', 'Gerencia', 'TalentoHumano']
      };
      const talentoHumanoPages = [
        'reportes-horas-mes',
        'horas-inspector-reporte',
        'reporte-horas-sap',
        'reportes-novedades',
        'novedades-calendario',
        'dashboard-novedades',
        'alertas-diarias',
        'personal',
        'actividades',
        'actividades-inspector',
        'novedades',
        'cargos',
        'dashboard'
      ];
      const canAccessPage = isProjectsRole
        ? projectsAllowedPages.includes(page)
        : normalizedRole === 'TalentoHumano'
          ? talentoHumanoPages.includes(page)
        : !pageRoles[page] || pageRoles[page].includes('*') || pageRoles[page].includes(normalizedRole);
      if (!canAccessPage) {
        document.querySelector('.pc-content').innerHTML = `
          <section class="card"><div class="card-body text-center py-5">
            <h1 class="h3">Acceso denegado</h1>
            <p class="text-muted mb-0">Tu rol no tiene permisos para este módulo.</p>
          </div></section>`;
      }
      document.querySelectorAll('.header-user-profile h6, .header-user-profile > a span').forEach((element) => {
        element.textContent = userName;
      });
      const profileImageIdentity = getVarFromUser(usuario, ['idEmpleado', 'id_empleado', 'IdEmpleado']);
      const savedProfileImage = profileImageIdentity
        ? localStorage.getItem(`ImagenUsuario:${profileImageIdentity}`)
        : '';
      const defaultProfileImage = '/Produccion/uploads/perfiles/Default.jpg';
      let serverProfileImage = '';
      const employeeId = profileImageIdentity || localStorage.getItem('idEmpleado');
      if (employeeId) {
        try {
          const imageResponse = await fetch(`${apiBase}/profile-image?idEmpleado=${encodeURIComponent(employeeId)}`, {
            credentials: 'include',
            headers: { Accept: 'application/json' }
          });
          const imageResult = await imageResponse.json().catch(() => ({}));
          if (!imageResponse.ok || imageResult.success === false) {
            throw new Error(imageResult.message || 'No fue posible consultar la imagen de perfil.');
          }
          serverProfileImage = imageResult.imagen || '';
        } catch (error) {
          console.error('No fue posible consultar la imagen de perfil almacenada.', error);
        }
      }
      const profileImage = serverProfileImage || savedProfileImage || userImage || defaultProfileImage;
      const profileImageUrl = /^data:image\//i.test(String(profileImage))
        ? profileImage
        : `${profileImage}${String(profileImage).includes('?') ? '&' : '?'}v=${Date.now()}`;
      document.querySelectorAll('.header-user-profile .user-avtar').forEach((image) => {
        image.onerror = () => {
          if (image.getAttribute('src') !== defaultProfileImage) {
            image.src = defaultProfileImage;
          }
        };
        image.src = profileImageUrl;
      });
      document.querySelectorAll('.header-user-profile .dropdown-header span').forEach((element) => {
        element.textContent = normalizedRole || 'Usuario';
      });
      document.body.classList.remove('auth-pending');
      document.body.classList.add('auth-ready');
      return true;
    } catch (error) {
      window.location.replace('/Produccion/login');
      return false;
    }
  })();
</script>
  <!-- [ Pre-loader ] start -->
<div class="loader-bg">
  <div class="loader-track">
    <div class="loader-fill"></div>
  </div>
</div>
<!-- [ Pre-loader ] End -->
 <!-- [ Sidebar Menu ] start -->
<nav class="pc-sidebar">
  <div class="navbar-wrapper">
    <div class="m-header">
      <a href="/Produccion/dashboard" class="b-brand text-primary">
        <!-- ========   Change your logo from here   ============ -->
        <img src="../assets/images/Logo.PNG" class="img-fluid logo-lg" alt="Logo de Producción">
      </a>
    </div>
    <div class="navbar-content">
      <ul class="pc-navbar">
        <li class="pc-item" data-roles="Desarrollo,Administrador,Supervisor,Jefe de Producción,Calidad,Gerencia,Proyectos,TalentoHumano,Usuario,Reportes,SSTA">
          <a href="/Produccion/dashboard" class="pc-link">
            <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
            <span class="pc-mtext">Producción</span>
          </a>
        </li>

        <li class="pc-item pc-caption" data-roles="Desarrollo,Administrador,Supervisor,Jefe de Producción,Calidad,Gerencia,Proyectos,TalentoHumano,SSTA">
          <label>Registro de Horas</label>
          <i class="ti ti-dashboard"></i>
        </li>
        <li class="pc-item" data-roles="Desarrollo,Administrador,Supervisor,Jefe de Producción,Gerencia">
          <a href="/Produccion/dashboard?page=horas-hombre" class="pc-link">
            <span class="pc-micon"><i class="ti ti-typography"></i></span>
            <span class="pc-mtext">Horas Hombre</span>
          </a>
        </li>
        <li class="pc-item" data-roles="Desarrollo,Administrador,Jefe de Producción,Calidad,Gerencia,SSTA,Proyectos">
          <a href="/Produccion/dashboard?page=horas-inspector" class="pc-link">
            <span class="pc-micon"><i class="ti ti-user-check"></i></span>
            <span class="pc-mtext">Horas Inspector</span>
          </a>
        </li>
        <li class="pc-item" data-roles="Desarrollo,Administrador,Supervisor,Jefe de Producción,Usuario">
          <a href="/Produccion/dashboard?page=horas-maquina" class="pc-link">
            <span class="pc-micon"><i class="ti ti-color-swatch"></i></span>
            <span class="pc-mtext">Horas Maquina</span>
          </a>
        </li>
        <li class="pc-item" data-roles="Desarrollo,Administrador,Supervisor,Jefe de Producción,Gerencia,SSTA">
          <a href="/Produccion/dashboard?page=novedades-registro" class="pc-link">
            <span class="pc-micon"><i class="ti ti-news"></i></span>
            <span class="pc-mtext">Novedades</span>
          </a>
        </li>
        <li class="pc-item" data-roles="Desarrollo,Administrador,TalentoHumano,SSTA,Supervisor,Proyectos">
          <a href="/Produccion/dashboard?page=novedades-calendario" class="pc-link">
            <span class="pc-micon"><i class="ti ti-calendar-event"></i></span>
            <span class="pc-mtext">Calendario novedades</span>
          </a>
        </li>

        <li class="pc-item pc-caption" data-roles="Desarrollo,Administrador,Supervisor,Jefe de Producción,Calidad,Gerencia,Proyectos,TalentoHumano,SSTA">
          <label>Reportes</label>
          <i class="ti ti-chart-bar"></i>
        </li>
        <li class="pc-item pc-hasmenu<?= in_array(($_GET['page'] ?? ''), ['horas-hombre-proyecto', 'horas-inspector-reporte', 'reportes-horas-mes', 'reporte-horas-sap', 'reportes-novedades', 'dashboard-novedades', 'alertas-diarias'], true) ? ' pc-trigger' : '' ?>" data-roles="Desarrollo,Administrador,Supervisor,Jefe de Producción,Calidad,Gerencia,Proyectos,TalentoHumano,SSTA">
          <a href="javascript:void(0);" class="pc-link" aria-expanded="<?= in_array(($_GET['page'] ?? ''), ['horas-hombre-proyecto', 'horas-inspector-reporte', 'reportes-horas-mes', 'reporte-horas-sap', 'reportes-novedades', 'dashboard-novedades', 'alertas-diarias'], true) ? 'true' : 'false' ?>">
            <span class="pc-micon"><i class="ti ti-report-analytics"></i></span>
            <span class="pc-mtext">Reportes</span>
            <span class="pc-arrow"><i class="ti ti-chevron-right"></i></span>
          </a>
          <ul class="pc-submenu">
            <li class="pc-item" data-roles="Desarrollo,Administrador,Jefe de Producción,Calidad,Gerencia,TalentoHumano,SSTA,Proyectos">
              <a href="/Produccion/dashboard?page=horas-inspector-reporte" class="pc-link">
                <span class="pc-micon"><i class="ti ti-chart-bar"></i></span>
                <span class="pc-mtext">Horas Inspector</span>
              </a>
            </li>
            <li class="pc-item" data-roles="Desarrollo,Administrador,Supervisor,Jefe de Producción,Gerencia,Proyectos,TalentoHumano">
              <a href="/Produccion/dashboard?page=reportes-horas-mes" class="pc-link">
                <span class="pc-micon"><i class="ti ti-chart-bar"></i></span>
                <span class="pc-mtext">Horas Hombre</span>
              </a>
            </li>
          <!--  <li class="pc-item" data-roles="Desarrollo,Administrador,Supervisor,Gerencia,Proyectos">
              <a href="/Produccion/dashboard?page=horas-hombre-proyecto" class="pc-link">
                <span class="pc-micon"><i class="ti ti-chart-bar"></i></span>
                <span class="pc-mtext">Horas por proyecto</span>
              </a>
            </li>-->
            <li class="pc-item" data-roles="Desarrollo,Administrador,Supervisor,Jefe de Producción,Gerencia,Proyectos,TalentoHumano">
              <a href="/Produccion/dashboard?page=reporte-horas-sap" class="pc-link">
                <span class="pc-micon"><i class="ti ti-chart-bar"></i></span>
                <span class="pc-mtext">Horas Hombre SAP</span>
              </a>
            </li>
            <li class="pc-item" data-roles="Desarrollo,Administrador,Supervisor,Jefe de Producción,Gerencia,Proyectos,TalentoHumano,SSTA">
              <a href="/Produccion/dashboard?page=reportes-novedades" class="pc-link">
                <span class="pc-micon"><i class="ti ti-report"></i></span>
                <span class="pc-mtext">Reporte novedades</span>
              </a>
            </li>
            <li class="pc-item" data-roles="Desarrollo,Administrador,Supervisor,Jefe de Producción,Gerencia,Proyectos,TalentoHumano,SSTA">
              <a href="/Produccion/dashboard?page=dashboard-novedades" class="pc-link">
                <span class="pc-micon"><i class="ti ti-chart-dots"></i></span>
                <span class="pc-mtext">Disponibilidad</span>
              </a>
            </li>
            <li class="pc-item" data-roles="Desarrollo,Administrador,Gerencia,Proyectos,TalentoHumano,SSTA">
              <a href="/Produccion/dashboard?page=alertas-diarias" class="pc-link">
                <span class="pc-micon"><i class="ti ti-alert-circle"></i></span>
                <span class="pc-mtext">Alertas diarias</span>
              </a>
            </li>
          </ul>
        </li>
       
        <li class="pc-item pc-caption" data-roles="Desarrollo,Administrador,Supervisor,Calidad,Jefe de Producción,Gerencia,Proyectos,TalentoHumano">
          <label>Parámetros</label>
          <i class="ti ti-news"></i>
        </li>
        <li class="pc-item pc-hasmenu<?= in_array(($_GET['page'] ?? ''), ['personal', 'maquinas', 'proyectos', 'labores', 'actividades', 'actividades-inspector', 'novedades', 'cargos'], true) ? ' pc-trigger' : '' ?>" data-roles="Desarrollo,Administrador,Supervisor,Jefe de Producción,Calidad,Gerencia,Proyectos,TalentoHumano,SSTA">
          <a href="javascript:void(0);" class="pc-link" aria-expanded="<?= in_array(($_GET['page'] ?? ''), ['personal', 'maquinas', 'proyectos', 'labores', 'actividades', 'actividades-inspector', 'novedades', 'cargos'], true) ? 'true' : 'false' ?>">
            <span class="pc-micon"><i class="ti ti-adjustments"></i></span>
            <span class="pc-mtext">Parámetros</span>
            <span class="pc-arrow"><i class="ti ti-chevron-right"></i></span>
          </a>
          <ul class="pc-submenu">
            <li class="pc-item" data-roles="Desarrollo,Administrador,Supervisor,Jefe de Producción,Gerencia,TalentoHumano">
              <a href="/Produccion/dashboard?page=personal" class="pc-link">
                <span class="pc-micon"><i class="ti ti-lock"></i></span>
                <span class="pc-mtext">Personal</span>
              </a>
            </li>
            <li class="pc-item" data-roles="Desarrollo,Administrador,Supervisor,Jefe de Producción,Gerencia">
              <a href="/Produccion/dashboard?page=maquinas" class="pc-link">
                <span class="pc-micon"><i class="ti ti-user-plus"></i></span>
                <span class="pc-mtext">Máquinas</span>
              </a>
            </li>
            <li class="pc-item" data-roles="Desarrollo,Administrador,Supervisor,Jefe de Producción,Gerencia,Proyectos">
              <a href="/Produccion/dashboard?page=proyectos" class="pc-link">
                <span class="pc-micon"><i class="ti ti-user-plus"></i></span>
                <span class="pc-mtext">Proyectos</span>
              </a>
            </li>
            <li class="pc-item" data-roles="Desarrollo,Administrador,Supervisor,Jefe de Producción,Gerencia">
              <a href="/Produccion/dashboard?page=labores" class="pc-link">
                <span class="pc-micon"><i class="ti ti-user-plus"></i></span>
                <span class="pc-mtext">Labores</span>
              </a>
            </li>
            <li class="pc-item" data-roles="Desarrollo,Administrador,Supervisor,Jefe de Producción,Gerencia,TalentoHumano,SSTA">
              <a href="/Produccion/dashboard?page=actividades" class="pc-link">
                <span class="pc-micon"><i class="ti ti-list-check"></i></span>
                <span class="pc-mtext">Actividades</span>
              </a>
            </li>
            <li class="pc-item" data-roles="Desarrollo,Administrador,Supervisor,Jefe de Producción,Calidad,Gerencia,Proyectos,TalentoHumano,SSTA">
              <a href="/Produccion/dashboard?page=actividades-inspector" class="pc-link">
                <span class="pc-micon"><i class="ti ti-list-check"></i></span>
                <span class="pc-mtext">Inspector</span>
              </a>
            </li>
            <li class="pc-item" data-roles="Desarrollo,Adminisrador,Supervisor,Jefe de Producción,Gerencia,TalentoHumano,SSTA">
              <a href="/Produccion/dashboard?page=novedades" class="pc-link">
                <span class="pc-micon"><i class="ti ti-news"></i></span>
                <span class="pc-mtext">Novedades</span>
              </a>
            </li>
            <li class="pc-item" data-roles="Desarrollo,Administrador,Supervisor,Jefe de Producción,Gerencia,TalentoHumano">
              <a href="/Produccion/dashboard?page=cargos" class="pc-link">
                <span class="pc-micon"><i class="ti ti-briefcase"></i></span>
                <span class="pc-mtext">Cargos</span>
              </a>
            </li>
          </ul>
        </li>

        <li class="pc-item pc-hasmenu<?= in_array(($_GET['page'] ?? ''), ['usuarios', 'horarios', 'festivos', 'inspectores'], true) ? ' pc-trigger' : '' ?>" data-roles="Desarrollo,Administrador,Gerencia">
          <a href="javascript:void(0);" class="pc-link" aria-expanded="<?= in_array(($_GET['page'] ?? ''), ['usuarios', 'horarios', 'festivos', 'inspectores'], true) ? 'true' : 'false' ?>">
            <span class="pc-micon"><i class="ti ti-settings"></i></span>
            <span class="pc-mtext">Configuración</span>
            <span class="pc-arrow"><i class="ti ti-chevron-right"></i></span>
          </a>
          <ul class="pc-submenu">
          <li class="pc-item" data-roles="Desarrollo,Administrador">
          <a href="/Produccion/dashboard?page=usuarios" class="pc-link">
            <span class="pc-micon"><i class="ti ti-users"></i></span>
            <span class="pc-mtext">Usuarios</span>
          </a>
        </li>
         
            <li class="pc-item" data-roles="Desarrollo,Administrador,Gerencia">
              <a href="/Produccion/dashboard?page=horarios" class="pc-link">
                <span class="pc-micon"><i class="ti ti-clock"></i></span>
                <span class="pc-mtext">Horarios</span>
              </a>
            </li>
            <li class="pc-item" data-roles="Desarrollo,Administrador,Gerencia">
              <a href="/Produccion/dashboard?page=festivos" class="pc-link">
                <span class="pc-micon"><i class="ti ti-calendar-event"></i></span>
                <span class="pc-mtext">Festivos</span>
              </a>
            </li>
            <li class="pc-item" data-roles="Desarrollo,Administrador,Gerencia">
              <a href="/Produccion/dashboard?page=inspectores" class="pc-link">
                <span class="pc-micon"><i class="ti ti-user-check"></i></span>
                <span class="pc-mtext">Inspectores</span>
              </a>
            </li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>
<!-- [ Sidebar Menu ] end --> <!-- [ Header Topbar ] start -->
<script>
  const cachedMenuRole = localStorage.getItem('rol');
  if (cachedMenuRole) {
    window.applyProductionMenuRole(cachedMenuRole);
  }
</script>
<header class="pc-header">
  <div class="header-wrapper"> <!-- [Mobile Media Block] start -->
<div class="me-auto pc-mob-drp">
  <ul class="list-unstyled">
    <!-- ======= Menu collapse Icon ===== -->
    <li class="pc-h-item pc-sidebar-collapse">
      <a href="javascript:void(0);" class="pc-head-link ms-0" id="sidebar-hide">
        <i class="ti ti-menu-2"></i>
      </a>
    </li>
    <li class="pc-h-item pc-sidebar-popup">
      <a href="javascript:void(0);" class="pc-head-link ms-0" id="mobile-collapse">
        <i class="ti ti-menu-2"></i>
      </a>
    </li>
    <li class="dropdown pc-h-item d-inline-flex d-md-none">
      <a
        class="pc-head-link dropdown-toggle arrow-none m-0"
        data-bs-toggle="dropdown"
        href="page"
        role="button"
        aria-haspopup="false"
        aria-expanded="false"
      >
        <i class="ti ti-search"></i>
      </a>
      <div class="dropdown-menu pc-h-dropdown drp-search">
        <form class="px-3">
          <div class="form-group mb-0 d-flex align-items-center">
            <i data-feather="search"></i>
            <input type="search" class="form-control border-0 shadow-none" placeholder="Buscar...">
          </div>
        </form>
      </div>
    </li>
    <li class="pc-h-item d-none d-md-inline-flex">
      <form class="header-search">
        <i data-feather="search" class="icon-search"></i>
        <input type="search" class="form-control" placeholder="Buscar...">
      </form>
    </li>
  </ul>
</div>
<!-- [Mobile Media Block end] -->
<div class="ms-auto">
  <ul class="list-unstyled">
    <li class="dropdown pc-h-item header-user-profile">
      <a
        class="pc-head-link dropdown-toggle arrow-none me-0"
        data-bs-toggle="dropdown"
        href="#"
        role="button"
        aria-haspopup="false"
        data-bs-auto-close="outside"
        aria-expanded="false"
      >
        <img src="/Produccion/uploads/perfiles/Default.jpg" alt="user-image" class="user-avtar">
        <span>Usuario</span>
      </a>
      <div class="dropdown-menu dropdown-user-profile dropdown-menu-end pc-h-dropdown">
        <div class="dropdown-header">
          <div class="d-flex mb-1">
            <div class="flex-shrink-0">
              <img src="/Produccion/uploads/perfiles/Default.jpg" alt="user-image" class="user-avtar wid-35">
            </div>
            <div class="flex-grow-1 ms-3">
              <h6 class="mb-1">Usuario</h6>
              <span>Usuario</span>
            </div>
                <a href="#!" class="pc-head-link bg-transparent profile-logout" aria-label="Cerrar sesión" title="Cerrar sesión"><i class="ti ti-power text-danger"></i></a>
          </div>
        </div>
        <ul class="nav drp-tabs nav-fill nav-tabs" id="mydrpTab" role="tablist">
          <li class="nav-item" role="presentation">
            <button
              class="nav-link active"
              id="drp-t1"
              data-bs-toggle="tab"
              data-bs-target="#drp-tab-1"
              type="button"
              role="tab"
              aria-controls="drp-tab-1"
              aria-selected="true"
              ><i class="ti ti-user"></i> Perfil</button
            >
          </li>
          <li class="nav-item" role="presentation">
            <button
              class="nav-link"
              id="drp-t2"
              data-bs-toggle="tab"
              data-bs-target="#drp-tab-2"
              type="button"
              role="tab"
              aria-controls="drp-tab-2"
              aria-selected="false"
              ><i class="ti ti-settings"></i> Configuración</button>
          </li>
        </ul>

 <div class="tab-content p-3" id="profile-settings-content">
          <div class="tab-pane fade show active" id="drp-tab-1" role="tabpanel">
            <p class="mb-2 text-muted small">Perfil del usuario autenticado.</p>
            <form id="profile-image-form" class="mb-3">
              <label class="form-label small" for="profile-image">Imagen de perfil</label>
              <input id="profile-image" class="form-control form-control-sm mb-2" type="file" accept="image/png,image/jpeg,image/webp">
              <div id="profile-image-message" class="small mb-2 d-none"></div>
              <button type="submit" class="btn btn-outline-primary btn-sm w-100">Guardar imagen</button>
            </form>
          </div>
          <div class="tab-pane fade" id="drp-tab-2" role="tabpanel">
            <form id="profile-settings-form">
              <label class="form-label small">Nueva contraseña</label>
              <input id="profile-password" class="form-control form-control-sm mb-2" type="password" minlength="8" autocomplete="new-password">
              <label class="form-label small">Confirmar contraseña</label>
              <input id="profile-password-confirm" class="form-control form-control-sm mb-3" type="password" minlength="8" autocomplete="new-password">
              <div id="profile-settings-message" class="small mb-2 d-none"></div>
              <button type="submit" class="btn btn-primary btn-sm w-100">Guardar configuración</button>
            </form>
          </div>
        </div>


      </div>
    </li>
  </ul>
</div>
 </div>
</header>
<!-- [ Header ] end -->



  <!-- [ Main Content ] start -->
  <div class="pc-container">
    <div class="pc-content">

      <?php if (($_GET['page'] ?? '') === 'horas-hombre'): ?>
        <?php require __DIR__ . '/components/horas-hombre.php'; ?>
      <?php elseif (($_GET['page'] ?? '') === 'horas-inspector'): ?>
        <?php require __DIR__ . '/components/horas-inspector.php'; ?>
      <?php elseif (($_GET['page'] ?? '') === 'inspectores'): ?>
        <?php require __DIR__ . '/components/inspectores.php'; ?>
      <?php elseif (($_GET['page'] ?? '') === 'horas-inspector-reporte'): ?>
        <?php require __DIR__ . '/components/horas-inspector-reporte.php'; ?>
      <?php elseif (($_GET['page'] ?? '') === 'horas-hombre-proyecto'): ?>
        <?php require __DIR__ . '/components/horas-hombre-proyecto.php'; ?>
      <?php elseif (($_GET['page'] ?? '') === 'reportes-horas-mes'): ?>
        <?php require __DIR__ . '/components/reportesHM.php'; ?>
      <?php elseif (($_GET['page'] ?? '') === 'reporte-horas-sap'): ?>
        <?php require __DIR__ . '/components/reporte-horas-sap.php'; ?>
      <?php elseif (($_GET['page'] ?? '') === 'horas-maquina'): ?>
        <?php require __DIR__ . '/components/horas-maquina.php'; ?>
      <?php elseif (($_GET['page'] ?? '') === 'blank'): ?>
        <?php require __DIR__ . '/components/blank.php'; ?>
      <?php elseif (($_GET['page'] ?? '') === 'personal'): ?>
        <?php require __DIR__ . '/components/personal.php'; ?>
      <?php elseif (($_GET['page'] ?? '') === 'maquinas'): ?>
        <?php require __DIR__ . '/components/maquinas.php'; ?>
      <?php elseif (($_GET['page'] ?? '') === 'proyectos'): ?>
        <?php require __DIR__ . '/components/proyectos.php'; ?>
      <?php elseif (($_GET['page'] ?? '') === 'labores'): ?>
        <?php require __DIR__ . '/components/labores.php'; ?>
      <?php elseif (($_GET['page'] ?? '') === 'actividades'): ?>
        <?php require __DIR__ . '/components/actividades.php'; ?>
      <?php elseif (($_GET['page'] ?? '') === 'actividades-inspector'): ?>
        <?php require __DIR__ . '/components/actividades-inspector.php'; ?>
      <?php elseif (($_GET['page'] ?? '') === 'usuarios'): ?>
        <?php require __DIR__ . '/components/usuarios.php'; ?>
      <?php elseif (($_GET['page'] ?? '') === 'cargos'): ?>
        <?php require __DIR__ . '/components/cargos.php'; ?>
      <?php elseif (($_GET['page'] ?? '') === 'novedades'): ?>
        <?php require __DIR__ . '/components/novedades.php'; ?>
      <?php elseif (($_GET['page'] ?? '') === 'horarios'): ?>
        <?php require __DIR__ . '/components/horarios.php'; ?>
      <?php elseif (($_GET['page'] ?? '') === 'festivos'): ?>
        <?php require __DIR__ . '/components/festivos.php'; ?>
      <?php elseif (($_GET['page'] ?? '') === 'reportes-novedades'): ?>
        <?php require __DIR__ . '/components/reportes-novedades.php'; ?>
      <?php elseif (($_GET['page'] ?? '') === 'novedades-calendario'): ?>
        <?php require __DIR__ . '/components/novedades-calendario.php'; ?>
      <?php elseif (($_GET['page'] ?? '') === 'dashboard-novedades'): ?>
        <?php require __DIR__ . '/components/dashboard-novedades.php'; ?>
      <?php elseif (($_GET['page'] ?? '') === 'alertas-diarias'): ?>
        <?php require __DIR__ . '/components/alertas-diarias.php'; ?>
      <?php elseif (($_GET['page'] ?? '') === 'novedades-registro'): ?>
        <?php require __DIR__ . '/components/novedades-registro.php'; ?>
      <?php elseif (
          isset($_GET['page'])
          && is_string($_GET['page'])
          && $_GET['page'] !== ''
          && $_GET['page'] !== 'dashboard-legacy'
      ): ?>
        <?php require __DIR__ . '/components/404.php'; ?>
      <?php elseif (($_GET['page'] ?? '') !== 'dashboard-legacy'): ?>
        <?php require __DIR__ . '/components/dashboard.php'; ?>
      <?php else: ?>
      
    </div>
  </div>
  <!-- [ Main Content ] end -->
  <?php endif; ?>

<footer class="pc-footer">
    <div class="footer-wrapper container-fluid">
        <div class="row">
            <div class="col-12 text-center my-1">
                <p class="m-0">
                    S.D.G © <?= date('Y') ?> · Crafted by Team Proyecto de software - Corporación Universitaria Iberoamericana.
                </p>
            </div>
        </div>
    </div>
</footer>

  <!-- [Page Specific JS] start -->
  <?php if (!isset($_GET['page']) || $_GET['page'] === '' || $_GET['page'] === 'dashboard-legacy'): ?>
  <script src="../assets/js/plugins/apexcharts.min.js"></script>
  <script src="../assets/js/pages/dashboard-default.js"></script>
  <?php endif; ?>
  <!-- [Page Specific JS] end -->
  <!-- Required Js -->
  <script src="../assets/js/plugins/simplebar.min.js"></script>
  <script src="../assets/js/fonts/custom-font.js"></script>
  <script src="../assets/js/pcoded.js"></script>
  <script src="../assets/js/plugins/feather.min.js"></script>

  
  
  
  
  <script>layout_change('light');</script>
  
  
  
  
  <script>change_box_container('false');</script>
  
  
  
  <script>layout_rtl_change('false');</script>
  
  
  <script>preset_change("preset-1");</script>
  
  
  <script>font_change("Public-Sans");</script>
  <script>
    const productionLogo = document.querySelector('.pc-sidebar .m-header .logo-lg');
    if (productionLogo) {
      productionLogo.src = '../assets/images/Logo.PNG';
    }
  </script>
  <script>
    document.querySelectorAll('.header-user-profile a[href="#!"]').forEach((link) => {
      if (link.querySelector('.ti-power')) {
        link.addEventListener('click', async (event) => {
          event.preventDefault();
          const apiBase = '/Produccion/api';
          await fetch(`${apiBase}/auth/logout`, {
            method: 'POST',
            credentials: 'include'
          });

          localStorage.removeItem('idEmpleado');
          localStorage.removeItem('Fecha_F1');
          localStorage.removeItem('Fecha_F2');
          localStorage.removeItem('rol');

          window.location.replace('/Produccion/login');
        });
      }
    });

  // Perfil y configuración del usuario autenticado.
   (() => {
      const imageForm = document.getElementById('profile-image-form');
      const imageInput = document.getElementById('profile-image');
      const imageMessageBox = document.getElementById('profile-image-message');
      const form = document.getElementById('profile-settings-form');
      const passwordInput = document.getElementById('profile-password');
      const confirmationInput = document.getElementById('profile-password-confirm');
      const messageBox = document.getElementById('profile-settings-message');
      const submitButton = form?.querySelector('button[type="submit"]');
      const apiBase = '/Produccion/api';

      const showMessage = (message, isError) => {
        messageBox.textContent = message;
        messageBox.className = `small mb-2 ${isError ? 'text-danger' : 'text-success'}`;
      };

      const showImageMessage = (message, isError) => {
        imageMessageBox.textContent = message;
        imageMessageBox.className = `small mb-2 ${isError ? 'text-danger' : 'text-success'}`;
      };

    const getAuthenticatedUserId = async () => {
        const response = await fetch(`${apiBase}/auth/me`, {
          credentials: 'include',
          headers: { Accept: 'application/json' }
        });
        const result = await response.json().catch(() => ({}));
        if (!response.ok) {
          throw new Error(result.message || 'No fue posible verificar la sesión del usuario.');
        }

        const candidates = [result.usuario, result.user, result.data, result];
        for (const candidate of candidates) {
          if (!candidate || typeof candidate !== 'object' || Array.isArray(candidate)) continue;
          const idKey = Object.keys(candidate).find((key) =>
            key.toLowerCase().replace(/[^a-z0-9]/g, '') === 'idusuario'
          );
          if (idKey && candidate[idKey] !== null && candidate[idKey] !== '') {
            return candidate[idKey];
          }
        }

        throw new Error('No fue posible identificar tu usuario autenticado. Cierra sesión e inténtalo de nuevo.');
      };

      const defaultProfileImage = '/Produccion/uploads/perfiles/Default.jpg';
      const profileAvatars = () => Array.from(document.querySelectorAll('.header-user-profile .user-avtar'));
      const setProfileAvatar = (image, source) => {
        image.onerror = () => {
          if (image.getAttribute('src') !== defaultProfileImage) {
            image.src = defaultProfileImage;
          }
        };
        image.src = source;
      };
	  
      const setDefaultProfileAvatars = () => {
        profileAvatars().forEach((image) => setProfileAvatar(image, defaultProfileImage));
      };
      let previewUrl = '';

      const clearAvatarPreview = () => {
        if (previewUrl) {
          URL.revokeObjectURL(previewUrl);
          previewUrl = '';
        }
      };

      imageInput?.addEventListener('change', () => {
        const file = imageInput.files?.[0];
        if (!file) return;
        if (file.size > 10 * 1024 * 1024) {
          setDefaultProfileAvatars();
          clearAvatarPreview();
          imageInput.value = '';
          showImageMessage('La imagen no puede superar 10 MB.', true);
          return;
        }
        if (!['image/png', 'image/jpeg', 'image/webp'].includes(file.type)) {
          setDefaultProfileAvatars();
          clearAvatarPreview();
          imageInput.value = '';
          showImageMessage('Selecciona una imagen PNG, JPG o WebP.', true);
          return;
        }
        if (previewUrl) URL.revokeObjectURL(previewUrl);
        previewUrl = URL.createObjectURL(file);
        profileAvatars().forEach((image) => {
          setProfileAvatar(image, previewUrl);
        });
        showImageMessage('Vista previa cargada. Pulsa “Guardar imagen” para enviarla.', false);
      });

      imageForm?.addEventListener('submit', async (event) => {
        event.preventDefault();
        const file = imageInput?.files?.[0];
        const idEmpleado = localStorage.getItem('idEmpleado');
        if (!file) {
          showImageMessage('Selecciona una imagen.', true);
          return;
        }
        if (file.size > 10 * 1024 * 1024) {
          setDefaultProfileAvatars();
          clearAvatarPreview();
          imageInput.value = '';
          showImageMessage('La imagen no puede superar 10 MB.', true);
          return;
        }
        if (!['image/png', 'image/jpeg', 'image/webp'].includes(file.type)) {
          setDefaultProfileAvatars();
          clearAvatarPreview();
          imageInput.value = '';
          showImageMessage('Selecciona una imagen PNG, JPG o WebP.', true);
          return;
        }
        if (!idEmpleado || !/^\d+$/.test(idEmpleado)) {
          showImageMessage('No fue posible identificar el empleado.', true);
          return;
        }

        const submitButton = imageForm.querySelector('button[type="submit"]');
        if (submitButton) submitButton.disabled = true;
        try {
          const uploadData = new FormData();
          uploadData.append('idEmpleado', idEmpleado);
          uploadData.append('Imagen', file, file.name);
          const uploadResponse = await fetch(`${apiBase}/profile-image`, {
            method: 'POST',
            credentials: 'include',
            headers: { Accept: 'application/json' },
            body: uploadData
          });
          const uploadResult = await uploadResponse.json().catch(() => ({}));
          if (!uploadResponse.ok || uploadResult.success === false || !uploadResult.imagen) {
            throw new Error(uploadResult.message || 'No fue posible cargar la imagen.');
          }

          const imagen = uploadResult.imagen;
          const imageUrl = `${imagen}?v=${Date.now()}`;
          localStorage.setItem(`ImagenUsuario:${idEmpleado}`, imagen);
          localStorage.setItem('Imagen', imagen);
          profileAvatars().forEach((image) => {
            setProfileAvatar(image, imageUrl);
          });
          clearAvatarPreview();
          imageInput.value = '';
          showImageMessage('Imagen guardada correctamente.', false);
        } catch (error) {
          setDefaultProfileAvatars();
          clearAvatarPreview();
          showImageMessage(error instanceof Error ? error.message : 'No fue posible guardar la imagen.', true);
        } finally {
          if (submitButton) submitButton.disabled = false;
        }
      });

      if (!form || !passwordInput || !confirmationInput || !messageBox) return;

      form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const password = passwordInput.value;
        if (!password) {
          showMessage('Ingresa una nueva contraseña para cambiarla.', true);
          return;
        }
        if (password.length < 8) {
          showMessage('La contraseña debe tener al menos 8 caracteres.', true);
          return;
        }
        if (password !== confirmationInput.value) {
          showMessage('Las contraseñas no coinciden.', true);
          return;
        }
        if (submitButton) submitButton.disabled = true;
        try {
			
		  const idUsuario = await getAuthenticatedUserId();	
          const response = await fetch(`${apiBase}/usuarios`, {
            method: 'PUT',
            credentials: 'include',
            headers: {
              Accept: 'application/json',
              'Content-Type': 'application/json'
            },
            body: JSON.stringify({ idUsuario, Password: password })
          });
          const result = await response.json().catch(() => ({}));
          if (!response.ok || result.success === false) {
            throw new Error(result.message || 'No fue posible cambiar la contraseña.');
          }
          passwordInput.value = '';
          confirmationInput.value = '';
          showMessage('Configuración guardada correctamente.', false);
        } catch (error) {
          showMessage(error instanceof Error ? error.message : 'No fue posible cambiar la contraseña.', true);
        } finally {
          if (submitButton) submitButton.disabled = false;
        }
      });
    })();  

  </script>
  
    

</body>
<!-- [Body] end -->

</html>