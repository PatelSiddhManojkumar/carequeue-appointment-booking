<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Appointment
{
    public const STATUSES = ['Pending', 'Approved', 'Rejected', 'Rescheduled'];

    public static function create(array $data): int
    {
        $sql = 'INSERT INTO appointments
            (user_id, name, email, phone, preferred_datetime, reason, status, created_at)
            VALUES (:user_id, :name, :email, :phone, :preferred_datetime, :reason, "Pending", NOW())';

        $pdo = Database::connection();
        $pdo->prepare($sql)->execute([
            'user_id' => $data['user_id'],
            'name' => trim($data['name']),
            'email' => strtolower(trim($data['email'])),
            'phone' => trim($data['phone']),
            'preferred_datetime' => str_replace('T', ' ', $data['preferred_datetime']) . ':00',
            'reason' => trim($data['reason']),
        ]);

        return (int) $pdo->lastInsertId();
    }

    public static function forUser(int $userId): array
    {
        $statement = Database::connection()->prepare('SELECT * FROM appointments WHERE user_id = :user_id ORDER BY created_at DESC');
        $statement->execute(['user_id' => $userId]);

        return $statement->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $statement = Database::connection()->prepare('SELECT a.*, u.name AS customer_name FROM appointments a JOIN users u ON u.id = a.user_id WHERE a.id = :id');
        $statement->execute(['id' => $id]);
        $appointment = $statement->fetch();

        return $appointment ?: null;
    }

    public static function findForUser(int $id, int $userId): ?array
    {
        $statement = Database::connection()->prepare('SELECT * FROM appointments WHERE id = :id AND user_id = :user_id LIMIT 1');
        $statement->execute(['id' => $id, 'user_id' => $userId]);
        $appointment = $statement->fetch();

        return $appointment ?: null;
    }

    public static function dashboardCounts(): array
    {
        $pdo = Database::connection();

        return [
            'total' => (int) $pdo->query('SELECT COUNT(*) FROM appointments')->fetchColumn(),
            'today' => (int) $pdo->query('SELECT COUNT(*) FROM appointments WHERE DATE(preferred_datetime) = CURDATE()')->fetchColumn(),
            'pending' => (int) $pdo->query('SELECT COUNT(*) FROM appointments WHERE status = "Pending"')->fetchColumn(),
            'approved' => (int) $pdo->query('SELECT COUNT(*) FROM appointments WHERE status = "Approved"')->fetchColumn(),
            'rejected' => (int) $pdo->query('SELECT COUNT(*) FROM appointments WHERE status = "Rejected"')->fetchColumn(),
            'rescheduled' => (int) $pdo->query('SELECT COUNT(*) FROM appointments WHERE status = "Rescheduled"')->fetchColumn(),
        ];
    }

    public static function search(array $filters, int $page = 1, int $perPage = 8): array
    {
        [$where, $params] = self::buildFilter($filters);
        $offset = max(0, ($page - 1) * $perPage);

        $count = Database::connection()->prepare("SELECT COUNT(*) FROM appointments a {$where}");
        $count->execute($params);
        $total = (int) $count->fetchColumn();

        $sql = "SELECT a.*, u.name AS customer_name
            FROM appointments a
            JOIN users u ON u.id = a.user_id
            {$where}
            ORDER BY a.created_at DESC
            LIMIT :limit OFFSET :offset";

        $statement = Database::connection()->prepare($sql);
        foreach ($params as $key => $value) {
            $statement->bindValue($key, $value);
        }
        $statement->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
        $statement->execute();

        return [
            'rows' => $statement->fetchAll(),
            'total' => $total,
            'pages' => max(1, (int) ceil($total / $perPage)),
        ];
    }

    public static function exportRows(array $filters): array
    {
        [$where, $params] = self::buildFilter($filters);
        $statement = Database::connection()->prepare("SELECT a.*, u.name AS customer_name FROM appointments a JOIN users u ON u.id = a.user_id {$where} ORDER BY a.created_at DESC");
        $statement->execute($params);

        return $statement->fetchAll();
    }

    public static function updateAdminDecision(int $id, array $data): void
    {
        $sql = 'UPDATE appointments
            SET status = :status, admin_note = :admin_note, suggested_datetime = :suggested_datetime
            WHERE id = :id';

        Database::connection()->prepare($sql)->execute([
            'id' => $id,
            'status' => $data['status'],
            'admin_note' => trim($data['admin_note'] ?? ''),
            'suggested_datetime' => !empty($data['suggested_datetime'])
                ? str_replace('T', ' ', $data['suggested_datetime']) . ':00'
                : null,
        ]);
    }

    private static function buildFilter(array $filters): array
    {
        $where = [];
        $params = [];

        if (!empty($filters['status']) && in_array($filters['status'], self::STATUSES, true)) {
            $where[] = 'a.status = :status';
            $params[':status'] = $filters['status'];
        }

        if (!empty($filters['q'])) {
            $where[] = '(a.name LIKE :q OR a.email LIKE :q OR a.phone LIKE :q OR a.reason LIKE :q)';
            $params[':q'] = '%' . trim($filters['q']) . '%';
        }

        return [$where ? 'WHERE ' . implode(' AND ', $where) : '', $params];
    }
}
