<?php
// app/core/Auth.php (SaaS edition)

class Auth
{
    public static function login(object $user): void
    {
        session_regenerate_id(true);
        Session::set('user_id',    $user->id);
        Session::set('user_role',  $user->role);
        Session::set('user_name',  $user->full_name);
        Session::set('user_email', $user->email);
        Session::set('school_id',  $user->school_id ?? null);
        Session::set('_last_regenerated', time());
    }

    public static function logout(): void
    {
        Tenant::clear();
        Session::destroy();
    }

    public static function check(): bool
    {
        return Session::has('user_id') && Session::get('user_id') > 0;
    }

    public static function id(): ?int      { return Session::get('user_id'); }
    public static function role(): ?string { return Session::get('user_role'); }
    public static function name(): string  { return Session::get('user_name', 'Unknown'); }
    public static function email(): string { return Session::get('user_email', ''); }
    public static function schoolId(): ?int
    {
        $id = Session::get('school_id');
        return $id !== null ? (int)$id : null;
    }

    public static function isSuperAdmin(): bool { return self::role() === 'superadmin'; }

    public static function hasRole(string $role): bool { return self::role() === $role; }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            Session::flash('error', 'Please log in to access this page.');
            Helpers::redirect('/auth/login');
        }
    }

    public static function requireRole(string|array $roles): void
    {
        self::requireLogin();
        // Superadmin bypasses all role checks
        if (self::isSuperAdmin()) return;

        $roles = (array)$roles;
        if (!in_array(self::role(), $roles, true)) {
            http_response_code(403);
            require VIEW_PATH . '/errors/403.php';
            exit;
        }
    }

    public static function requireAdmin(): void
    {
        self::requireRole('admin');
    }

    public static function requireTeacherOrAdmin(): void
    {
        self::requireRole(['admin', 'teacher']);
    }

    public static function requireSuperAdmin(): void
    {
        self::requireLogin();
        if (!self::isSuperAdmin()) {
            http_response_code(403);
            require VIEW_PATH . '/errors/403.php';
            exit;
        }
    }

    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]);
    }

    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    public static function needsRehash(string $hash): bool
    {
        return password_needs_rehash($hash, PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]);
    }

    public static function requireBursar(): void
    {
        self::requireRole(['admin', 'bursar']);
    }

    public static function requireAccountant(): void
    {
        self::requireRole(['admin', 'accountant']);
    }

    public static function isFinanceRole(): bool
    {
        return in_array(self::role(), ['bursar', 'accountant'], true);
    }

    public static function dashboardUrl(): string
    {
        return match(self::role()) {
            'superadmin' => BASE_URL . '/superadmin/dashboard',
            'admin'      => BASE_URL . '/dashboard/admin',
            'teacher'    => BASE_URL . '/dashboard/teacher',
            'student'    => BASE_URL . '/dashboard/student',
            'parent'     => BASE_URL . '/dashboard/parent',
            'bursar'     => BASE_URL . '/bursar/dashboard',
            'accountant' => BASE_URL . '/accountant/dashboard',
            default      => BASE_URL . '/auth/login',
        };
    }
}
