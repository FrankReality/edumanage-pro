<?php
// ============================================================
// app/core/Tenant.php
// Holds the active school context for every request.
// Initialized once from session; read by every model query.
// ============================================================

class Tenant
{
    private static ?int    $schoolId     = null;
    private static ?object $school       = null;
    private static ?object $subscription = null;

    // ── Boot: called in public/index.php after session starts ─
    public static function initialize(): void
    {
        if (Auth::check()) {
            $id = Session::get('school_id');
            if ($id) {
                self::$schoolId = (int)$id;
            }
        }
    }

    // ── Store school context after login ──────────────────────
    public static function set(int $schoolId, object $school, ?object $subscription = null): void
    {
        self::$schoolId     = $schoolId;
        self::$school       = $school;
        self::$subscription = $subscription;

        Session::set('school_id',   $schoolId);
        Session::set('school_name', $school->name);
        Session::set('school_slug', $school->slug);
    }

    // ── Get active school ID (null for superadmin) ────────────
    public static function id(): ?int
    {
        return self::$schoolId;
    }

    // ── Get active school object (lazy-loaded from DB) ────────
    public static function school(): ?object
    {
        if (self::$school !== null) return self::$school;
        if (self::$schoolId === null) return null;

        $db = Database::getInstance();
        self::$school = $db->selectOne('SELECT * FROM schools WHERE id = ?', [self::$schoolId]);
        return self::$school;
    }

    // ── Get active subscription (lazy-loaded) ─────────────────
    public static function subscription(): ?object
    {
        if (self::$subscription !== null) return self::$subscription;
        if (self::$schoolId === null) return null;

        $db = Database::getInstance();
        self::$subscription = $db->selectOne(
            'SELECT s.*, p.name AS plan_name, p.slug AS plan_slug,
                    p.max_students, p.max_teachers, p.max_classes, p.features
             FROM subscriptions s
             JOIN plans p ON s.plan_id = p.id
             WHERE s.school_id = ?
             ORDER BY s.id DESC LIMIT 1',
            [self::$schoolId]
        );
        return self::$subscription;
    }

    // ── Is the current school's subscription valid? ───────────
    public static function isActive(): bool
    {
        if (self::isSuperAdmin()) return true;

        $sub = self::subscription();
        if (!$sub) return false;

        return in_array($sub->status, ['trial','active'], true)
            && $sub->end_date >= date('Y-m-d');
    }

    // ── Is the logged-in user a platform super admin? ─────────
    public static function isSuperAdmin(): bool
    {
        return Session::get('user_role') === 'superadmin';
    }

    // ── Does the active plan include a feature? ───────────────
    public static function hasFeature(string $feature): bool
    {
        if (self::isSuperAdmin()) return true;
        $sub = self::subscription();
        if (!$sub || empty($sub->features)) return false;
        $features = is_string($sub->features) ? json_decode($sub->features, true) : (array)$sub->features;
        return !empty($features[$feature]);
    }

    // ── School name (from session, no DB hit) ─────────────────
    public static function name(): string
    {
        return Session::get('school_name', APP_NAME);
    }

    // ── Clear tenant context ──────────────────────────────────
    public static function clear(): void
    {
        self::$schoolId     = null;
        self::$school       = null;
        self::$subscription = null;
    }
}