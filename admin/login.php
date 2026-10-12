<?php
require_once __DIR__ . '/../config/config.php';
$pageTitle = 'Iniciar Sesión';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Login | Admin</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
</head>
<body class="admin-body" style="justify-content:center; align-items:center;">
  <div class="admin-card" style="width: 100%; max-width: 400px;">
    <h2>Iniciar Sesión</h2>
    <form action="<?= BASE_URL ?>/admin/index.php" method="GET" class="site-form">
      <div class="form-field">
        <label for="email">Email</label>
        <input type="email" id="email" required placeholder="admin@cityfarmac.com">
      </div>
      <div class="form-field">
        <label for="password">Contraseña</label>
        <input type="password" id="password" required>
      </div>
      <button type="submit" class="button button-primary" style="width:100%;">Ingresar</button>
    </form>
    <p style="margin-top: 15px; font-size: 13px; text-align: center;">
      ¿No tenés cuenta? <a href="<?= BASE_URL ?>/admin/registro.php">Registrate acá</a>
    </p>
  </div>
</body>
</html>