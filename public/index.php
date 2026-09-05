<?php

session_start();

require_once __DIR__ . '/../config/config.php';

require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Model.php';

require_once __DIR__ . '/../app/Models/Usuario.php';
require_once __DIR__ . '/../app/Models/Book.php';

require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/DashboardController.php';
require_once __DIR__ . '/../app/Controllers/BookController.php';
require_once __DIR__ . '/../app/Controllers/UserController.php';

$route = isset($_GET['url'])
    ? rtrim($_GET['url'], '/')
    : 'login';

switch ($route) {

    case 'login':
        (new \app\Controllers\AuthController())->index();
        break;

    case 'login/autenticar':
        (new \app\Controllers\AuthController())->login();
        break;

    case 'logout':
        (new \app\Controllers\AuthController())->logout();
        break;

    case 'dashboard':
        (new \app\Controllers\DashboardController())->admin();
        break;

    case 'inicio':
        (new \app\Controllers\DashboardController())->leitor();
        break;

    case 'livros':
        (new \app\Controllers\BookController())->index();
        break;
    case 'perfil':
        (new \app\Controllers\UserController())->perfil();
        break;
    case 'livros/novo':
        (new \app\Controllers\BookController())->create();
        break;

    case 'livros/salvar':
        (new \app\Controllers\BookController())->save();
        break;

    case 'livros/editar':
        (new \app\Controllers\BookController())->edit();
        break;

    case 'livros/atualizar':
        (new \app\Controllers\BookController())->update();
        break;

    case 'livros/excluir':
        (new \app\Controllers\BookController())->delete();
        break;

    case 'usuarios':
        (new \app\Controllers\UserController())->index();
        break;

    case 'usuarios/novo':
        (new \app\Controllers\UserController())->create();
        break;

    case 'usuarios/salvar':
        (new \app\Controllers\UserController())->save();
        break;

    case 'usuarios/editar':
        (new \app\Controllers\UserController())->edit();
        break;

    case 'usuarios/atualizar':
        (new \app\Controllers\UserController())->update();
        break;

    case 'usuarios/excluir':
        (new \app\Controllers\UserController())->delete();
        break;

    default:
        http_response_code(404);
        echo '<h1>404 - Página não encontrada</h1>';
        break;
}