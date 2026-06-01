<?php
// ============================================================
// app/models/User.php
// ============================================================

class User extends Model
{
    protected string $table      = 'users';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'school_id', 'username', 'email', 'password_hash', 'role',
        'full_name', 'phone', 'address', 'profile_photo', 'status',
    ];

    // ── Find user by username ─────────────────────────────────
    public function findByUsername(string $username): ?object
    {
        return $this->db->selectOne(
            "SELECT * FROM `users` WHERE `username` = ? LIMIT 1",
            [$username]
        );
    }

    // ── Find user by email ────────────────────────────────────
    public function findByEmail(string $email): ?object
    {
        return $this->db->selectOne(
            "SELECT * FROM `users` WHERE `email` = ? LIMIT 1",
            [$email]
        );
    }

    // ── Find by username OR email (for login) ─────────────────
    public function findByCredential(string $credential): ?object
    {
        return $this->db->selectOne(
            "SELECT * FROM `users`
             WHERE (`username` = ? OR `email` = ?) AND `status` = 'active'
             LIMIT 1",
            [$credential, $credential]
        );
    }

    // ── Get all users by role ─────────────────────────────────
    public function getByRole(string $role): array
    {
        ['clause' => $where, 'params' => $params] = $this->tenantClause('`role` = ?', [$role]);
        return $this->db->select(
            "SELECT * FROM `users` WHERE {$where} ORDER BY `full_name` ASC",
            $params
        );
    }

    // ── Update password hash ──────────────────────────────────
    public function updatePassword(int $userId, string $newHash): int
    {
        return $this->db->execute(
            "UPDATE `users` SET `password_hash` = ? WHERE `id` = ?",
            [$newHash, $userId]
        );
    }

    // ── Update status ─────────────────────────────────────────
    public function setStatus(int $userId, string $status): int
    {
        return $this->db->execute(
            "UPDATE `users` SET `status` = ? WHERE `id` = ?",
            [$status, $userId]
        );
    }

    // ── Dashboard stats: count users per role ─────────────────
    public function countByRole(): array
    {
        ['clause' => $where, 'params' => $params] = $this->tenantClause("`status` = 'active'");
        $rows = $this->db->select(
            "SELECT `role`, COUNT(*) AS total FROM `users` WHERE {$where} GROUP BY `role`",
            $params
        );
        $stats = ['admin' => 0, 'teacher' => 0, 'student' => 0, 'parent' => 0];
        foreach ($rows as $row) {
            $stats[$row->role] = (int) $row->total;
        }
        return $stats;
    }

    // ── Search users ──────────────────────────────────────────
    public function search(string $term, string $role = ''): array
    {
        $extra  = '(`full_name` LIKE ? OR `username` LIKE ? OR `email` LIKE ?)';
        $ep     = ["%{$term}%", "%{$term}%", "%{$term}%"];
        if ($role) {
            $extra   .= ' AND `role` = ?';
            $ep[]    = $role;
        }
        ['clause' => $where, 'params' => $params] = $this->tenantClause($extra, $ep);
        return $this->db->select(
            "SELECT * FROM `users` WHERE {$where} ORDER BY `full_name` ASC LIMIT 50",
            $params
        );
    }

    // ── Check existence across ALL schools (no tenant scope) ─────
    public function existsGlobal(string $column, mixed $value, ?int $excludeId = null): bool
    {
        $where    = "`{$column}` = ?";
        $params   = [$value];
        if ($excludeId !== null) {
            $where   .= " AND `{$this->primaryKey}` != ?";
            $params[] = $excludeId;
        }
        $row = $this->db->selectOne(
            "SELECT COUNT(*) AS total FROM `{$this->table}` WHERE {$where}", $params
        );
        return (int)($row->total ?? 0) > 0;
    }

    // ── Get recent registrations ──────────────────────────────
    public function recentUsers(int $limit = 5): array
    {
        ['clause' => $where, 'params' => $params] = $this->tenantClause();
        return $this->db->select(
            "SELECT * FROM `users` WHERE {$where} ORDER BY `created_at` DESC LIMIT ?",
            [...$params, $limit]
        );
    }
}
