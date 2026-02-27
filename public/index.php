<?php
session_start();

$config = require __DIR__ . '/../config/config.php';
$dbConfig = require __DIR__ . '/../config/database.php';

require __DIR__ . '/../app/Core/Database.php';
require __DIR__ . '/../app/Core/helpers.php';
require __DIR__ . '/../app/Core/BaseController.php';

// Models
require __DIR__ . '/../app/Models/Proposal.php';
require __DIR__ . '/../app/Models/User.php';

// Controllers
require __DIR__ . '/../app/Controllers/HomeController.php';
require __DIR__ . '/../app/Controllers/ProposalController.php';
require __DIR__ . '/../app/Controllers/AuthController.php';

$db = new Database($dbConfig);

$page = $_GET['page'] ?? 'home';

$home = new HomeController($db, $config);
$proposals = new ProposalController($db, $config);
$auth = new AuthController($db, $config);

$routes = [
    // Home
    'home' => ['HomeController', 'index'],

    // Auth
    'login'  => ['AuthController', 'showLogin'],
    'logout' => ['AuthController', 'logout'],

    // Proposals (CRUD)
    'proposals' => ['ProposalController', 'index'],
    'proposal'  => ['ProposalController', 'show'],
    'create'    => ['ProposalController', 'create'],
    'store'     => ['ProposalController', 'store'],
    'edit'      => ['ProposalController', 'edit'],
    'update'    => ['ProposalController', 'update'],
    'delete'    => ['ProposalController', 'deleteConfirm'],
    'destroy'   => ['ProposalController', 'destroy'],
];

if (!array_key_exists($page, $routes)) {
    http_response_code(404);
    echo "404 - Page not found";
    exit;
}

[$controller, $method] = $routes[$page];
$instance = new $controller($db, $config);

if (!method_exists($instance, $method)) {
    http_response_code(404);
    echo "404 - Method not found";
    exit;
}

$instance->$method();
