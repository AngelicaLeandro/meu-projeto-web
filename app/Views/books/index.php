<<<<<<< HEAD
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Biblioteca Digital - Gerenciar Livros</title>
    <link rel="stylesheet" href="/projeto/public/css/style.css">
</head>
<body>
    <div class="container-dashboard">
        <aside class="sidebar">
            <h2>Biblioteca Digital</h2>
            <nav>
                <a href="/projeto/public/?url=dashboard">Início</a>   
                <a href="/projeto/public/?url=livros" class="active">Livros</a>  
                <a href="/projeto/public/?url=usuarios">Usuários</a>    
                <a href="/projeto/public/?url=login">Sair</a>
            </nav>
        </aside>

        <main class="main-content">
            <header>
                <h1>Gerenciar Livros</h1>
                <div class="user-info">Fulano (a) | <a href="/projeto/public/?url=login">Sair</a></div>
            </header>

            <div class="actions-bar">
                <input type="text" placeholder="Buscar por título, autor ou ISBN...">
                <a href="/projeto/public/?url=livros/novo" class="btn-primary">+ NOVO LIVRO</a>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th>ISBN</th>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($livros as $livro): ?>
                        <tr>
                            <td><?= $livro['isbn'] ?></td>
                            <td><?= $livro['titulo'] ?></td>
                            <td><?= $livro['autor'] ?></td>
                            <td>
                                <button class="btn-edit">Editar</button>
                                <button class="btn-delete">Excluir</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
=======
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Biblioteca Digital - Gerenciar Livros</title>
    <link rel="stylesheet" href="/projeto/public/css/style.css">
</head>
<body>
    <div class="container-dashboard">
        <aside class="sidebar">
            <h2>Biblioteca Digital</h2>
            <nav>
                <a href="/projeto/public/?url=dashboard">Início</a>   
                <a href="/projeto/public/?url=livros" class="active">Livros</a>  
                <a href="/projeto/public/?url=usuarios">Usuários</a>    
                <a href="/projeto/public/?url=login">Sair</a>
            </nav>
        </aside>

        <main class="main-content">
            <header>
                <h1>Gerenciar Livros</h1>
                <div class="user-info">Fulano (a) | <a href="/projeto/public/?url=login">Sair</a></div>
            </header>

            <div class="actions-bar">
                <input type="text" placeholder="Buscar por título, autor ou ISBN...">
                <a href="/projeto/public/?url=livros/novo" class="btn-primary">+ NOVO LIVRO</a>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th>ISBN</th>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($livros as $livro): ?>
                        <tr>
                            <td><?= $livro['isbn'] ?></td>
                            <td><?= $livro['titulo'] ?></td>
                            <td><?= $livro['autor'] ?></td>
                            <td>
                                <button class="btn-edit">Editar</button>
                                <button class="btn-delete">Excluir</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
>>>>>>> a82d2ffe981e48ce440ee55a3d828e58a2c3c99f
</html>