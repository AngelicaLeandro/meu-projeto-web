<?php

class DashboardController {
    
    public function admin() {
        $stats = ['livros' => '2.571', 'usuarios' => '1.890'];
        $recentes = [
            ['capa' => 'tempestade.jpg', 'titulo' => 'Tempestade de Ônix', 'autor' => 'Rebecca Yarros', 'ano' => 2025],
            ['capa' => 'alchemised.jpg', 'titulo' => 'Alchemised', 'autor' => 'SenLinYu', 'ano' => 2025]
        ];
        require_once __DIR__ . '/../Views/dashboard/admin.php';
    }

    public function leitor() {
        $populares = [
            ['titulo' => 'Verity', 'autor' => 'Colleen Hoover'],
            ['titulo' => 'A empregada', 'autor' => 'Freida McFadden']
        ];
        require_once __DIR__ . '/../Views/dashboard/leitor.php';
    }
}