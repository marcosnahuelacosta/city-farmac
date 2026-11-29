<?php
require_once __DIR__ . '/../models/ProductoModel.php';
require_once __DIR__ . '/../models/CategoriaModel.php';
require_once __DIR__ . '/../models/MarcaModel.php';

$productoModel  = new ProductoModel();
$categoriaModel = new CategoriaModel();
$marcaModel     = new MarcaModel();

$errores = [];
$mensajeExito = '';

$categoriaFiltro = isset($_GET['categoria_id']) && is_numeric($_GET['categoria_id']) ? (int)$_GET['categoria_id'] : null;

$editandoId = isset($_GET['editar']) && is_numeric($_GET['editar']) ? (int)$_GET['editar'] : null;
$productoEditar = $editandoId ? $productoModel->obtenerPorId($editandoId) : null;

$form = [
    'nombre'       => $productoEditar['nombre'] ?? '',
    'precio'       => $productoEditar['precio'] ?? '',
    'categoria_id' => $productoEditar['categoria_id'] ?? '',
    'marca_id'     => $productoEditar['marca_id'] ?? '',
    'modelo'       => $productoEditar['modelo'] ?? '',
    'destacado'    => $productoEditar['destacado'] ?? 0,
    'descripcion'  => $productoEditar['descripcion'] ?? '',
    'imagen'       => $productoEditar['imagen'] ?? '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'guardar') {
        $id = isset($_POST['id_productos']) && is_numeric($_POST['id_productos']) ? (int)$_POST['id_productos'] : null;
        if ($id) {
            $editandoId = $id;
            $productoEditar = $productoModel->obtenerPorId($id);
        }

        $form = [
            'nombre'       => trim($_POST['nombre'] ?? ''),
            'precio'       => trim($_POST['precio'] ?? ''),
            'categoria_id' => $_POST['categoria_id'] ?? '',
            'marca_id'     => $_POST['marca_id'] ?? '',
            'modelo'       => trim($_POST['modelo'] ?? ''),
            'destacado'    => isset($_POST['destacado']) ? 1 : 0,
            'descripcion'  => trim($_POST['descripcion'] ?? ''),
            'imagen'       => $productoEditar['imagen'] ?? '',
        ];

        if ($form['nombre'] === '') {
            $errores[] = 'El nombre del producto es obligatorio.';
        }
        if ($form['modelo'] === '') {
            $errores[] = 'El modelo es obligatorio.';
        }
        if ($form['descripcion'] === '') {
            $errores[] = 'La descripción es obligatoria.';
        }

        if ($form['precio'] === '' || !is_numeric($form['precio']) || (float)$form['precio'] <= 0) {
            $errores[] = 'El precio debe ser un valor numérico mayor a 0.';
        }

        $catId = is_numeric($form['categoria_id']) ? (int)$form['categoria_id'] : 0;
        $marcaId = is_numeric($form['marca_id']) ? (int)$form['marca_id'] : 0;

        if ($catId <= 0 || !$categoriaModel->obtenerPorId($catId)) {
            $errores[] = 'Debés seleccionar una categoría válida.';
        }
        if ($marcaId <= 0 || !$marcaModel->obtenerPorId($marcaId)) {
            $errores[] = 'Debés seleccionar una marca válida.';
        }

        $tieneArchivoNuevo = isset($_FILES['imagen']) && $_FILES['imagen']['error'] !== UPLOAD_ERR_NO_FILE;

        if ($id === null && !$tieneArchivoNuevo) {
            $errores[] = 'La imagen es obligatoria al crear un producto.';
        }

        $rutaImagenFinal = $form['imagen'];

        if ($tieneArchivoNuevo) {
            if ($_FILES['imagen']['error'] !== UPLOAD_ERR_OK) {
                $errores[] = 'Ocurrió un error al subir la imagen.';
            } else {
                $pesoMaximo = 2 * 1024 * 1024; // 2 MB
                $tiposPermitidos = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mimeReal = $finfo->file($_FILES['imagen']['tmp_name']);

                if (!in_array($mimeReal, $tiposPermitidos, true)) {
                    $errores[] = 'Formato de imagen no válido. Solo se permiten JPG, PNG, WEBP o GIF.';
                } elseif ($_FILES['imagen']['size'] > $pesoMaximo) {
                    $errores[] = 'La imagen supera el peso máximo permitido de 2 MB.';
                } else {
                    $ext = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
                    $nombreArchivo = 'prod_' . uniqid() . '.' . strtolower($ext);
                    $directorioDestino = __DIR__ . '/../assets/uploads/productos/';

                    if (!is_dir($directorioDestino)) {
                        mkdir($directorioDestino, 0775, true);
                    }

                    if (move_uploaded_file($_FILES['imagen']['tmp_name'], $directorioDestino . $nombreArchivo)) {
                        // Guardamos ruta relativa desde la raíz del sitio
                        $rutaImagenFinal = 'assets/uploads/productos/' . $nombreArchivo;
                    } else {
                        $errores[] = 'No se pudo guardar la imagen en el servidor.';
                    }
                }
            }
        }

        if (empty($errores)) {
            $datosGuardar = [
                'nombre'       => $form['nombre'],
                'descripcion'  => $form['descripcion'],
                'modelo'       => $form['modelo'],
                'precio'       => (float)$form['precio'],
                'imagen'       => $rutaImagenFinal,
                'destacado'    => $form['destacado'],
                'categoria_id' => $catId,
                'marca_id'     => $marcaId,
            ];

            if ($id !== null) {
                $productoModel->actualizar($id, $datosGuardar);
                $mensajeExito = 'Producto actualizado correctamente.';
                $editandoId = null;
                $productoEditar = null;
            } else {
                $productoModel->crear($datosGuardar);
                $mensajeExito = 'Producto creado correctamente.';
            }

            $form = [
                'nombre' => '', 'precio' => '', 'categoria_id' => '', 'marca_id' => '',
                'modelo' => '', 'destacado' => 0, 'descripcion' => '', 'imagen' => ''
            ];
        }
    } elseif ($accion === 'toggle_estado') {
        $id = (int)($_POST['id_productos'] ?? 0);
        $nuevoEstado = (int)($_POST['nuevo_estado'] ?? 0);
        if ($id > 0) {
            $productoModel->cambiarEstado($id, $nuevoEstado);
            $mensajeExito = $nuevoEstado ? 'Producto activado correctamente.' : 'Producto inactivado correctamente.';
        }
    }
}

