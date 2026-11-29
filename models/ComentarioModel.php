<?php
require_once __DIR__ . '/../config/database.php';

class ComentarioModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function listarAdmin(?string $estado = null, ?int $productoId = null): array {
        $sql = "SELECT com.*, p.nombre AS producto_nombre
                FROM comentarios com
                INNER JOIN productos p ON com.producto_id = p.id_productos
                WHERE 1=1 ";
        $params = [];

        if ($estado === 'aprobados') {
            $sql .= "AND com.aprobado = 1 ";
        } elseif ($estado === 'pendientes') {
            $sql .= "AND com.aprobado = 0 ";
        }

        if ($productoId !== null && $productoId > 0) {
            $sql .= "AND com.producto_id = :producto_id ";
            $params[':producto_id'] = $productoId;
        }

        $sql .= "ORDER BY com.fecha_creacion DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function cambiarAprobacion(int $id, int $aprobado): bool {
        $stmt = $this->db->prepare("UPDATE comentarios SET aprobado = :aprobado WHERE id_comentario = :id");
        return $stmt->execute([
            ':aprobado' => $aprobado ? 1 : 0,
            ':id'       => $id
        ]);
    }

    public function listarAprobadosPorProducto(int $productoId): array {
        $sql = "SELECT id_comentario, email, comentario, ranking, fecha_creacion
                FROM comentarios
                WHERE producto_id = :producto_id AND aprobado = 1
                ORDER BY fecha_creacion DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':producto_id' => $productoId]);
        return $stmt->fetchAll();
    }
}