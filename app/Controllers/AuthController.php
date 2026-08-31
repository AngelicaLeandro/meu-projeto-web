<?php

namespace app\Controllers;

use app\Models\Usuario;

class AuthController
{
    public function index()
    {
        require_once __DIR__ . '/../Views/auth/login.php';
    }

    public function login()
    {
   
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /projeto/public/?url=login');
    
            exit;
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $erros = [];

        if ($username === '' || $password === '') {
            $erros[] = '* Preencha todos os campos.';
        }else{
            if(!filter_var($username,FILTER_VALIDATE_EMAIL)){
                $erros[] = '* E-mail inválido.';
        }

            if(strlen($password) < 8){
                $erros[] = '* A senha deve possuir ao menos 8 caracteres.';
        }
        }

        if(!empty($erros)){
            $_SESSION['mensagem_erro'] = $erros;
            header('Location: /projeto/public/?url=login');
            exit;
        }

        $usuarioModel = new Usuario();
        $usuario = $usuarioModel->buscarPorEmail($username);

        if (!$usuario || !password_verify($password, $usuario['senha'])) {
            $erros[] = '* E-mail ou senha incorretos.';
            $_SESSION['mensagem_erro'] = $erros;
            header('Location: /projeto/public/?url=login');
            exit;
        }


        session_regenerate_id(true);

        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['usuario_email'] = $usuario['email'];
        $_SESSION['tipo_usuario'] = $usuario['tipo_usuario'];

        header('Location: /projeto/public/?url=inicio');
        exit;
    }

    public function logout()
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        header('Location: /projeto/public/?url=login');
        exit;
    }
}