<<<<<<< HEAD
<?php

require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/DashboardController.php';
require_once __DIR__ . '/../app/Controllers/BookController.php';
require_once __DIR__ . '/../app/Controllers/UserController.php';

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

    default:
        http_response_code(404);
        echo "<h1>404 - Página não encontrada</h1>";
        break;
=======
<?php

require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/DashboardController.php';
require_once __DIR__ . '/../app/Controllers/BookController.php';
require_once __DIR__ . '/../app/Controllers/UserController.php';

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

    default:
        http_response_code(404);
        echo "<h1>404 - Página não encontrada</h1>";
        break;
>>>>>>> a82d2ffe981e48ce440ee55a3d828e58a2c3c99f
}