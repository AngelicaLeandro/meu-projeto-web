<?php

namespace app\Controllers;
use app\Models\Usuario;

class UserController {
    
    public function index() {
        $usuarios = [
            ['nome' => 'Roger Ibañez', 'cpf' => '111.111.111-11', 'email' => 'ibanez.roger@gmail.com'],
            ['nome' => 'Weverton Pereira', 'cpf' => '111.111.111-11', 'email' => 'w.pereira@outlook.com'],
            ['nome' => 'Matheus Cunha', 'cpf' => '111.111.111-11', 'email' => 'math.cunha09@gmail.com']
        ];
        require_once __DIR__ . '/../Views/users/index.php';
    }

    public function create() {
        require_once __DIR__ . '/../Views/users/create.php';
    }

    public function save(){
        $nome = $_POST['nome'] ?? '';
        $email = $_POST['email'] ?? '';
        $telefone = $_POST['senha']?? '';
        $cpf = $_POST['cpf'] ?? '';
        $senha=$_POST['senha']??'';
        $tipo_usuario = $_POST['tipo_usuario'] ?? '';

        $senha = password_hash($senha, PASSWORD_DEFAULT);
        $foto_perfil = null;

        $model = new Usuario();
        $model->inserir($nome,$email,$senha,$telefone,$foto_perfil,$cpf,$tipo_usuario);

    }
}