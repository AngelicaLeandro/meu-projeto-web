<?php

namespace app\Controllers;

class DashboardController
{
    public function admin()
    {
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: /projeto/public/?url=login');
            exit;
        }

        if ($_SESSION['usuario_tipo'] !== 'administrador') {
            header('Location: /projeto/public/?url=inicio');
            exit;
        }

        $bookModel = new \app\Models\Book();
        $userModel = new \app\Models\Usuario();

        $livros = $bookModel->listar('');
        $usuarios = $userModel->listar('');

        $stats = [
            'livros' => count($livros),
            'usuarios' => count($usuarios)
        ];

        $recentes = $bookModel->listarRecentes(6);

        require_once __DIR__ . '/../Views/dashboard/admin.php';
    }

    public function leitor()
    {
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: /projeto/public/?url=login');
            exit;
        }

        $bookModel = new \app\Models\Book();

        $recentes = $bookModel->listarRecentes(6);

        require_once __DIR__ . '/../Views/dashboard/leitor.php';
    }
}

