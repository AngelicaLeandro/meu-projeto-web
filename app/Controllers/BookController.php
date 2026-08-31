<?php

namespace app\Controllers;

use app\Models\Book;

class BookController
{
    public function index()
    {
        $busca = $_GET['busca'] ?? '';

        $model = new Book();

        $livros = $model->listar($busca);

        require_once __DIR__ . '/../Views/books/index.php';
    }

    public function create()
    {
        $model = new Book();

        $subcategorias = $model->listarSubcategorias();

        require_once __DIR__ . '/../Views/books/create.php';
    }

    public function save()
    {
        $nome_livro = trim($_POST['nome_livro'] ?? '');
        $autor = trim($_POST['autor'] ?? '');
        $isbn = trim($_POST['isbn'] ?? '');
        $ano_publicacao = $_POST['ano_publicacao'] ?? '';
        $descricao = trim($_POST['descricao'] ?? '');
        $id_subcategoria = $_POST['id_subcategoria'] ?? '';

        $capa = null;
        $arquivo = null;

        $pastaCapas = __DIR__ . '/../../public/uploads/capas/';
        $pastaArquivos = __DIR__ . '/../../public/uploads/livros/';

        if (!is_dir($pastaCapas)) {
            mkdir($pastaCapas, 0777, true);
        }

        if (!is_dir($pastaArquivos)) {
            mkdir($pastaArquivos, 0777, true);
        }

        if (
            isset($_FILES['capa']) &&
            $_FILES['capa']['error'] === UPLOAD_ERR_OK
        ) {
            $extensao = strtolower(
                pathinfo($_FILES['capa']['name'], PATHINFO_EXTENSION)
            );

            $extensoesPermitidas = ['jpg', 'jpeg', 'png', 'webp'];

            if (in_array($extensao, $extensoesPermitidas, true)) {
                $nomeArquivo = uniqid('capa_') . '.' . $extensao;

                if (
                    move_uploaded_file(
                        $_FILES['capa']['tmp_name'],
                        $pastaCapas . $nomeArquivo
                    )
                ) {
                    $capa = $nomeArquivo;
                }
            }
        }

        if (
            isset($_FILES['arquivo']) &&
            $_FILES['arquivo']['error'] === UPLOAD_ERR_OK
        ) {
            $extensao = strtolower(
                pathinfo($_FILES['arquivo']['name'], PATHINFO_EXTENSION)
            );

            $nomeArquivo = uniqid('livro_') . '.' . $extensao;

            if (
                move_uploaded_file(
                    $_FILES['arquivo']['tmp_name'],
                    $pastaArquivos . $nomeArquivo
                )
            ) {
                $arquivo = $nomeArquivo;
            }
        }

        $model = new Book();

        try {
            $model->inserir(
                $nome_livro,
                $autor,
                $isbn,
                $ano_publicacao . '-01-01',
                $capa,
                $descricao,
                $arquivo,
                $id_subcategoria
            );

            $_SESSION['sucesso'] = 'Livro cadastrado com sucesso.';
        } catch (\PDOException $e) {
            $_SESSION['erro'] = 'Não foi possível cadastrar o livro.';
        }

        header('Location: /projeto/public/?url=livros');
        exit;
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: /projeto/public/?url=livros');
            exit;
        }

        $model = new Book();

        $livro = $model->buscarPorId($id);
        $subcategorias = $model->listarSubcategorias();

        if (!$livro) {
            $_SESSION['erro'] = 'Livro não encontrado.';
            header('Location: /projeto/public/?url=livros');
            exit;
        }

        require_once __DIR__ . '/../Views/books/edit.php';
    }

    public function update()
    {
        $id_livro = $_POST['id_livro'] ?? '';
        $nome_livro = trim($_POST['nome_livro'] ?? '');
        $autor = trim($_POST['autor'] ?? '');
        $isbn = trim($_POST['isbn'] ?? '');
        $ano_publicacao = $_POST['ano_publicacao'] ?? '';
        $descricao = trim($_POST['descricao'] ?? '');
        $id_subcategoria = $_POST['id_subcategoria'] ?? '';

        $model = new Book();

        $livro = $model->buscarPorId($id_livro);

        if (!$livro) {
            $_SESSION['erro'] = 'Livro não encontrado.';
            header('Location: /projeto/public/?url=livros');
            exit;
        }

        $capa = $livro['capa'];
        $arquivo = $livro['arquivo'];

        $pastaCapas = __DIR__ . '/../../public/uploads/capas/';
        $pastaArquivos = __DIR__ . '/../../public/uploads/livros/';

        if (!is_dir($pastaCapas)) {
            mkdir($pastaCapas, 0777, true);
        }

        if (!is_dir($pastaArquivos)) {
            mkdir($pastaArquivos, 0777, true);
        }

        if (
            isset($_FILES['capa']) &&
            $_FILES['capa']['error'] === UPLOAD_ERR_OK
        ) {
            $extensao = strtolower(
                pathinfo($_FILES['capa']['name'], PATHINFO_EXTENSION)
            );

            $extensoesPermitidas = ['jpg', 'jpeg', 'png', 'webp'];

            if (in_array($extensao, $extensoesPermitidas, true)) {
                $nomeArquivo = uniqid('capa_') . '.' . $extensao;

                if (
                    move_uploaded_file(
                        $_FILES['capa']['tmp_name'],
                        $pastaCapas . $nomeArquivo
                    )
                ) {
                    $capa = $nomeArquivo;
                }
            }
        }

        if (
            isset($_FILES['arquivo']) &&
            $_FILES['arquivo']['error'] === UPLOAD_ERR_OK
        ) {
            $extensao = strtolower(
                pathinfo($_FILES['arquivo']['name'], PATHINFO_EXTENSION)
            );

            $nomeArquivo = uniqid('livro_') . '.' . $extensao;

            if (
                move_uploaded_file(
                    $_FILES['arquivo']['tmp_name'],
                    $pastaArquivos . $nomeArquivo
                )
            ) {
                $arquivo = $nomeArquivo;
            }
        }

        try {
            $model->atualizar(
                $id_livro,
                $nome_livro,
                $autor,
                $isbn,
                $ano_publicacao . '-01-01',
                $capa,
                $descricao,
                $arquivo,
                $id_subcategoria
            );

            $_SESSION['sucesso'] = 'Livro atualizado com sucesso.';
        } catch (\PDOException $e) {
            $_SESSION['erro'] = 'Não foi possível atualizar o livro.';
        }

        header('Location: /projeto/public/?url=livros');
        exit;
    }

    public function delete()
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: /projeto/public/?url=livros');
            exit;
        }

        $model = new Book();

        try {
            $model->excluir($id);
            $_SESSION['sucesso'] = 'Livro excluído com sucesso.';
        } catch (\PDOException $e) {
            $_SESSION['erro'] = 'Erro: ' . $e->getMessage();
        }

        header('Location: /projeto/public/?url=livros');
        exit;
    }
}