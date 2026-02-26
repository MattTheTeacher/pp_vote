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

switch ($page) {
    case 'home':
        $home->index();
        break;

    // Auth
    case 'login':
        $auth->loginForm();
        break;
    case 'login-post':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php?page=login');
        $auth->login();
        break;
    case 'logout':
        $auth->logout();
        break;
    case 'seed-admin':
        $auth->seedAdmin();
        break;

    // Proposals (public read)
    case 'proposals':
        $proposals->index();
        break;
    case 'proposal':
        $proposals->show();
        break;

    // Proposals (protected write)
    case 'proposals-create':
        $proposals->createForm();
        break;
    case 'proposals-store':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php?page=proposals-create');
        $proposals->store();
        break;
    case 'proposals-edit':
        $proposals->editForm();
        break;
    case 'proposals-update':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php?page=proposals');
        $proposals->update();
        break;
    case 'proposals-delete':
        $proposals->deleteConfirm();
        break;
    case 'proposals-destroy':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php?page=proposals');
        $proposals->destroy();
        break;

    default:
        http_response_code(404);
        echo "404 - Page not found";
}
