<?php
// ============================================================
// app/core/Controller.php
// Base controller — all controllers extend this class
// ============================================================

abstract class Controller
{
    protected Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // ── Render a view file ────────────────────────────────────
    // Usage: $this->view('students/index', ['students' => $data])
    protected function view(string $view, array $data = [], ?string $layout = null): void
    {
        // Extract data array into variables accessible in the view
        extract($data);

        $viewFile = VIEW_PATH . '/' . str_replace('.', '/', $view) . '.php';

        if (!file_exists($viewFile)) {
            $this->abort(404, "View not found: {$view}");
        }

        // Determine layout based on role if not specified
        if ($layout === null) {
            $layout = $this->resolveLayout();
        }

        $layoutFile = VIEW_PATH . '/layouts/' . $layout . '.php';

        if ($layout !== 'none' && file_exists($layoutFile)) {
            // Capture view content into a buffer
            ob_start();
            require $viewFile;
            $content = ob_get_clean();

            // Inject into layout
            require $layoutFile;
        } else {
            require $viewFile;
        }
    }

    // ── Determine layout based on current user role ───────────
    private function resolveLayout(): string
    {
        if (!Auth::check()) return 'auth_layout';

        return match(Auth::role()) {
            'superadmin'  => 'superadmin_layout',
            'teacher'     => 'teacher_layout',
            'student'     => 'student_layout',
            'parent'      => 'parent_layout',
            'bursar',
            'accountant'  => 'finance_layout',
            default       => 'admin_layout',
        };
    }

    // ── Return JSON response (for AJAX endpoints) ─────────────
    protected function json(mixed $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    // ── Redirect shortcut ─────────────────────────────────────
    protected function redirect(string $path): void
    {
        Helpers::redirect($path);
    }

    // ── Redirect back with a flash message ───────────────────
    protected function redirectWith(string $path, string $type, string $message): void
    {
        Session::flash($type, $message);
        $this->redirect($path);
    }

    // ── Abort with an HTTP error ──────────────────────────────
    protected function abort(int $code, string $message = ''): void
    {
        http_response_code($code);
        $errorView = VIEW_PATH . "/errors/{$code}.php";
        if (file_exists($errorView)) {
            require $errorView;
        } else {
            echo "<h1>Error {$code}</h1><p>" . Helpers::e($message) . "</p>";
        }
        exit;
    }

    // ── Validate POST data ────────────────────────────────────
    // Returns ['field' => 'error message'] or empty array if valid
    protected function validate(array $data, array $rules): array
    {
        $errors = [];

        foreach ($rules as $field => $ruleStr) {
            $value = $data[$field] ?? '';
            $ruleList = explode('|', $ruleStr);

            foreach ($ruleList as $rule) {
                if ($rule === 'required' && empty(trim((string)$value))) {
                    $errors[$field] = ucfirst(str_replace('_', ' ', $field)) . ' is required.';
                    break;
                }
                if (str_starts_with($rule, 'min:')) {
                    $min = (int) substr($rule, 4);
                    if (strlen((string)$value) < $min) {
                        $errors[$field] = ucfirst(str_replace('_', ' ', $field)) . " must be at least {$min} characters.";
                        break;
                    }
                }
                if (str_starts_with($rule, 'max:')) {
                    $max = (int) substr($rule, 4);
                    if (strlen((string)$value) > $max) {
                        $errors[$field] = ucfirst(str_replace('_', ' ', $field)) . " must not exceed {$max} characters.";
                        break;
                    }
                }
                if ($rule === 'email' && !Helpers::isValidEmail((string)$value)) {
                    $errors[$field] = 'Please enter a valid email address.';
                    break;
                }
                if ($rule === 'numeric' && !is_numeric($value)) {
                    $errors[$field] = ucfirst(str_replace('_', ' ', $field)) . ' must be a number.';
                    break;
                }
                if ($rule === 'date' && strtotime((string)$value) === false) {
                    $errors[$field] = ucfirst(str_replace('_', ' ', $field)) . ' must be a valid date.';
                    break;
                }
            }
        }

        return $errors;
    }

    // ── Get sanitized POST value ──────────────────────────────
    protected function post(string $key, string $default = ''): string
    {
        return Helpers::sanitize($_POST[$key] ?? $default);
    }

    // ── Get sanitized GET value ───────────────────────────────
    protected function get(string $key, mixed $default = ''): mixed
    {
        return Helpers::sanitize($_GET[$key] ?? $default);
    }

    // ── Get current page number from GET ─────────────────────
    protected function currentPage(): int
    {
        return max(1, (int)($this->get('page', 1)));
    }
}
