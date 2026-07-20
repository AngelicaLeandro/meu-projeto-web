<?php

class AuthController {
    
    public function index() {
        require_once __DIR__ . '/../Views/auth/login.php';
    }

    public function logout() {
        header('Location: /projeto/public/?url=login');
    }
}