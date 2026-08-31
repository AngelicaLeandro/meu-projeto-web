<?php

namespace app\Controllers;

use app\Models\Usuario;

class UserController
{
    public function index()
    {
        $busca = $_GET['busca'] ?? '';

        $model = new Usuario();

        $usuarios = $model->listar($busca);

        require_once __DIR__ . '/../Views/users/index.php';
    }

    public function create()
    {
        require_once __DIR__ . '/../Views/users/create.php';
    }

    public function save()
    {
        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telefone = trim($_POST['telefone'] ?? '');
        $cpf = trim($_POST['cpf'] ?? '');
        $senha = $_POST['senha'] ?? '';
        $tipo_usuario = $_POST['tipo_usuario'] ?? 'leitor';

        if (
            $nome === '' ||
            $email === '' ||
            $telefone === '' ||
            $cpf === '' ||
            $senha === ''
        ) {
            $_SESSION['erro'] = 'Preencha todos os campos obrigatórios.';
            header('Location: /projeto/public/?url=usuarios/novo');
            exit;
        }

        $model = new Usuario();

        if ($model->buscarPorEmail($email)) {
            $_SESSION['erro'] = 'Este e-mail já está cadastrado.';
            header('Location: /projeto/public/?url=usuarios/novo');
            exit;
        }

        $senha = password_hash($senha, PASSWORD_DEFAULT);

        $foto_perfil = null;

        if (
            isset($_FILES['foto_perfil']) &&
            $_FILES['foto_perfil']['error'] === UPLOAD_ERR_OK
        ) {
            $pasta = __DIR__ . '/../../public/uploads/perfis/';

            if (!is_dir($pasta)) {
                mkdir($pasta, 0777, true);
            }

            $extensao = strtolower(
                pathinfo($_FILES['foto_perfil']['name'], PATHINFO_EXTENSION)
            );

            $extensoesPermitidas = ['jpg', 'jpeg', 'png', 'webp'];

            if (in_array($extensao, $extensoesPermitidas, true)) {
                $nomeArquivo = uniqid('perfil_') . '.' . $extensao;

                if (
                    move_uploaded_file(
                        $_FILES['foto_perfil']['tmp_name'],
                        $pasta . $nomeArquivo
                    )
                ) {
                    $foto_perfil = $nomeArquivo;
                }
            }
        }

        try {
            $model->inserir(
                $nome,
                $email,
                $senha,
                $telefone,
                $foto_perfil,
                $cpf,
                $tipo_usuario
            );

            $_SESSION['sucesso'] = 'Usuário cadastrado com sucesso.';
        } catch (\PDOException $e) {
            $_SESSION['erro'] = 'Não foi possível cadastrar o usuário.';
        }

        header('Location: /projeto/public/?url=usuarios');
        exit;
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: /projeto/public/?url=usuarios');
            exit;
        }

        $model = new Usuario();

        $usuario = $model->buscarPorId($id);

        if (!$usuario) {
            $_SESSION['erro'] = 'Usuário não encontrado.';
            header('Location: /projeto/public/?url=usuarios');
            exit;
        }

        require_once __DIR__ . '/../Views/users/edit.php';
    }

    public function update()
    {
        $id = $_POST['id'] ?? '';
        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telefone = trim($_POST['telefone'] ?? '');
        $cpf = trim($_POST['cpf'] ?? '');
        $tipo_usuario = $_POST['tipo_usuario'] ?? 'leitor';

        if (
            $id === '' ||
            $nome === '' ||
            $email === '' ||
            $telefone === '' ||
            $cpf === ''
        ) {
            $_SESSION['erro'] = 'Preencha todos os campos obrigatórios.';
            header('Location: /projeto/public/?url=usuarios');
            exit;
        }

        $model = new Usuario();

        $usuario = $model->buscarPorId($id);

        if (!$usuario) {
            $_SESSION['erro'] = 'Usuário não encontrado.';
            header('Location: /projeto/public/?url=usuarios');
            exit;
        }

        $usuarioEmail = $model->buscarPorEmail($email);

        if ($usuarioEmail && $usuarioEmail['id'] != $id) {
            $_SESSION['erro'] = 'Este e-mail já está cadastrado.';
            header('Location: /projeto/public/?url=usuarios/editar&id=' . $id);
            exit;
        }

        $foto_perfil = $usuario['foto_perfil'];

        if (
            isset($_FILES['foto_perfil']) &&
            $_FILES['foto_perfil']['error'] === UPLOAD_ERR_OK
        ) {
            $pasta = __DIR__ . '/../../public/uploads/perfis/';

            if (!is_dir($pasta)) {
                mkdir($pasta, 0777, true);
            }

            $extensao = strtolower(
                pathinfo($_FILES['foto_perfil']['name'], PATHINFO_EXTENSION)
            );

            $extensoesPermitidas = ['jpg', 'jpeg', 'png', 'webp'];

            if (in_array($extensao, $extensoesPermitidas, true)) {
                $nomeArquivo = uniqid('perfil_') . '.' . $extensao;

                if (
                    move_uploaded_file(
                        $_FILES['foto_perfil']['tmp_name'],
                        $pasta . $nomeArquivo
                    )
                ) {
                    $foto_perfil = $nomeArquivo;
                }
            }
        }

        try {
            $model->atualizar(
                $id,
                $nome,
                $email,
                $telefone,
                $cpf,
                $tipo_usuario,
                $foto_perfil
            );

            $_SESSION['sucesso'] = 'Usuário atualizado com sucesso.';
        } catch (\PDOException $e) {
            $_SESSION['erro'] = 'Não foi possível atualizar o usuário.';
        }

        header('Location: /projeto/public/?url=usuarios');
        exit;
    }

    public function delete()
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: /projeto/public/?url=usuarios');
            exit;
        }

        $model = new Usuario();

        try {
            $model->excluir($id);
            $_SESSION['sucesso'] = 'Usuário excluído com sucesso.';
        } catch (\PDOException $e) {
            $_SESSION['erro'] = 'Não foi possível excluir o usuário.';
        }

        header('Location: /projeto/public/?url=usuarios');
        exit;
    }
}