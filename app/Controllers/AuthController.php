<<<<<<< HEAD
<?php

class AuthController {
    
    public function index() {
        require_once __DIR__ . '/../Views/auth/login.php';
    }

    public function logout() {
        header('Location: /projeto/public/?url=login');
    }
=======
<?php

class AuthController {
    
    public function index() {
        require_once __DIR__ . '/../Views/auth/login.php';
    }

    public function logout() {
        header('Location: /projeto/public/?url=login');
    }
>>>>>>> a82d2ffe981e48ce440ee55a3d828e58a2c3c99f
}