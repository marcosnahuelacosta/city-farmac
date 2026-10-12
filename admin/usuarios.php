<?php
$pageTitle = 'Gestión de Usuarios';
require_once __DIR__ . '/../includes/admin/header.php';
require_once __DIR__ . '/../includes/admin/sidebar.php';
?>
<main class="admin-content">
  <h1>Usuarios del Sistema</h1>
  <div class="admin-card">
    <h2>Crear Usuario</h2>
    <form class="site-form" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:15px;">
      <div class="form-field"><label>Nombre</label><input type="text" required></div>
      <div class="form-field"><label>Email</label><input type="email" required></div>
      <div class="form-field"><label>Contraseña</label><input type="password" required></div>
      <div class="form-field">
        <label>Perfil</label>
        <select><option>Administrador</option><option>Moderador</option></select>
      </div>
      <button type="button" class="button button-primary" style="grid-column:1/-1;">Guardar Usuario</button>
    </form>
  </div>
  <div class="admin-card">
    <table class="admin-table">
      <thead><tr><th>Nombre</th><th>Email</th><th>Perfil</th><th>Estado</th><th>Acciones</th></tr></thead>
      <tbody>
        <tr>
          <td>Juan Pérez</td><td>admin@cityfarmac.com</td><td>Administrador</td>
          <td><span class="badge badge-success">Activo</span></td>
          <td class="admin-actions"><button class="button button-outline">Modificar</button></td>
        </tr>
      </tbody>
    </table>
  </div>
</main>
<?php require_once __DIR__ . '/../includes/admin/footer.php'; ?>