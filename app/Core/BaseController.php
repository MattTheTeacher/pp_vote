<?php

class BaseController
{
    protected array $config;
    protected Database $db;

    public function __construct(Database $db, array $config)
    {
        $this->db = $db;
        $this->config = $config;
    }

    // Lesson 12 helpers
    protected function require_login(): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: ?page=login');
            exit;
        }
    }

    protected function redirect(string $page): void
    {
        header("Location: ?page=$page");
        exit;
    }

    protected function render(string $viewFile, array $data = []): void
    {
        extract($data);
        $config = $this->config;
        require __DIR__ . '/../Views/layout.php';
    }

    // Backwards compatibility: existing controllers call view('folder/file', data)
    protected function view(string $view, array $data = []): void
    {
        $viewFile = __DIR__ . '/../Views/' . $view . '.php';
        if (!file_exists($viewFile)) {
            die("View not found: " . $viewFile);
        }
        $this->render($viewFile, $data);
    }
}
