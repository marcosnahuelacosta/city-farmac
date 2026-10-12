<?php
$pageTitle = 'Gestión de Categorías';
require_once __DIR__ . '/../includes/admin/header.php';
require_once __DIR__ . '/../includes/admin/sidebar.php';
?>
<main class="admin-content">
  <h1>Categorías y Subcategorías</h1>
  <div class="admin-card">
    <h2>Nueva Categoría</h2>
    <form class="site-form" style="display:flex; gap:15px; align-items:flex-end;">
      <div class="form-field" style="flex:1;"><label>Nombre</label><input type="text" required></div>
      <div class="form-field" style="flex:1;">
        <label>Categoría Padre (Opcional)</label>
        <select><option value="">Ninguna (Principal)</option><option>Cuidado Personal</option></select>
      </div>
      <button type="button" class="button button-primary">Guardar</button>
    </form>
  </div>
  <div class="admin-card">
    <table class="admin-table">
      <thead><tr><th>Categoría</th><th>Padre</th><th>Estado</th><th>Acciones</th></tr></thead>
      <tbody>
        <tr>
          <td>Cuidado facial</td><td>Cuidado personal</td>
          <td><span class="badge badge-success">Activo</span></td>
          <td class="admin-actions"><button class="button button-outline">Modificar</button></td>
        </tr>
      </tbody>
    </table>
  </div>
</main>
<?php require_once __DIR__ . '/../includes/admin/footer.php'; ?>