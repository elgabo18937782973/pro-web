<?php
require_once __DIR__ . '/../BD/conexion.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// calcular ruta base de la app (ej: /PlataformaEducativa)
$parts = explode('/', trim($_SERVER['SCRIPT_NAME'], '/'));
$appRoot = '/' . ($parts[0] ?? '');
?>

<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Estilos custom -->
    <link rel="stylesheet" href="<?= htmlspecialchars($appRoot . '/assets/css/style.css') ?>">
    <title>Plataforma Educativa</title>
  </head>
  <body>
    <?php
    // helper para marcar la ruta activa en el menú
    if (!function_exists('_isActive')) {
        function _isActive($needle) {
            return strpos($_SERVER['SCRIPT_NAME'], $needle) !== false ? 'active' : '';
        }
    }
    ?>

    <nav class="navbar navbar-expand-lg navbar-light bg-white mb-3 shadow-sm">
      <div class="container">
        <a class="navbar-brand" href="<?= htmlspecialchars($appRoot . '/index.php') ?>">Plataforma Educativa</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link <?= _isActive('/SECCION/USUARIO') ?>" href="<?= htmlspecialchars($appRoot . '/SECCION/USUARIO/index.php') ?>">Usuarios</a></li>
            <li class="nav-item"><a class="nav-link <?= _isActive('/SECCION/CURSOS') ?>" href="<?= htmlspecialchars($appRoot . '/SECCION/CURSOS/index.php') ?>">Cursos</a></li>
            <li class="nav-item"><a class="nav-link <?= _isActive('/SECCION/ROL') ?>" href="<?= htmlspecialchars($appRoot . '/SECCION/ROL/index.php') ?>">Rol</a></li>
            <li class="nav-item"><a class="nav-link <?= _isActive('/SECCION/PERMISO') ?>" href="<?= htmlspecialchars($appRoot . '/SECCION/PERMISO/index.php') ?>">Permiso</a></li>
          </ul>
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <?php if (isset($_SESSION['idUsuario'])): ?>
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="userMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">Cuenta</a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
                  <li><a class="dropdown-item" href="<?= htmlspecialchars($appRoot . '/SECCION/USUARIO/DatosUser.php') ?>">Mi perfil</a></li>
                  <li><a class="dropdown-item" href="<?= htmlspecialchars($appRoot . '/AUTH/logout.php') ?>">Cerrar sesión</a></li>
                </ul>
              </li>
            <?php else: ?>
              <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars($appRoot . '/AUTH/login.php') ?>">Iniciar sesión</a></li>
            <?php endif; ?>
          </ul>
        </div>
      </div>
    </nav>