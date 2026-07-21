<<<<<<< HEAD
<?php

class BookController {
    
    public function index() {
        $livros = [
            ['isbn' => '978-8542225853', 'titulo' => 'Quarta Asa', 'autor' => 'Rebecca Yarros'],
            ['isbn' => '978-6580309313', 'titulo' => 'Torto Arado', 'autor' => 'Itamar Vieira Junior'],
            ['isbn' => '978-6555871784', 'titulo' => 'Tudo é Rio', 'autor' => 'Carla Madeira'],
            ['isbn' => '978-8584390670', 'titulo' => 'O Alquimista', 'autor' => 'Paulo Coelho']
        ];
        require_once __DIR__ . '/../Views/books/index.php';
    }

    public function create() {
        require_once __DIR__ . '/../Views/books/create.php';
    }
=======
<?php

class BookController {
    
    public function index() {
        $livros = [
            ['isbn' => '978-8542225853', 'titulo' => 'Quarta Asa', 'autor' => 'Rebecca Yarros'],
            ['isbn' => '978-6580309313', 'titulo' => 'Torto Arado', 'autor' => 'Itamar Vieira Junior'],
            ['isbn' => '978-6555871784', 'titulo' => 'Tudo é Rio', 'autor' => 'Carla Madeira'],
            ['isbn' => '978-8584390670', 'titulo' => 'O Alquimista', 'autor' => 'Paulo Coelho']
        ];
        require_once __DIR__ . '/../Views/books/index.php';
    }

    public function create() {
        require_once __DIR__ . '/../Views/books/create.php';
    }
>>>>>>> a82d2ffe981e48ce440ee55a3d828e58a2c3c99f
}