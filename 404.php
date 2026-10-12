<?php
http_response_code(404);
$pageTitle = 'Página no encontrada';
require_once __DIR__ . '/includes/public/header.php';
?>

<section class="error-404-container">
  <p class="error-404-code">404</p>
  <h1 class="error-404-title">¡Ups! Página no encontrada</h1>
  <p class="error-404-text">
    La página que estás buscando no existe, fue movida o cambió de dirección.
  </p>
  <div class="error-404-actions">
    <a class="button button-primary" href="<?= BASE_URL ?>/index.php">Volver al inicio</a>
    <a class="button button-outline" href="<?= BASE_URL ?>/productos.php">Explorar catálogo</a>
  </div>
</section>

<?php require_once __DIR__ . '/includes/public/footer.php'; ?>