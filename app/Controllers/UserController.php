<<<<<<< HEAD
<?php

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
=======
<?php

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
>>>>>>> a82d2ffe981e48ce440ee55a3d828e58a2c3c99f
}