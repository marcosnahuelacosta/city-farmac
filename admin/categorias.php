<?php
require_once __DIR__ . '/../models/CategoriaModel.php';

$categoriaModel = new CategoriaModel();

$errores = [];
$mensajeExito = '';

// Navegación: NULL = listado de principales; int = listado de subcategorías de ese padre
$padreActualId = isset($_GET['padre_id']) && is_numeric($_GET['padre_id']) ? (int)$_GET['padre_id'] : null;
$padreActual = $padreActualId ? $categoriaModel->obtenerPorId($padreActualId) : null;
if ($padreActualId && !$padreActual) {
    $padreActualId = null;
}

// Modo edición
$editandoId = isset($_GET['editar']) && is_numeric($_GET['editar']) ? (int)$_GET['editar'] : null;
$categoriaEditar = $editandoId ? $categoriaModel->obtenerPorId($editandoId) : null;

// Valores del formulario (precarga o conservación tras error)
$formNombre = $categoriaEditar['nombre'] ?? '';
$formPadreId = $categoriaEditar ? $categoriaEditar['categoria_padre_id'] : $padreActualId;

// Procesar acciones POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'guardar') {
        $id = isset($_POST['id_categoria']) && is_numeric($_POST['id_categoria']) ? (int)$_POST['id_categoria'] : null;
        $nombre = trim($_POST['nombre'] ?? '');
        $padreId = isset($_POST['categoria_padre_id']) && $_POST['categoria_padre_id'] !== '' ? (int)$_POST['categoria_padre_id'] : null;

        // Conservar datos ingresados por si falla la validación
        $formNombre = $nombre;
        $formPadreId = $padreId;
        if ($id) {
            $editandoId = $id;
            $categoriaEditar = $categoriaModel->obtenerPorId($id);
        }

        // Validaciones en servidor
        if ($nombre === '') {
            $errores[] = 'El nombre de la categoría es obligatorio.';
        } elseif (mb_strlen($nombre) > 100) {
            $errores[] = 'El nombre no puede superar los 100 caracteres.';
        }

        if ($padreId !== null) {
            $padreExiste = $categoriaModel->obtenerPorId($padreId);
            if (!$padreExiste || $padreExiste['categoria_padre_id'] !== null) {
                $errores[] = 'La categoría padre seleccionada no es válida.';
            }
            if ($id !== null && $padreId === $id) {
                $errores[] = 'Una categoría no puede ser padre de sí misma.';
            }
        }

        if (empty($errores) && $categoriaModel->existeNombreEnPadre($nombre, $padreId, $id)) {
            $errores[] = 'Ya existe una categoría con ese nombre dentro del mismo nivel.';
        }

        if (empty($errores)) {
            if ($id !== null) {
                $categoriaModel->actualizar($id, $nombre, $padreId);
                $mensajeExito = 'Categoría modificada correctamente.';
                $editandoId = null;
                $categoriaEditar = null;
            } else {
                $categoriaModel->crear($nombre, $padreId);
                $mensajeExito = 'Categoría creada correctamente.';
            }
            // Limpiar formulario tras éxito
            $formNombre = '';
            $formPadreId = $padreActualId;
        }
    } elseif ($accion === 'toggle_estado') {
        $id = (int)($_POST['id_categoria'] ?? 0);
        $nuevoEstado = (int)($_POST['nuevo_estado'] ?? 0);
        if ($id > 0) {
            $categoriaModel->cambiarEstado($id, $nuevoEstado);
            $mensajeExito = $nuevoEstado ? 'Categoría activada correctamente.' : 'Categoría inactivada correctamente.';
        }
    }
}

$categoriasPrincipales = $categoriaModel->listarPrincipales();
$listado = $categoriaModel->listarPorPadre($padreActualId);

