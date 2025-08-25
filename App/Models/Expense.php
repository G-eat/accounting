<?php
namespace App\Models;

use Core\Database;
use PDO;

class Expense {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function allByUser($userId): array {
        $stmt = $this->db->prepare("
            SELECT e.*, c.name AS category_name
            FROM expenses e
            JOIN categories c ON e.category_id = c.id
            WHERE e.user_id = ?
            ORDER BY e.date DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($userId, $categoryId, $description, $amount, $date): int {
        $stmt = $this->db->prepare("
            INSERT INTO expenses (user_id, category_id, description, amount, date)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$userId, $categoryId, $description, $amount, $date]);
        return $this->db->lastInsertId();
    }

    public function update($id, $categoryId, $description, $amount, $date, $userId): bool {
        $stmt = $this->db->prepare("
            UPDATE expenses 
            SET category_id = ?, description = ?, amount = ?, date = ? 
            WHERE id = ? AND user_id = ?
        ");
        return $stmt->execute([$categoryId, $description, $amount, $date, $id, $userId]);
    }

    public function delete($id, $userId): bool {
        $stmt = $this->db->prepare("DELETE FROM expenses WHERE id = ? AND user_id = ?");
        return $stmt->execute([$id, $userId]);
    }

    public function find($id, $userId): ?array {
        $stmt = $this->db->prepare("
            SELECT e.*, c.name AS category_name
            FROM expenses e
            JOIN categories c ON e.category_id = c.id
            WHERE e.id = ? AND e.user_id = ?
        ");
        $stmt->execute([$id, $userId]);
        $expense = $stmt->fetch();
        return $expense ?: null;
    }

    public function getFiltered(array $filters = [], int $limit = 10, int $offset = 0): array {
        $userId = $filters['user_id'] ?? 0;
        $params = [$userId];
        $sql = "
            SELECT e.*, c.name AS category_name
            FROM expenses e
            JOIN categories c ON e.category_id = c.id
            WHERE e.user_id = ?
        ";

        // Filters
        if (!empty($filters['category_id'])) {
            $sql .= " AND e.category_id = ?";
            $params[] = $filters['category_id'];
        }

        if (!empty($filters['date_from'])) {
            $sql .= " AND e.date >= ?";
            $params[] = $filters['date_from'];
        }

        if (!empty($filters['date_to'])) {
            $sql .= " AND e.date <= ?";
            $params[] = $filters['date_to'];
        }

        if (!empty($filters['amount_min'])) {
            $sql .= " AND e.amount >= ?";
            $params[] = $filters['amount_min'];
        }

        if (!empty($filters['amount_max'])) {
            $sql .= " AND e.amount <= ?";
            $params[] = $filters['amount_max'];
        }

        $sql .= " ORDER BY e.date DESC LIMIT " . intval($limit) . " OFFSET " . intval($offset);

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countFiltered(array $filters = []): int {
        $userId = $filters['user_id'] ?? 0;
        $params = [$userId];
        $sql = "SELECT COUNT(*) as cnt FROM expenses WHERE user_id = ?";

        if (!empty($filters['category_id'])) {
            $sql .= " AND category_id = ?";
            $params[] = $filters['category_id'];
        }

        if (!empty($filters['date_from'])) {
            $sql .= " AND date >= ?";
            $params[] = $filters['date_from'];
        }

        if (!empty($filters['date_to'])) {
            $sql .= " AND date <= ?";
            $params[] = $filters['date_to'];
        }

        if (!empty($filters['amount_min'])) {
            $sql .= " AND amount >= ?";
            $params[] = $filters['amount_min'];
        }

        if (!empty($filters['amount_max'])) {
            $sql .= " AND amount <= ?";
            $params[] = $filters['amount_max'];
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return (int)$row['cnt'];
    }


    public function getReport(array $filters = []): array
    {
        $userId = $filters['user_id'] ?? 0;
        $params = [$userId];

        $sql = "
            SELECT e.*, c.name AS category_name
            FROM expenses e
            JOIN categories c ON e.category_id = c.id
            WHERE e.user_id = ?
        ";

        if (!empty($filters['category_id'])) {
            $sql .= " AND e.category_id = ?";
            $params[] = $filters['category_id'];
        }
        if (!empty($filters['date_from'])) {
            $sql .= " AND e.date >= ?";
            $params[] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $sql .= " AND e.date <= ?";
            $params[] = $filters['date_to'];
        }
        if (!empty($filters['amount_min'])) {
            $sql .= " AND e.amount >= ?";
            $params[] = $filters['amount_min'];
        }
        if (!empty($filters['amount_max'])) {
            $sql .= " AND e.amount <= ?";
            $params[] = $filters['amount_max'];
        }

        $sql .= " ORDER BY c.name, e.date DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        // Group expenses by category & calculate totals
        $expensesByCategory = [];
        $totalsPerCategory = [];
        $overallTotal = 0;

        foreach ($rows as $row) {
            $category = $row['category_name'];
            $expensesByCategory[$category][] = $row;
            $totalsPerCategory[$category] = ($totalsPerCategory[$category] ?? 0) + $row['amount'];
            $overallTotal += $row['amount'];
        }

        return [
            'totalsPerCategory'  => $totalsPerCategory,
            'expensesByCategory' => $expensesByCategory,
            'overallTotal'       => $overallTotal,
            'filters'            => $filters
        ];
    }
}
