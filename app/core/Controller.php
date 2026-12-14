<?php
// Base controller: rendering, redirects, JSON, flash messages, login and CSRF checks.
abstract class Controller {
    protected function view(string $view, array $data = []): void {
        $data['user'] = Auth::user();
        $data['flash'] = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        extract($data);
        ob_start();
        require BASE_PATH . '/app/views/' . $view . '.php';
        $content = ob_get_clean();
        require BASE_PATH . '/app/views/layouts/main.php';
    }
    protected function redirect(string $route, array $q = []): void { header('Location: ' . url($route, $q)); exit; }
    protected function json($data): void { header('Content-Type: application/json'); echo json_encode($data); exit; }
    protected function flash(string $msg): void { $_SESSION['flash'] = $msg; }
    protected function isPost(): bool { return $_SERVER['REQUEST_METHOD'] === 'POST'; }
    protected function guardPost(): void {
        if (!$this->isPost() || !csrf_ok()) { http_response_code(400); exit('Your session expired. Go back, refresh the page, and try again.'); }
    }
    protected function requireLogin(?string $role = null): array {
        $u = Auth::user();
        if (!$u) $this->redirect('auth/login');
        if ($role && $u['role'] !== $role) { http_response_code(403); exit('You do not have access to this page.'); }
        return $u;
    }
    protected function notFound(string $what): void { http_response_code(404); exit($what . ' not found.'); }
}
