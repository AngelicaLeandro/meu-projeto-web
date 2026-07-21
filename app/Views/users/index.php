<<<<<<< HEAD
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Biblioteca Digital - Gerenciar Usuários</title>
    <link rel="stylesheet" href="/projeto/public/css/style.css">
</head>
<body>
    <div class="container-dashboard">
        <aside class="sidebar">
            <h2>Biblioteca Digital</h2>
            <nav>
                <a href="/projeto/public/?url=dashboard">Início</a>   
                <a href="/projeto/public/?url=livros">Livros</a>  
                <a href="/projeto/public/?url=usuarios" class="active">Usuários</a>    
                <a href="/projeto/public/?url=login">Sair</a>
            </nav>
        </aside>

        <main class="main-content">
            <header>
                <h1>Gerenciar Usuários</h1>
                <div class="user-info">Fulano (a) | <a href="/projeto/public/?url=login">Sair</a></div>
            </header>

            <div class="actions-bar">
                <input type="text" placeholder="Pesquisar por nome, CPF ou e-mail...">
                <a href="/projeto/public/?url=usuarios/novo" class="btn-primary">+ NOVO USUÁRIO</a>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>CPF</th>
                        <th>E-mail</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $usuario): ?>
                        <tr>
                            <td><?= $usuario['nome'] ?></td>
                            <td><?= $usuario['cpf'] ?></td>
                            <td><?= $usuario['email'] ?></td>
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
    <title>Biblioteca Digital - Gerenciar Usuários</title>
    <link rel="stylesheet" href="/projeto/public/css/style.css">
</head>
<body>
    <div class="container-dashboard">
        <aside class="sidebar">
            <h2>Biblioteca Digital</h2>
            <nav>
                <a href="/projeto/public/?url=dashboard">Início</a>   
                <a href="/projeto/public/?url=livros">Livros</a>  
                <a href="/projeto/public/?url=usuarios" class="active">Usuários</a>    
                <a href="/projeto/public/?url=login">Sair</a>
            </nav>
        </aside>

        <main class="main-content">
            <header>
                <h1>Gerenciar Usuários</h1>
                <div class="user-info">Fulano (a) | <a href="/projeto/public/?url=login">Sair</a></div>
            </header>

            <div class="actions-bar">
                <input type="text" placeholder="Pesquisar por nome, CPF ou e-mail...">
                <a href="/projeto/public/?url=usuarios/novo" class="btn-primary">+ NOVO USUÁRIO</a>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>CPF</th>
                        <th>E-mail</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $usuario): ?>
                        <tr>
                            <td><?= $usuario['nome'] ?></td>
                            <td><?= $usuario['cpf'] ?></td>
                            <td><?= $usuario['email'] ?></td>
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