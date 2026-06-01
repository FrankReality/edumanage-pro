<?php
// ============================================================
// app/controllers/ErrorController.php
// ============================================================

class ErrorController extends Controller
{
    public function notFound(): void
    {
        http_response_code(404);
        require VIEW_PATH . '/errors/404.php';
        exit;
    }

    public function forbidden(): void
    {
        http_response_code(403);
        require VIEW_PATH . '/errors/403.php';
        exit;
    }
}
