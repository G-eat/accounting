<?php
namespace App\Models;

use Core\Database;
use PDO;

class Category {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function allByUser($userId): array {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE user_id = ? ORDER BY id DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($userId, $name): int {
        $stmt = $this->db->prepare("INSERT INTO categories (user_id, name) VALUES (?, ?)");
        $stmt->execute([$userId, $name]);
        return $this->db->lastInsertId();
    }

    public function find($id, $userId): ?array {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $userId]);
        return $stmt->fetch() ?: null;
    }

    public function update($id, $name, $userId): bool {
        $stmt = $this->db->prepare("UPDATE categories SET name = ? WHERE id = ? AND user_id = ?");
        return $stmt->execute([$name, $id, $userId]);
    }

    public function delete($id, $userId): bool {
        $stmt = $this->db->prepare("DELETE FROM categories WHERE id = ? AND user_id = ?");
        return $stmt->execute([$id, $userId]);
    }

}
