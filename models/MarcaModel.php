<?php
require_once __DIR__ . '/../config/database.php';

class MarcaModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function listarTodas(): array {
        return $this->db->query("SELECT * FROM marcas ORDER BY nombre ASC")->fetchAll();
    }

    public function listarActivas(): array {
        return $this->db->query("SELECT * FROM marcas WHERE activo = 1 ORDER BY nombre ASC")->fetchAll();
    }

    public function obtenerPorId(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM marcas WHERE id_marcas = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function existeNombre(string $nombre, ?int $excluirId = null): bool {
        $sql = "SELECT COUNT(*) FROM marcas WHERE LOWER(nombre) = LOWER(:nombre)";
        $params = [':nombre' => trim($nombre)];

        if ($excluirId !== null) {
            $sql .= " AND id_marcas != :excluir_id";
            $params[':excluir_id'] = $excluirId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function crear(string $nombre): bool {
        $stmt = $this->db->prepare("INSERT INTO marcas (nombre, activo) VALUES (:nombre, 1)");
        return $stmt->execute([':nombre' => trim($nombre)]);
    }

    public function actualizar(int $id, string $nombre): bool {
        $stmt = $this->db->prepare("UPDATE marcas SET nombre = :nombre WHERE id_marcas = :id");
        return $stmt->execute([
            ':nombre' => trim($nombre),
            ':id'     => $id
        ]);
    }

    public function cambiarEstado(int $id, int $activo): bool {
        $stmt = $this->db->prepare("UPDATE marcas SET activo = :activo WHERE id_marcas = :id");
        return $stmt->execute([
            ':activo' => $activo ? 1 : 0,
            ':id'     => $id
        ]);
    }
}