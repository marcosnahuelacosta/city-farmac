<?php
require_once __DIR__ . '/../../config/config.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | ' : '' ?>Panel Admin - <?= SITE_NAME ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
</head>
<body class="admin-body">
  <header class="admin-header">
    <div class="admin-header-brand">
      <a href="<?= BASE_URL ?>/admin/index.php">
        <span>City</span> Farmac <strong>Admin</strong>
      </a>
    </div>
    <div class="admin-header-user">
      <span>Hola, <strong>Admin</strong></span>
      <a href="<?= BASE_URL ?>/admin/login.php" class="button button-outline button-sm">Cerrar sesión</a>
    </div>
  </header>
  <div class="admin-wrapper">