$categoriasLista = $categoriaModel->listarTodasConPadre();
$marcasLista     = $marcaModel->listarTodas();
$productos       = $productoModel->listarAdmin($categoriaFiltro);

$pageTitle = 'Gestión de Productos';
require_once __DIR__ . '/../includes/admin/header.php';
require_once __DIR__ . '/../includes/admin/sidebar.php';
?>
<main class="admin-content">
  <h1>Gestión de Productos</h1>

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
    <h2><?= $productoEditar ? 'Modificar Producto #' . (int)$productoEditar['id_productos'] : 'Alta de Producto' ?></h2>
    <form method="POST" action="productos.php<?= $categoriaFiltro ? '?categoria_id=' . $categoriaFiltro : '' ?>" enctype="multipart/form-data" class="site-form" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:15px;">
      <input type="hidden" name="accion" value="guardar">
      <?php if ($productoEditar): ?>
        <input type="hidden" name="id_productos" value="<?= (int)$productoEditar['id_productos'] ?>">
      <?php endif; ?>

      <div class="form-field">
        <label for="nombre">Nombre *</label>
        <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($form['nombre']) ?>" required maxlength="150">
      </div>

      <div class="form-field">
        <label for="precio">Precio ($) *</label>
        <input type="number" id="precio" name="precio" step="0.01" min="0.01" value="<?= htmlspecialchars((string)$form['precio']) ?>" required>
      </div>

      <div class="form-field">
        <label for="categoria_id">Categoría / Subcategoría *</label>
        <select id="categoria_id" name="categoria_id" required>
          <option value="">Seleccionar...</option>
          <?php foreach ($categoriasLista as $cat): ?>
            <option value="<?= (int)$cat['id_categoria'] ?>" <?= ((int)$form['categoria_id'] === (int)$cat['id_categoria']) ? 'selected' : '' ?>>
              <?= $cat['padre_nombre'] ? htmlspecialchars($cat['padre_nombre'] . ' > ' . $cat['nombre']) : htmlspecialchars($cat['nombre']) ?>
              <?= !$cat['activo'] ? ' (Inactiva)' : '' ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-field">
        <label for="marca_id">Marca *</label>
        <select id="marca_id" name="marca_id" required>
          <option value="">Seleccionar...</option>
          <?php foreach ($marcasLista as $marca): ?>
            <option value="<?= (int)$marca['id_marcas'] ?>" <?= ((int)$form['marca_id'] === (int)$marca['id_marcas']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($marca['nombre']) ?><?= !$marca['activo'] ? ' (Inactiva)' : '' ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-field">
        <label for="modelo">Modelo *</label>
        <input type="text" id="modelo" name="modelo" value="<?= htmlspecialchars($form['modelo']) ?>" required maxlength="100">
      </div>

      <div class="form-field">
        <label for="imagen">Imagen <?= $productoEditar ? '(Opcional para reemplazar)' : '*' ?></label>
        <input type="file" id="imagen" name="imagen" accept="image/jpeg,image/png,image/webp,image/gif" <?= $productoEditar ? '' : 'required' ?>>
        <?php if (!empty($form['imagen'])): ?>
          <?php $srcPreview = str_starts_with($form['imagen'], 'http') ? $form['imagen'] : '../' . $form['imagen']; ?>
          <small style="display:block; margin-top:5px;">
            Actual: <a href="<?= htmlspecialchars($srcPreview) ?>" target="_blank">Ver imagen cargada</a>
          </small>
        <?php endif; ?>
      </div>

      <div class="form-field" style="grid-column: 1/-1;">
        <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer;">
          <input type="checkbox" name="destacado" value="1" <?= !empty($form['destacado']) ? 'checked' : '' ?>>
          Marcar como producto destacado
        </label>
      </div>

      <div class="form-field" style="grid-column: 1/-1;">
        <label for="descripcion">Descripción *</label>
        <textarea id="descripcion" name="descripcion" rows="3" required><?= htmlspecialchars($form['descripcion']) ?></textarea>
      </div>

      <div style="grid-column: 1/-1; display:flex; gap:10px;">
        <button type="submit" class="button button-primary">
          <?= $productoEditar ? 'Actualizar Producto' : 'Guardar Producto' ?>
        </button>
        <?php if ($productoEditar): ?>
          <a href="productos.php<?= $categoriaFiltro ? '?categoria_id=' . $categoriaFiltro : '' ?>" class="button button-outline">Cancelar Edición</a>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <div class="admin-card">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px; margin-bottom:15px;">
      <h2 style="margin:0;">Listado de Productos (<?= count($productos) ?>)</h2>
      <form method="GET" action="productos.php" style="display:flex; gap:10px; align-items:center;">
        <label for="filtro_cat" style="font-weight:600;">Filtrar por categoría:</label>
        <select id="filtro_cat" name="categoria_id" onchange="this.form.submit()" style="padding:6px 10px; border-radius:4px; border:1px solid #ccc;">
          <option value="">Todas las categorías</option>
          <?php foreach ($categoriasLista as $cat): ?>
            <option value="<?= (int)$cat['id_categoria'] ?>" <?= ($categoriaFiltro === (int)$cat['id_categoria']) ? 'selected' : '' ?>>
              <?= $cat['padre_nombre'] ? htmlspecialchars($cat['padre_nombre'] . ' > ' . $cat['nombre']) : htmlspecialchars($cat['nombre']) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <?php if ($categoriaFiltro): ?>
          <a href="productos.php" class="button button-outline" style="padding:6px 10px;">Limpiar</a>
        <?php endif; ?>
      </form>
    </div>

    <div style="overflow-x:auto;">
      <table class="admin-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Producto</th>
            <th>Categoría</th>
            <th>Marca</th>
            <th>Precio</th>
            <th>Estado</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($productos)): ?>
            <tr>
              <td colspan="7" style="text-align:center; padding:20px;">No se encontraron productos para el filtro seleccionado.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($productos as $prod): ?>
              <tr>
                <td><?= (int)$prod['id_productos'] ?></td>
                <td>
                  <strong><?= htmlspecialchars($prod['nombre']) ?></strong>
                  <?php if ((int)$prod['destacado'] === 1): ?>
                    <span class="badge" style="background:#ffc107; color:#212529; font-size:0.75rem; margin-left:4px;">Destacado</span>
                  <?php endif; ?>
                  <br><small style="color:#666;">Modelo: <?= htmlspecialchars($prod['modelo']) ?></small>
                </td>
                <td>
                  <?= $prod['categoria_padre_nombre'] ? htmlspecialchars($prod['categoria_padre_nombre'] . ' > ') : '' ?>
                  <?= htmlspecialchars($prod['categoria_nombre']) ?>
                </td>
                <td><?= htmlspecialchars($prod['marca_nombre']) ?></td>
                <td>$<?= number_format((float)$prod['precio'], 2, ',', '.') ?></td>
                <td>
                  <?php if ((int)$prod['activo'] === 1): ?>
                    <span class="badge badge-success">Activo</span>
                  <?php else: ?>
                    <span class="badge badge-danger" style="background:#dc3545; color:#fff;">Inactivo</span>
                  <?php endif; ?>
                </td>
                <td class="admin-actions" style="display:flex; gap:6px; flex-wrap:wrap;">
                  <a href="productos.php?<?= $categoriaFiltro ? 'categoria_id=' . $categoriaFiltro . '&' : '' ?>editar=<?= (int)$prod['id_productos'] ?>" class="button button-outline">
                    Modificar
                  </a>
                  <a href="comentarios.php?producto_id=<?= (int)$prod['id_productos'] ?>" class="button button-outline">
                    Comentarios (<?= (int)$prod['total_comentarios'] ?>)
                  </a>
                  <form method="POST" action="productos.php<?= $categoriaFiltro ? '?categoria_id=' . $categoriaFiltro : '' ?>" style="margin:0;">
                    <input type="hidden" name="accion" value="toggle_estado">
                    <input type="hidden" name="id_productos" value="<?= (int)$prod['id_productos'] ?>">
                    <input type="hidden" name="nuevo_estado" value="<?= (int)$prod['activo'] === 1 ? 0 : 1 ?>">
                    <button type="submit" class="button <?= (int)$prod['activo'] === 1 ? 'button-outline' : 'button-primary' ?>">
                      <?= (int)$prod['activo'] === 1 ? 'Inactivar' : 'Activar' ?>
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