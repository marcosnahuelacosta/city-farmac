<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<aside class="admin-sidebar" aria-label="Navegación del panel">
  <nav class="admin-nav">
    <a href="<?= BASE_URL ?>/admin/index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">
      📊 Inicio
    </a>
    <a href="<?= BASE_URL ?>/admin/productos.php" class="<?= $currentPage === 'productos.php' ? 'active' : '' ?>">
      📦 Productos
    </a>
    <a href="<?= BASE_URL ?>/admin/categorias.php" class="<?= $currentPage === 'categorias.php' ? 'active' : '' ?>">
      🏷️ Categorías
    </a>
    <a href="<?= BASE_URL ?>/admin/marcas.php" class="<?= $currentPage === 'marcas.php' ? 'active' : '' ?>">
      🏭 Marcas
    </a>
    <a href="<?= BASE_URL ?>/admin/comentarios.php" class="<?= $currentPage === 'comentarios.php' ? 'active' : '' ?>">
      💬 Comentarios
    </a>
    <a href="<?= BASE_URL ?>/admin/usuarios.php" class="<?= $currentPage === 'usuarios.php' ? 'active' : '' ?>">
      👥 Usuarios
    </a>
    <a href="<?= BASE_URL ?>/admin/perfiles.php" class="<?= $currentPage === 'perfiles.php' ? 'active' : '' ?>">
      🛡️ Perfiles
    </a>
    <hr class="admin-nav-divider">
    <a href="<?= BASE_URL ?>/index.php" target="_blank">
      🌐 Ver sitio público
    </a>
  </nav>
</aside>