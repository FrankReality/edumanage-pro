<?php
// app/core/App.php (SaaS edition)
// Router + subscription gate middleware

class App
{
    private array $routes = [];

    public function __construct()
    {
        $this->routes = require SCHOOL_ROOT . '/config/routes.php';
    }

    public function run(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri    = $this->parseUri();

        [$controller, $action, $params] = $this->matchRoute($method, $uri);

        if ($controller === null) { $this->notFound(); return; }

        // ── Subscription gate ─────────────────────────────────
        // Skip for: auth routes, superadmin, school onboarding, public pages
        if (Auth::check() && !Auth::isSuperAdmin() && Tenant::id() !== null) {
            $bypass = str_starts_with($uri, '/auth')
                   || str_starts_with($uri, '/superadmin')
                   || str_starts_with($uri, '/school/register')
                   || $uri === '/';
            if (!$bypass && !Tenant::isActive()) {
                $this->subscriptionExpired();
                return;
            }
        }

        if (!class_exists($controller)) { $this->notFound("Controller '{$controller}' not found."); return; }

        $obj = new $controller();
        if (!method_exists($obj, $action)) { $this->notFound("Action '{$action}' not found in '{$controller}'."); return; }

        call_user_func_array([$obj, $action], $params);
    }

    private function parseUri(): string
    {
        $basePath = parse_url(BASE_URL, PHP_URL_PATH) ?? '';
        $uri      = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';

        if ($basePath !== '' && str_starts_with($uri, $basePath)) {
            $uri = substr($uri, strlen($basePath));
        }
        if (str_starts_with($uri, '/public/') || $uri === '/public') {
            $uri = substr($uri, strlen('/public'));
        }
        $uri = '/' . ltrim($uri, '/');
        return rtrim($uri, '/') ?: '/';
    }

    private function matchRoute(string $method, string $uri): array
    {
        $key = "{$method}:{$uri}";
        if (isset($this->routes[$key])) {
            return [...$this->resolveHandler($this->routes[$key]), []];
        }
        foreach ($this->routes as $routeKey => $handler) {
            [$routeMethod, $routePattern] = explode(':', $routeKey, 2);
            if ($routeMethod !== $method) continue;
            $pattern = '#^' . preg_replace('/\{[a-zA-Z_]+\}/', '([^/]+)', $routePattern) . '$#';
            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches);
                return [...$this->resolveHandler($handler), $matches];
            }
        }
        return [null, null, []];
    }

    private function resolveHandler(string $handler): array
    {
        [$controller, $action] = explode('@', $handler, 2);
        return [$controller, $action];
    }

    private function subscriptionExpired(): void
    {
        http_response_code(402);
        $school = Tenant::school();
        $sub    = Tenant::subscription();
        require VIEW_PATH . '/errors/subscription_expired.php';
        exit;
    }

    private function notFound(string $message = ''): void
    {
        http_response_code(404);
        $view = VIEW_PATH . '/errors/404.php';
        if (file_exists($view)) { require $view; }
        else { echo '<h1>404 — Page Not Found</h1><a href="' . BASE_URL . '">Home</a>'; }
        exit;
    }
}
