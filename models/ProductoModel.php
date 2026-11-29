<?php
require_once __DIR__ . '/../config/database.php';

class ProductoModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function listarAdmin(?int $categoriaFiltro = null): array {
        $sql = "SELECT p.*, 
                       c.nombre AS categoria_nombre, 
                       cp.nombre AS categoria_padre_nombre,
                       m.nombre AS marca_nombre,
                       (SELECT COUNT(*) FROM comentarios com WHERE com.producto_id = p.id_productos) AS total_comentarios
                FROM productos p
                INNER JOIN categorias c ON p.categoria_id = c.id_categoria
                LEFT JOIN categorias cp ON c.categoria_padre_id = cp.id_categoria
                INNER JOIN marcas m ON p.marca_id = m.id_marcas
                WHERE 1=1 ";
        $params = [];

        if ($categoriaFiltro !== null && $categoriaFiltro > 0) {
            $sql .= "AND (p.categoria_id = :cat_id OR c.categoria_padre_id = :padre_id) ";
            $params[':cat_id'] = $categoriaFiltro;
            $params[':padre_id'] = $categoriaFiltro;
        }

        $sql .= "ORDER BY p.id_productos DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function obtenerPorId(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM productos WHERE id_productos = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function crear(array $datos): bool {
        $sql = "INSERT INTO productos (nombre, descripcion, modelo, precio, imagen, destacado, activo, categoria_id, marca_id)
                VALUES (:nombre, :descripcion, :modelo, :precio, :imagen, :destacado, 1, :categoria_id, :marca_id)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre'       => trim($datos['nombre']),
            ':descripcion'  => trim($datos['descripcion']),
            ':modelo'       => trim($datos['modelo']),
            ':precio'       => $datos['precio'],
            ':imagen'       => $datos['imagen'],
            ':destacado'    => !empty($datos['destacado']) ? 1 : 0,
            ':categoria_id' => (int)$datos['categoria_id'],
            ':marca_id'     => (int)$datos['marca_id'],
        ]);
    }

    public function actualizar(int $id, array $datos): bool {
        $sql = "UPDATE productos 
                SET nombre = :nombre, 
                    descripcion = :descripcion, 
                    modelo = :modelo, 
                    precio = :precio, 
                    imagen = :imagen, 
                    destacado = :destacado, 
                    categoria_id = :categoria_id, 
                    marca_id = :marca_id
                WHERE id_productos = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre'       => trim($datos['nombre']),
            ':descripcion'  => trim($datos['descripcion']),
            ':modelo'       => trim($datos['modelo']),
            ':precio'       => $datos['precio'],
            ':imagen'       => $datos['imagen'],
            ':destacado'    => !empty($datos['destacado']) ? 1 : 0,
            ':categoria_id' => (int)$datos['categoria_id'],
            ':marca_id'     => (int)$datos['marca_id'],
            ':id'           => $id,
        ]);
    }

    public function cambiarEstado(int $id, int $activo): bool {
        $stmt = $this->db->prepare("UPDATE productos SET activo = :activo WHERE id_productos = :id");
        return $stmt->execute([
            ':activo' => $activo ? 1 : 0,
            ':id'     => $id
        ]);
    }

    // PÚBLICO: Condición base de visibilidad (producto, marca, categoría y categoría padre activos)
    private function getCondicionVisibilidad(): string {
        return " p.activo = 1 
                 AND m.activo = 1 
                 AND c.activo = 1 
                 AND (c.categoria_padre_id IS NULL OR cp.activo = 1) ";
    }

    public function obtenerDestacadosHome(): array {
        $sql = "SELECT p.*, 
                       c.nombre AS categoria_nombre,
                       m.nombre AS marca_nombre,
                       COALESCE(AVG(CASE WHEN com.aprobado = 1 THEN com.ranking END), 0) AS ranking_promedio,
                       COUNT(CASE WHEN com.aprobado = 1 THEN com.id_comentario END) AS total_reviews
                FROM productos p
                INNER JOIN categorias c ON p.categoria_id = c.id_categoria
                LEFT JOIN categorias cp ON c.categoria_padre_id = cp.id_categoria
                INNER JOIN marcas m ON p.marca_id = m.id_marcas
                LEFT JOIN comentarios com ON com.producto_id = p.id_productos
                WHERE " . $this->getCondicionVisibilidad() . "
                GROUP BY p.id_productos
                ORDER BY p.destacado DESC, ranking_promedio DESC
                LIMIT 10";

        $candidatos = $this->db->query($sql)->fetchAll();
        shuffle($candidatos);
        return array_slice($candidatos, 0, 6);
    }

    public function listarPublico(?int $categoriaId = null, ?int $marcaId = null, string $orden = 'relevancia'): array {
        $sql = "SELECT p.*, 
                       c.nombre AS categoria_nombre,
                       c.categoria_padre_id,
                       cp.nombre AS categoria_padre_nombre,
                       m.nombre AS marca_nombre,
                       COALESCE(AVG(CASE WHEN com.aprobado = 1 THEN com.ranking END), 0) AS ranking_promedio,
                       COUNT(CASE WHEN com.aprobado = 1 THEN com.id_comentario END) AS total_reviews
                FROM productos p
                INNER JOIN categorias c ON p.categoria_id = c.id_categoria
                LEFT JOIN categorias cp ON c.categoria_padre_id = cp.id_categoria
                INNER JOIN marcas m ON p.marca_id = m.id_marcas
                LEFT JOIN comentarios com ON com.producto_id = p.id_productos
                WHERE " . $this->getCondicionVisibilidad();

        $params = [];

        if ($categoriaId !== null && $categoriaId > 0) {
            $sql .= " AND (p.categoria_id = :cat_id OR c.categoria_padre_id = :padre_id) ";
            $params[':cat_id'] = $categoriaId;
            $params[':padre_id'] = $categoriaId;
        }

        if ($marcaId !== null && $marcaId > 0) {
            $sql .= " AND p.marca_id = :marca_id ";
            $params[':marca_id'] = $marcaId;
        }

        $sql .= " GROUP BY p.id_productos ";

        $orderBy = match ($orden) {
            'precio_asc'  => 'p.destacado DESC, p.precio ASC',
            'precio_desc' => 'p.destacado DESC, p.precio DESC',
            'nombre_asc'  => 'p.destacado DESC, p.nombre ASC',
            'ranking'     => 'p.destacado DESC, ranking_promedio DESC, p.nombre ASC',
            default       => 'p.destacado DESC, p.id_productos DESC',
        };

        $sql .= " ORDER BY " . $orderBy;

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function obtenerDetallePublico(int $id): ?array {
        $sql = "SELECT p.*, 
                       c.nombre AS categoria_nombre,
                       c.id_categoria AS subcategoria_id,
                       cp.id_categoria AS padre_id,
                       cp.nombre AS categoria_padre_nombre,
                       m.nombre AS marca_nombre,
                       COALESCE(AVG(CASE WHEN com.aprobado = 1 THEN com.ranking END), 0) AS ranking_promedio,
                       COUNT(CASE WHEN com.aprobado = 1 THEN com.id_comentario END) AS total_reviews
                FROM productos p
                INNER JOIN categorias c ON p.categoria_id = c.id_categoria
                LEFT JOIN categorias cp ON c.categoria_padre_id = cp.id_categoria
                INNER JOIN marcas m ON p.marca_id = m.id_marcas
                LEFT JOIN comentarios com ON com.producto_id = p.id_productos
                WHERE p.id_productos = :id AND " . $this->getCondicionVisibilidad() . "
                GROUP BY p.id_productos";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}