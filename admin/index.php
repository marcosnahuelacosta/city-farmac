<?php
$pageTitle = 'Inicio del Panel';
require_once __DIR__ . '/../includes/admin/header.php';
require_once __DIR__ . '/../includes/admin/sidebar.php';
?>
<main class="admin-content">
  <h1>Panel de Administración</h1>
  <p>Bienvenido al sistema de gestión de City Farmac.</p>
  
  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 20px;">
    <div class="admin-card">
      <h3>📦 Productos</h3>
      <p>8 productos cargados</p>
      <a href="<?= BASE_URL ?>/admin/productos.php" class="button button-outline">Gestionar</a>
    </div>
    <div class="admin-card">
      <h3>🏷️ Categorías</h3>
      <p>6 categorías activas</p>
      <a href="<?= BASE_URL ?>/admin/categorias.php" class="button button-outline">Gestionar</a>
    </div>
    <div class="admin-card">
      <h3>💬 Comentarios</h3>
      <p>1 comentario pendiente</p>
      <a href="<?= BASE_URL ?>/admin/comentarios.php" class="button button-outline">Gestionar</a>
    </div>
    <div class="admin-card">
      <h3>👥 Usuarios</h3>
      <p>3 usuarios registrados</p>
      <a href="<?= BASE_URL ?>/admin/usuarios.php" class="button button-outline">Gestionar</a>
    </div>
  </div>
</main>
<?php require_once __DIR__ . '/../includes/admin/footer.php'; ?>