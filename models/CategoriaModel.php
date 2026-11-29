<?php
require_once __DIR__ . '/../config/database.php';

class CategoriaModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // Listado de principales (padre_id IS NULL) o subcategorías de un padre
    public function listarPorPadre(?int $padreId = null): array {
        if ($padreId === null) {
            $sql = "SELECT c.*, 
                           (SELECT COUNT(*) FROM categorias sub WHERE sub.categoria_padre_id = c.id_categoria) AS total_subcategorias
                    FROM categorias c 
                    WHERE c.categoria_padre_id IS NULL 
                    ORDER BY c.nombre ASC";
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll();
        }

        $sql = "SELECT c.* 
                FROM categorias c 
                WHERE c.categoria_padre_id = :padre_id 
                ORDER BY c.nombre ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':padre_id' => $padreId]);
        return $stmt->fetchAll();
    }

    // Obtener todas las principales (para selects de alta/edición)
    public function listarPrincipales(): array {
        $stmt = $this->db->query("SELECT id_categoria, nombre, activo FROM categorias WHERE categoria_padre_id IS NULL ORDER BY nombre ASC");
        return $stmt->fetchAll();
    }

    // Obtener todas las subcategorías activas o todas para filtros del admin
    public function listarTodasConPadre(): array {
        $sql = "SELECT c.id_categoria, c.nombre, c.categoria_padre_id, c.activo, p.nombre AS padre_nombre
                FROM categorias c
                LEFT JOIN categorias p ON c.categoria_padre_id = p.id_categoria
                ORDER BY COALESCE(p.nombre, c.nombre), c.categoria_padre_id IS NOT NULL, c.nombre";
        return $this->db->query($sql)->fetchAll();
    }

    public function obtenerPorId(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM categorias WHERE id_categoria = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    // Validar nombre no repetido dentro del mismo padre
    public function existeNombreEnPadre(string $nombre, ?int $padreId, ?int $excluirId = null): bool {
        $sql = "SELECT COUNT(*) FROM categorias WHERE LOWER(nombre) = LOWER(:nombre) ";
        $params = [':nombre' => trim($nombre)];

        if ($padreId === null) {
            $sql .= "AND categoria_padre_id IS NULL ";
        } else {
            $sql .= "AND categoria_padre_id = :padre_id ";
            $params[':padre_id'] = $padreId;
        }

        if ($excluirId !== null) {
            $sql .= "AND id_categoria != :excluir_id ";
            $params[':excluir_id'] = $excluirId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function crear(string $nombre, ?int $padreId): bool {
        $stmt = $this->db->prepare("INSERT INTO categorias (nombre, categoria_padre_id, activo) VALUES (:nombre, :padre_id, 1)");
        return $stmt->execute([
            ':nombre'   => trim($nombre),
            ':padre_id' => $padreId
        ]);
    }

    public function actualizar(int $id, string $nombre, ?int $padreId): bool {
        $stmt = $this->db->prepare("UPDATE categorias SET nombre = :nombre, categoria_padre_id = :padre_id WHERE id_categoria = :id");
        return $stmt->execute([
            ':nombre'   => trim($nombre),
            ':padre_id' => $padreId,
            ':id'       => $id
        ]);
    }

    public function cambiarEstado(int $id, int $activo): bool {
        $stmt = $this->db->prepare("UPDATE categorias SET activo = :activo WHERE id_categoria = :id");
        return $stmt->execute([
            ':activo' => $activo ? 1 : 0,
            ':id'     => $id
        ]);
    }

    // Sitio público: menú jerárquico solo de categorías y subcategorías activas
    public function obtenerMenuPublico(): array {
        $sql = "SELECT id_categoria, nombre, categoria_padre_id 
                FROM categorias 
                WHERE activo = 1 
                ORDER BY nombre ASC";
        $todas = $this->db->query($sql)->fetchAll();

        $menu = [];
        foreach ($todas as $cat) {
            if ($cat['categoria_padre_id'] === null) {
                $cat['subcategorias'] = [];
                $menu[$cat['id_categoria']] = $cat;
            }
        }

        foreach ($todas as $cat) {
            if ($cat['categoria_padre_id'] !== null && isset($menu[$cat['categoria_padre_id']])) {
                $menu[$cat['categoria_padre_id']]['subcategorias'][] = $cat;
            }
        }

        return array_values($menu);
    }
}