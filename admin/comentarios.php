<?php
$pageTitle = 'Moderación de Comentarios';
require_once __DIR__ . '/../includes/admin/header.php';
require_once __DIR__ . '/../includes/admin/sidebar.php';
?>
<main class="admin-content">
  <h1>Comentarios y Valoraciones</h1>
  <div class="admin-card">
    <table class="admin-table">
      <thead><tr><th>Producto</th><th>Ranking</th><th>Comentario</th><th>Fecha</th><th>Estado</th><th>Acciones</th></tr></thead>
      <tbody>
        <tr>
          <td>Proteína Whey</td><td>5/5</td><td>Excelente calidad.</td><td>05/10/2026</td>
          <td><span class="badge badge-success">Aprobado</span></td>
          <td class="admin-actions"><button class="button button-outline">Desaprobar</button></td>
        </tr>
      </tbody>
    </table>
  </div>
</main>
<?php require_once __DIR__ . '/../includes/admin/footer.php'; ?>