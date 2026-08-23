
<?php

$rotas = [
    '/' => ['controller' => 'HomeController', 'action' => 'index'],
    '/usuarios' => ['controller' => 'UserController', 'action' => 'index'],
    '/usuarios/criar' => ['controller' => 'UserController', 'action' => 'create'],
    '/usuarios/editar' => ['controller' => 'UserController', 'action' => 'edit'],
    '/usuarios/salvar' => ['controller' => 'UserController', 'action' => 'save'],
    '/usuarios/excluir' => ['controller' => 'UserController', 'action' => 'delete'],
    '/livros' => ['controller' => 'LivroController', 'action' => 'index'],
];