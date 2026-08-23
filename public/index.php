
<?php

require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Model.php';
require_once __DIR__ . '/../app/Models/Usuario.php';

use app\Controllers\UserController;

require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/DashboardController.php';
require_once __DIR__ . '/../app/Controllers/BookController.php';
require_once __DIR__ . '/../app/Controllers/UserController.php';

require_once __DIR__ . '/../routes.php';


$route = isset($_GET['url']) ? rtrim($_GET['url'], '/') : 'login';

switch ($route) {
    case 'login':
        (new AuthController())->index();
        break;

    case 'dashboard':
        (new DashboardController())->admin();
        break;

    case 'inicio':
        (new DashboardController())->leitor();
        break;

    case 'livros':
        (new BookController())->index();
        break;

    case 'livros/novo':
        (new BookController())->create();
        break;

    case 'usuarios':
        (new UserController())->index();
        break;

    case 'usuarios/novo':
        (new UserController())->create();
        break;
    
    case 'usuarios/salvar':
        (new UserController())->save();
        break;    
    default:
        http_response_code(404);
        echo "<h1>404 - Página não encontrada</h1>";
        break;
}