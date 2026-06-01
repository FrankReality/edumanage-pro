<?php
// ============================================================
// app/core/Helpers.php
// Global utility functions available across the application
// ============================================================

class Helpers
{
    // ── Redirect to a URL (relative or absolute) ──────────────
    public static function redirect(string $path): void
    {
        // Relative path — prepend BASE_URL
        if (strpos($path, 'http') !== 0) {
            $path = BASE_URL . $path;
        }
        header('Location: ' . $path);
        exit;
    }

    // ── Sanitize output (prevent XSS) ─────────────────────────
    public static function e(mixed $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    // ── Alias: escape HTML ────────────────────────────────────
    public static function escape(mixed $value): string
    {
        return self::e($value);
    }

    // ── Sanitize input string (strip tags + trim) ─────────────
    public static function sanitize(string $input): string
    {
        return trim(strip_tags($input));
    }

    // ── Generate a URL ────────────────────────────────────────
    public static function url(string $path = ''): string
    {
        return BASE_URL . '/' . ltrim($path, '/');
    }

    // ── Asset URL helper ──────────────────────────────────────
    public static function asset(string $path): string
    {
        return BASE_URL . '/assets/' . ltrim($path, '/');
    }

    // ── Format date ───────────────────────────────────────────
    public static function formatDate(string $date, string $format = 'd M Y'): string
    {
        if (empty($date) || $date === '0000-00-00') return 'N/A';
        return date($format, strtotime($date));
    }

    // ── Format datetime ───────────────────────────────────────
    public static function formatDatetime(string $dt, string $format = 'd M Y, h:i A'): string
    {
        if (empty($dt)) return 'N/A';
        return date($format, strtotime($dt));
    }

    // ── Format currency ───────────────────────────────────────
    public static function money(float $amount, string $symbol = 'GH₵'): string
    {
        return $symbol . ' ' . number_format($amount, 2);
    }

    // ── Generate unique student/teacher ID ────────────────────
    public static function generateStudentId(): string
    {
        $sid = Tenant::id() ?? 0;
        return 'S' . str_pad((string)$sid, 3, '0', STR_PAD_LEFT) . '-' . date('Y') . '-' . str_pad((string)random_int(1, 9999), 4, '0', STR_PAD_LEFT);
    }

    public static function generateTeacherId(): string
    {
        $sid = Tenant::id() ?? 0;
        return 'T' . str_pad((string)$sid, 3, '0', STR_PAD_LEFT) . '-' . date('Y') . '-' . str_pad((string)random_int(1, 9999), 4, '0', STR_PAD_LEFT);
    }

    // ── Grade calculator based on marks ───────────────────────
    public static function calculateGrade(float $marks, int $total = 100): string
    {
        $percent = ($marks / $total) * 100;
        return match(true) {
            $percent >= 90 => 'A+',
            $percent >= 80 => 'A',
            $percent >= 75 => 'B+',
            $percent >= 70 => 'B',
            $percent >= 65 => 'C+',
            $percent >= 60 => 'C',
            $percent >= 55 => 'D+',
            $percent >= 50 => 'D',
            $percent >= 40 => 'E',
            default        => 'F',
        };
    }

    // ── Attendance percentage ─────────────────────────────────
    public static function attendancePercent(int $present, int $total): string
    {
        if ($total === 0) return '0%';
        return round(($present / $total) * 100, 1) . '%';
    }

    // ── Paginate array ────────────────────────────────────────
    public static function paginate(int $totalRecords, int $currentPage, int $perPage = RECORDS_PER_PAGE): array
    {
        $totalPages = (int) ceil($totalRecords / $perPage);
        $offset     = ($currentPage - 1) * $perPage;

        return [
            'total'        => $totalRecords,
            'per_page'     => $perPage,
            'current_page' => $currentPage,
            'total_pages'  => $totalPages,
            'offset'       => $offset,
            'has_prev'     => $currentPage > 1,
            'has_next'     => $currentPage < $totalPages,
        ];
    }

    // ── Validate email ────────────────────────────────────────
    public static function isValidEmail(string $email): bool
    {
        return (bool) filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    // ── Validate phone (basic) ────────────────────────────────
    public static function isValidPhone(string $phone): bool
    {
        return (bool) preg_match('/^[+]?[\d\s\-()]{7,20}$/', $phone);
    }

    // ── File upload helper (storage — not web-accessible) ────────
    public static function uploadFile(array $file, string $subDir = 'general'): string|false
    {
        if ($file['error'] !== UPLOAD_ERR_OK) return false;
        if ($file['size'] > MAX_UPLOAD_SIZE)  return false;
        if (!in_array($file['type'], ALLOWED_IMG_TYPES)) return false;

        $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('', true) . '.' . strtolower($ext);
        $destDir  = UPLOAD_PATH . '/' . $subDir;

        if (!is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }

        if (move_uploaded_file($file['tmp_name'], $destDir . '/' . $filename)) {
            return $subDir . '/' . $filename;
        }
        return false;
    }

    // ── Public image upload (web-accessible via BASE_URL/uploads/) ─
    public static function uploadImage(array $file, string $subDir = 'general'): string|false
    {
        if ($file['error'] !== UPLOAD_ERR_OK) return false;
        if ($file['size'] > MAX_UPLOAD_SIZE)  return false;
        if (!in_array($file['type'], ALLOWED_IMG_TYPES)) return false;

        $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename = uniqid('img_', true) . '.' . $ext;
        $destDir  = PUBLIC_PATH . '/uploads/' . $subDir;

        if (!is_dir($destDir)) mkdir($destDir, 0755, true);

        if (move_uploaded_file($file['tmp_name'], $destDir . '/' . $filename)) {
            return 'uploads/' . $subDir . '/' . $filename; // relative to BASE_URL
        }
        return false;
    }

    // ── Build public image URL ─────────────────────────────────
    public static function imgUrl(?string $path): string
    {
        if (!$path) return '';
        return BASE_URL . '/' . ltrim($path, '/');
    }

    // ── CSRF hidden input field ───────────────────────────────
    public static function csrfField(): string
    {
        $token = Session::generateCsrf();
        return '<input type="hidden" name="_csrf_token" value="' . self::e($token) . '">';
    }

    // ── Verify POST CSRF ──────────────────────────────────────
    public static function verifyCsrf(): void
    {
        $token = $_POST['_csrf_token'] ?? '';
        if (!Session::verifyCsrf($token)) {
            http_response_code(419);
            die('CSRF token mismatch. Please go back and try again.');
        }
    }

    // ── Get current page URL ──────────────────────────────────
    public static function currentUrl(): string
    {
        $scheme = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http';
        return $scheme . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
    }

    // ── Flash alert HTML ──────────────────────────────────────
    public static function flashAlert(): string
    {
        $types   = ['success', 'error', 'warning', 'info'];
        $bsMap   = ['success' => 'success', 'error' => 'danger', 'warning' => 'warning', 'info' => 'info'];
        $icons   = ['success' => '&#10003;', 'error' => '&#10005;', 'warning' => '&#9888;', 'info' => '&#8505;'];
        $output  = '';

        foreach ($types as $type) {
            if (Session::hasFlash($type)) {
                $msg    = Session::getFlash($type);
                $bs     = $bsMap[$type];
                $icon   = $icons[$type];
                $output .= <<<HTML
                <div class="alert alert-{$bs} alert-dismissible fade show" role="alert">
                    <strong>{$icon}</strong> {$msg}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                HTML;
            }
        }
        return $output;
    }

    // ── Truncate text ─────────────────────────────────────────
    public static function truncate(string $text, int $length = 100): string
    {
        if (strlen($text) <= $length) return $text;
        return substr($text, 0, $length) . '…';
    }

    // ── Active nav link class ─────────────────────────────────
    public static function activeLink(string $path): string
    {
        $currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $basePath    = str_replace(parse_url(BASE_URL, PHP_URL_PATH), '', $currentPath);
        return (rtrim($basePath, '/') === rtrim($path, '/')) ? 'active' : '';
    }
}