$pageTitle = 'Gestión de Categorías';
require_once __DIR__ . '/../includes/admin/header.php';
require_once __DIR__ . '/../includes/admin/sidebar.php';
?>
<main class="admin-content">
  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
    <h1>
      <?php if ($padreActual): ?>
        Subcategorías de: <?= htmlspecialchars($padreActual['nombre']) ?>
      <?php else: ?>
        Categorías Principales
      <?php endif; ?>
    </h1>
    <?php if ($padreActual): ?>
      <a href="categorias.php" class="button button-outline">&larr; Volver a Categorías Principales</a>
    <?php endif; ?>
  </div>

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
    <h2><?= $categoriaEditar ? 'Modificar Categoría' : 'Nueva Categoría' ?></h2>
    <form method="POST" action="categorias.php<?= $padreActualId ? '?padre_id=' . $padreActualId : '' ?>" class="site-form" style="display:flex; gap:15px; align-items:flex-end; flex-wrap:wrap;">
      <input type="hidden" name="accion" value="guardar">
      <?php if ($categoriaEditar): ?>
        <input type="hidden" name="id_categoria" value="<?= (int)$categoriaEditar['id_categoria'] ?>">
      <?php endif; ?>

      <div class="form-field" style="flex:1; min-width:220px;">
        <label for="nombre">Nombre *</label>
        <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($formNombre) ?>" required maxlength="100">
      </div>

      <div class="form-field" style="flex:1; min-width:220px;">
        <label for="categoria_padre_id">Categoría Padre (Opcional)</label>
        <select id="categoria_padre_id" name="categoria_padre_id">
          <option value="">Ninguna (Categoría Principal)</option>
          <?php foreach ($categoriasPrincipales as $principal): ?>
            <?php if ($categoriaEditar && (int)$principal['id_categoria'] === (int)$categoriaEditar['id_categoria']) continue; ?>
            <option value="<?= (int)$principal['id_categoria'] ?>" <?= ($formPadreId !== null && (int)$formPadreId === (int)$principal['id_categoria']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($principal['nombre']) ?><?= !$principal['activo'] ? ' (Inactiva)' : '' ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div style="display:flex; gap:8px;">
        <button type="submit" class="button button-primary">
          <?= $categoriaEditar ? 'Actualizar' : 'Guardar' ?>
        </button>
        <?php if ($categoriaEditar): ?>
          <a href="categorias.php<?= $padreActualId ? '?padre_id=' . $padreActualId : '' ?>" class="button button-outline">Cancelar</a>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <div class="admin-card">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Nombre</th>
          <th><?= $padreActual ? 'Categoría Padre' : 'Subcategorías' ?></th>
          <th>Estado</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($listado)): ?>
          <tr>
            <td colspan="4" style="text-align:center; padding:20px;">No hay categorías registradas en este nivel.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($listado as $cat): ?>
            <tr>
              <td><strong><?= htmlspecialchars($cat['nombre']) ?></strong></td>
              <td>
                <?php if ($padreActual): ?>
                  <?= htmlspecialchars($padreActual['nombre']) ?>
                <?php else: ?>
                  <a href="categorias.php?padre_id=<?= (int)$cat['id_categoria'] ?>" class="button button-outline" style="padding:4px 10px; font-size:0.85rem;">
                    Ver Subcategorías (<?= (int)$cat['total_subcategorias'] ?>)
                  </a>
                <?php endif; ?>
              </td>
              <td>
                <?php if ((int)$cat['activo'] === 1): ?>
                  <span class="badge badge-success">Activo</span>
                <?php else: ?>
                  <span class="badge badge-danger" style="background:#dc3545; color:#fff;">Inactivo</span>
                <?php endif; ?>
              </td>
              <td class="admin-actions" style="display:flex; gap:8px; flex-wrap:wrap;">
                <a href="categorias.php?<?= $padreActualId ? 'padre_id=' . $padreActualId . '&' : '' ?>editar=<?= (int)$cat['id_categoria'] ?>" class="button button-outline">
                  Modificar
                </a>
                <form method="POST" action="categorias.php<?= $padreActualId ? '?padre_id=' . $padreActualId : '' ?>" style="margin:0;">
                  <input type="hidden" name="accion" value="toggle_estado">
                  <input type="hidden" name="id_categoria" value="<?= (int)$cat['id_categoria'] ?>">
                  <input type="hidden" name="nuevo_estado" value="<?= (int)$cat['activo'] === 1 ? 0 : 1 ?>">
                  <button type="submit" class="button <?= (int)$cat['activo'] === 1 ? 'button-outline' : 'button-primary' ?>">
                    <?= (int)$cat['activo'] === 1 ? 'Inactivar' : 'Activar' ?>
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