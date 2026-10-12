<?php
require_once __DIR__ . '/../config/config.php';
$pageTitle = 'Registro de Usuario';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro | Admin</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
</head>
<body class="admin-body" style="justify-content:center; align-items:center;">
  <div class="admin-card" style="width: 100%; max-width: 450px;">
    <h2>Registro de Administrador</h2>
    <form action="<?= BASE_URL ?>/admin/index.php" method="GET" class="site-form">
      <div class="form-field">
        <label for="nombre">Nombre completo</label>
        <input type="text" id="nombre" required>
      </div>
      <div class="form-field">
        <label for="email">Email</label>
        <input type="email" id="email" required>
      </div>
      <div class="form-field">
        <label for="password">Contraseña</label>
        <input type="password" id="password" required>
      </div>
      <div class="form-field">
        <label for="confirm_password">Confirmar contraseña</label>
        <input type="password" id="confirm_password" required>
      </div>
      <button type="submit" class="button button-primary" style="width:100%;">Registrarse</button>
    </form>
    <p style="margin-top: 15px; font-size: 13px; text-align: center;">
      ¿Ya tenés cuenta? <a href="<?= BASE_URL ?>/admin/login.php">Ingresá acá</a>
    </p>
  </div>
</body>
</html>