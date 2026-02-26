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

    protected function view(string $view, array $data = []): void
    {
        extract($data);
        $config = $this->config;
        $flash = flash();

        // $view should be like 'home' or 'proposals/index'
        $viewPath = __DIR__ . '/../Views/' . $view . '.php';
        if (!file_exists($viewPath)) {
            die("View not found: {$viewPath}");
        }

        require __DIR__ . '/../Views/layouts/header.php';
        require $viewPath;
        require __DIR__ . '/../Views/layouts/footer.php';
    }
}
