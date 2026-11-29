<?php
require_once __DIR__ . '/../models/MarcaModel.php';

$marcaModel = new MarcaModel();

$errores = [];
$mensajeExito = '';

$editandoId = isset($_GET['editar']) && is_numeric($_GET['editar']) ? (int)$_GET['editar'] : null;
$marcaEditar = $editandoId ? $marcaModel->obtenerPorId($editandoId) : null;
$formNombre = $marcaEditar['nombre'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'guardar') {
        $id = isset($_POST['id_marcas']) && is_numeric($_POST['id_marcas']) ? (int)$_POST['id_marcas'] : null;
        $nombre = trim($_POST['nombre'] ?? '');

        $formNombre = $nombre;
        if ($id) {
            $editandoId = $id;
            $marcaEditar = $marcaModel->obtenerPorId($id);
        }

        if ($nombre === '') {
            $errores[] = 'El nombre de la marca es obligatorio.';
        } elseif (mb_strlen($nombre) > 100) {
            $errores[] = 'El nombre no puede superar los 100 caracteres.';
        } elseif ($marcaModel->existeNombre($nombre, $id)) {
            $errores[] = 'Ya existe una marca registrada con ese nombre.';
        }

        if (empty($errores)) {
            if ($id !== null) {
                $marcaModel->actualizar($id, $nombre);
                $mensajeExito = 'Marca modificada correctamente.';
                $editandoId = null;
                $marcaEditar = null;
            } else {
                $marcaModel->crear($nombre);
                $mensajeExito = 'Marca agregada correctamente.';
            }
            $formNombre = '';
        }
    } elseif ($accion === 'toggle_estado') {
        $id = (int)($_POST['id_marcas'] ?? 0);
        $nuevoEstado = (int)($_POST['nuevo_estado'] ?? 0);
        if ($id > 0) {
            $marcaModel->cambiarEstado($id, $nuevoEstado);
            $mensajeExito = $nuevoEstado ? 'Marca activada correctamente.' : 'Marca inactivada correctamente.';
        }
    }
}

$marcas = $marcaModel->listarTodas();

$pageTitle = 'Gestión de Marcas';
require_once __DIR__ . '/../includes/admin/header.php';
require_once __DIR__ . '/../includes/admin/sidebar.php';
?>
<main class="admin-content">
  <h1>Gestión de Marcas</h1>

  <?php if ($mensajeExito !== ''): ?>
    <div class="alert alert-success" style="background:#d4edda; color:#155724; padding:12px 16px; border-radius:6px; margin-bottom:16px; border:1px solid #c3e6cb;">
      <?= htmlspecialchars($mensajeExito) ?>
    </div>
  <?php endif; ?>

  <?php if (!empty($errores)): ?>
    <div class="alert alert-danger" style="background:#f8d7da; color:#721c24; padding:12px 16px; border-radius:6px; margin-bottom:16px; border:1px solid #f5c6cb;">
      <ul style="margin:0; padding-left:20px;">
        <?php foreach ($errores as $err): ?>
          <li><?= htmlspecialchars($err) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <div class="admin-card">
    <h2><?= $marcaEditar ? 'Modificar Marca' : 'Agregar Marca' ?></h2>
    <form method="POST" action="marcas.php" class="site-form" style="display:flex; gap:15px; align-items:flex-end; flex-wrap:wrap;">
      <input type="hidden" name="accion" value="guardar">
      <?php if ($marcaEditar): ?>
        <input type="hidden" name="id_marcas" value="<?= (int)$marcaEditar['id_marcas'] ?>">
      <?php endif; ?>

      <div class="form-field" style="flex:1; min-width:250px;">
        <label for="nombre">Nombre de Marca *</label>
        <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($formNombre) ?>" required maxlength="100">
      </div>

      <div style="display:flex; gap:8px;">
        <button type="submit" class="button button-primary">
          <?= $marcaEditar ? 'Actualizar Marca' : 'Guardar Marca' ?>
        </button>
        <?php if ($marcaEditar): ?>
          <a href="marcas.php" class="button button-outline">Cancelar</a>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <div class="admin-card">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Marca</th>
          <th>Estado</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($marcas)): ?>
          <tr>
            <td colspan="3" style="text-align:center; padding:20px;">No hay marcas registradas.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($marcas as $marca): ?>
            <tr>
              <td><strong><?= htmlspecialchars($marca['nombre']) ?></strong></td>
              <td>
                <?php if ((int)$marca['activo'] === 1): ?>
                  <span class="badge badge-success">Activo</span>
                <?php else: ?>
                  <span class="badge badge-danger" style="background:#dc3545; color:#fff;">Inactivo</span>
                <?php endif; ?>
              </td>
              <td class="admin-actions" style="display:flex; gap:8px; flex-wrap:wrap;">
                <a href="marcas.php?editar=<?= (int)$marca['id_marcas'] ?>" class="button button-outline">
                  Modificar
                </a>
                <form method="POST" action="marcas.php" style="margin:0;">
                  <input type="hidden" name="accion" value="toggle_estado">
                  <input type="hidden" name="id_marcas" value="<?= (int)$marca['id_marcas'] ?>">
                  <input type="hidden" name="nuevo_estado" value="<?= (int)$marca['activo'] === 1 ? 0 : 1 ?>">
                  <button type="submit" class="button <?= (int)$marca['activo'] === 1 ? 'button-outline' : 'button-primary' ?>">
                    <?= (int)$marca['activo'] === 1 ? 'Inactivar' : 'Activar' ?>
                  </button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</main>
<?php require_once __DIR__ . '/../includes/admin/footer.php'; ?>