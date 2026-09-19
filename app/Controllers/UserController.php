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
        $old = $_SESSION['old'] ?? [];
        $nome=$old['nome'] ?? '';
        $email = $old['email'] ?? '';
        $telefone = $old['telefone'] ?? '';
        $cpf = $old['cpf'] ?? '';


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

        $erros=[];

        $_SESSION['old'] = [
        'nome' => $nome,
        'email' => $email,
        'telefone' => $telefone,
        'cpf' => $cpf];


        if (
            $nome === '' ||
            $email === '' ||
            $telefone === '' ||
            $cpf === '' ||
            $senha === ''
        ) {
            $erros[] = 'Preencha todos os campos obrigatórios.';
           
        }

        $model = new Usuario();


        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erros[] = 'Informe um e-mail válido';
                }

        if ($model->buscarPorEmail($email)) {
            $erros[] = 'Este e-mail já está cadastrado.';
            
        }

        if ($model->buscarPorCpf($cpf)){
           $erros[] = 'Este cpf já esta cadastrado.';
            
        }

        if (!preg_match('/^\d{11}$/', $cpf)) {
           $erros[] ='O CPF deve conter exatamente 11 números.';
        }

        if (!preg_match('/^\d{10,11}$/', $telefone)) {
           $erros[]  = 'O telefone deve conter 10 ou 11 números.';
         
        }

         if(strlen($senha)<8){
            $erros[] = 'A senha deve ter pelo menos 8 caracteres.';
        }

        if (!empty($erros)) {
        $_SESSION['erro'] = $erros;

        header('Location:'.BASE_URL.'?url=usuarios/novo');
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

            unset($_SESSION['old']);
            $_SESSION['sucesso'] = 'Usuário cadastrado com sucesso.';

        } catch (\PDOException $e) {
            $_SESSION['erro'] = 'Não foi possível cadastrar o usuário.';
        }

        header('Location:' .BASE_URL.'?url=usuarios');
        exit;
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location:' .BASE_URL.'?url=usuarios');
            exit;
        }

        $model = new Usuario();

        $usuario = $model->buscarPorId($id);

        if (!$usuario) {
            $_SESSION['erro'] = 'Usuário não encontrado.';
            header('Location:' .BASE_URL.'?url=usuarios');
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
            header('Location:' .BASE_URL.'?url=usuarios');
            exit;
        }

        $model = new Usuario();

        $usuario = $model->buscarPorId($id);

        if (!$usuario) {
            $_SESSION['erro'] = 'Usuário não encontrado.';
            header('Location:' .BASE_URL.'?url=usuarios');
            exit;
        }

        $usuarioEmail = $model->buscarPorEmail($email);

        if ($usuarioEmail && $usuarioEmail['id'] != $id) {
            $_SESSION['erro'] = 'Este e-mail já está cadastrado.';
            header('Location:' .BASE_URL.'?url=usuarios/editar&id=' . $id);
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

        header('Location:' .BASE_URL.'?url=usuarios');
        exit;
    }

    public function delete()
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location:' .BASE_URL.'?url=usuarios');
            exit;
        }

        if($id==$_SESSION['usuario_id']){
            $_SESSION['erro'] = 'Não é possível excluir a própria conta.';
            header('Location:' .BASE_URL.'?url=usuarios');
            exit;
        }

        $model = new Usuario();

        try {
            $model->excluir($id);
            $_SESSION['sucesso'] = 'Usuário excluído com sucesso.';
        } catch (\PDOException $e) {
            $_SESSION['erro'] = 'Não foi possível excluir o usuário.';
        }

        header('Location: '.BASE_URL.'?url=usuarios');
        exit;
    }

    public function perfil(){
        $id = $_SESSION['usuario_id'];

        $model = new Usuario();

        $usuario = $model->buscarPorId($id);

       if(!$usuario){
        $_SESSION['erro'] = 'Usuário não encontrado.';
        header ('Location:' .BASE_URL.'?url=login');
        exit;
       } 
           require_once __DIR__ . '/../Views/users/perfil.php';


    }
}