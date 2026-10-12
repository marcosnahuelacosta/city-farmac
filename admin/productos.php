<?php
$pageTitle = 'Gestión de Productos';
require_once __DIR__ . '/../includes/admin/header.php';
require_once __DIR__ . '/../includes/admin/sidebar.php';
?>
<main class="admin-content">
  <h1>Gestión de Productos</h1>
  
  
  <div class="admin-card">
    <h2>Alta / Edición de Producto</h2>
    <form class="site-form" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:15px;">
      <div class="form-field"><label>Nombre</label><input type="text" required></div>
      <div class="form-field"><label>Precio</label><input type="number" required></div>
      <div class="form-field">
        <label>Categoría</label>
        <select required><option>Cuidado personal</option><option>Suplementos</option></select>
      </div>
      <div class="form-field"><label>Marca</label><input type="text" required></div>
      <div class="form-field"><label>Modelo</label><input type="text" required></div>
      <div class="form-field"><label>Imagen</label><input type="file"></div>
      <div class="form-field" style="grid-column: 1/-1;">
        <label><input type="checkbox"> Marcar como destacado</label>
      </div>
      <div class="form-field" style="grid-column: 1/-1;">
        <label>Descripción</label><textarea rows="3"></textarea>
      </div>
      <button type="button" class="button button-primary">Guardar Producto</button>
    </form>
  </div>

  
  <div class="admin-card">
    <h2>Listado de Productos</h2>
    <table class="admin-table">
      <thead>
        <tr>
          <th>ID</th><th>Nombre</th><th>Categoría</th><th>Precio</th><th>Estado</th><th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>1</td><td>Proteína Whey</td><td>Suplementos</td><td>$42.500</td>
          <td><span class="badge badge-success">Activo</span></td>
          <td class="admin-actions">
            <button class="button button-outline">Modificar</button>
            <button class="button button-outline">Desactivar</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</main>
<?php require_once __DIR__ . '/../includes/admin/footer.php'; ?>