<?php
require_once __DIR__ . '/../models/ComentarioModel.php';
require_once __DIR__ . '/../models/ProductoModel.php';

$comentarioModel = new ComentarioModel();
$productoModel   = new ProductoModel();

$mensajeExito = '';

$estadoFiltro   = $_GET['estado'] ?? 'todos';
if (!in_array($estadoFiltro, ['todos', 'aprobados', 'pendientes'], true)) {
    $estadoFiltro = 'todos';
}

$productoFiltro = isset($_GET['producto_id']) && is_numeric($_GET['producto_id']) ? (int)$_GET['producto_id'] : null;
$productoInfo   = $productoFiltro ? $productoModel->obtenerPorId($productoFiltro) : null;
if ($productoFiltro && !$productoInfo) {
    $productoFiltro = null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    if ($accion === 'moderar') {
        $id = (int)($_POST['id_comentario'] ?? 0);
        $aprobar = (int)($_POST['aprobar'] ?? 0);
        if ($id > 0) {
            $comentarioModel->cambiarAprobacion($id, $aprobar);
            $mensajeExito = $aprobar ? 'Comentario aprobado y visible en el sitio público.' : 'Comentario desaprobado y ocultado del sitio público.';
        }
    }
}

$comentarios = $comentarioModel->listarAdmin($estadoFiltro, $productoFiltro);

$queryParams = [];
if ($estadoFiltro !== 'todos') {
    $queryParams['estado'] = $estadoFiltro;
}
if ($productoFiltro) {
    $queryParams['producto_id'] = $productoFiltro;
}
$queryString = !empty($queryParams) ? '?' . http_build_query($queryParams) : '';

$pageTitle = 'Moderación de Comentarios';
require_once __DIR__ . '/../includes/admin/header.php';
require_once __DIR__ . '/../includes/admin/sidebar.php';
?>
<main class="admin-content">
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:15px;">
    <h1>
      Moderación de Comentarios
      <?php if ($productoInfo): ?>
        <small style="font-size:1rem; font-weight:normal; color:#555;">— Producto: <?= htmlspecialchars($productoInfo['nombre']) ?></small>
      <?php endif; ?>
    </h1>
    <?php if ($productoInfo): ?>
      <div style="display:flex; gap:8px;">
        <a href="comentarios.php" class="button button-outline">Ver todos los comentarios</a>
        <a href="productos.php" class="button button-outline">&larr; Volver a Productos</a>
      </div>
    <?php endif; ?>
  </div>

  <?php if ($mensajeExito !== ''): ?>
    <div class="alert alert-success" style="background:#d4edda; color:#155724; padding:12px 16px; border-radius:6px; margin-bottom:16px; border:1px solid #c3e6cb;">
      <?= htmlspecialchars($mensajeExito) ?>
    </div>
  <?php endif; ?>

  <div class="admin-card">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:15px;">
      <div style="display:flex; gap:8px; flex-wrap:wrap;">
        <?php $baseProd = $productoFiltro ? '&producto_id=' . $productoFiltro : ''; ?>
        <a href="comentarios.php?estado=todos<?= $baseProd ?>" class="button <?= $estadoFiltro === 'todos' ? 'button-primary' : 'button-outline' ?>">
          Todos
        </a>
        <a href="comentarios.php?estado=aprobados<?= $baseProd ?>" class="button <?= $estadoFiltro === 'aprobados' ? 'button-primary' : 'button-outline' ?>">
          Aprobados (Activos)
        </a>
        <a href="comentarios.php?estado=pendientes<?= $baseProd ?>" class="button <?= $estadoFiltro === 'pendientes' ? 'button-primary' : 'button-outline' ?>">
          Pendientes (Inactivos)
        </a>
      </div>
      <span>Mostrando <strong><?= count($comentarios) ?></strong> comentario(s)</span>
    </div>

    <div style="overflow-x:auto;">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Producto</th>
            <th>Ranking</th>
            <th>Comentario</th>
            <th>Fecha</th>
            <th>Estado</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($comentarios)): ?>
            <tr>
              <td colspan="6" style="text-align:center; padding:20px;">No hay comentarios para el filtro seleccionado.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($comentarios as $com): ?>
              <tr>
                <td>
                  <strong><?= htmlspecialchars($com['producto_nombre']) ?></strong><br>
                  <small style="color:#666;"><?= htmlspecialchars($com['email']) ?></small>
                </td>
                <td><strong><?= (int)$com['ranking'] ?>/5</strong></td>
                <td><?= nl2br(htmlspecialchars($com['comentario'])) ?></td>
                <td><?= date('d/m/Y H:i', strtotime($com['fecha_creacion'])) ?></td>
                <td>
                  <?php if ((int)$com['aprobado'] === 1): ?>
                    <span class="badge badge-success">Aprobado</span>
                  <?php else: ?>
                    <span class="badge badge-danger" style="background:#dc3545; color:#fff;">Pendiente</span>
                  <?php endif; ?>
                </td>
                <td class="admin-actions">
                  <form method="POST" action="comentarios.php<?= htmlspecialchars($queryString) ?>" style="margin:0;">
                    <input type="hidden" name="accion" value="moderar">
                    <input type="hidden" name="id_comentario" value="<?= (int)$com['id_comentario'] ?>">
                    <input type="hidden" name="aprobar" value="<?= (int)$com['aprobado'] === 1 ? 0 : 1 ?>">
                    <button type="submit" class="button <?= (int)$com['aprobado'] === 1 ? 'button-outline' : 'button-primary' ?>">
                      <?= (int)$com['aprobado'] === 1 ? 'Desaprobar' : 'Aprobar' ?>
                    </button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
<?php require_once __DIR__ . '/../includes/admin/footer.php'; ?>