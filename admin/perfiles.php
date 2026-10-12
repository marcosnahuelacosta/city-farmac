<?php
$pageTitle = 'Gestión de Perfiles';
require_once __DIR__ . '/../includes/admin/header.php';
require_once __DIR__ . '/../includes/admin/sidebar.php';
?>
<main class="admin-content">
  <h1>Perfiles y Permisos</h1>
  <div class="admin-card">
    <h2>Nuevo Perfil</h2>
    <form class="site-form">
      <div class="form-field"><label>Nombre del Perfil</label><input type="text" required></div>
      <div class="form-field">
        <label>Accesos permitidos:</label>
        <div style="display:flex; gap:15px; flex-wrap:wrap; margin-top:5px;">
          <label><input type="checkbox"> Productos</label>
          <label><input type="checkbox"> Categorías</label>
          <label><input type="checkbox"> Marcas</label>
          <label><input type="checkbox"> Comentarios</label>
          <label><input type="checkbox"> Usuarios</label>
        </div>
      </div>
      <button type="button" class="button button-primary" style="margin-top:15px;">Guardar Perfil</button>
    </form>
  </div>
  <div class="admin-card">
    <table class="admin-table">
      <thead><tr><th>Perfil</th><th>Permisos</th><th>Estado</th><th>Acciones</th></tr></thead>
      <tbody>
        <tr>
          <td>Administrador</td><td>Acceso Total</td>
          <td><span class="badge badge-success">Activo</span></td>
          <td class="admin-actions"><button class="button button-outline">Modificar</button></td>
        </tr>
      </tbody>
    </table>
  </div>
</main>
<?php require_once __DIR__ . '/../includes/admin/footer.php'; ?>