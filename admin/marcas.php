<?php
$pageTitle = 'Gestión de Marcas';
require_once __DIR__ . '/../includes/admin/header.php';
require_once __DIR__ . '/../includes/admin/sidebar.php';
?>
<main class="admin-content">
  <h1>Gestión de Marcas</h1>
  <div class="admin-card">
    <h2>Agregar Marca</h2>
    <form class="site-form" style="display:flex; gap:15px; align-items:flex-end;">
      <div class="form-field" style="flex:1;"><label>Nombre de Marca</label><input type="text" required></div>
      <button type="button" class="button button-primary">Guardar Marca</button>
    </form>
  </div>
  <div class="admin-card">
    <table class="admin-table">
      <thead><tr><th>Marca</th><th>Estado</th><th>Acciones</th></tr></thead>
      <tbody>
        <tr>
          <td>Dermaglós</td><td><span class="badge badge-success">Activo</span></td>
          <td class="admin-actions"><button class="button button-outline">Modificar</button></td>
        </tr>
      </tbody>
    </table>
  </div>
</main>
<?php require_once __DIR__ . '/../includes/admin/footer.php'; ?>