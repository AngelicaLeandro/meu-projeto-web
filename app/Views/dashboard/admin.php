<<<<<<< HEAD
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Biblioteca Digital - Dashboard</title>
    <link rel="stylesheet" href="/projeto/public/css/style.css">
</head>
<body>
    <div class="container-dashboard">
        <aside class="sidebar">
            <h2>Biblioteca Digital</h2>
            <nav>
                <a href="/projeto/public/?url=dashboard" class="active">Início</a>   
                <a href="/projeto/public/?url=livros">Livros</a>  
                <a href="/projeto/public/?url=usuarios">Usuários</a>    
                <a href="/projeto/public/?url=login">Sair</a>
            </nav>
        </aside>

        <main class="main-content">
            <header>
                <h1>Olá, fulano (a)!</h1>
                <div class="user-info">Fulano (a) | <a href="/projeto/public/?url=login">Sair</a></div>
            </header>

            <p>Acompanhe o resumo das atividades hoje.</p>

            <div class="stats-container" style="display: flex; gap: 20px; margin-bottom: 20px;">
                <div class="stat-box" style="background: #e0e0e0; padding: 20px; border-radius: 8px;">
                    <h3>LIVROS</h3>
                    <h2><?= $stats['livros'] ?></h2>
                    <p>Cadastrados</p>
                </div>
                <div class="stat-box" style="background: #e0e0e0; padding: 20px; border-radius: 8px;">
                    <h3>USUÁRIOS</h3>
                    <h2><?= $stats['usuarios'] ?></h2>
                    <p>Ativos</p>
                </div>
            </div>

            <h3>Livros Adicionados Recentemente</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>Ano</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentes as $recente): ?>
                        <tr>
                            <td><?= $recente['titulo'] ?></td>
                            <td><?= $recente['autor'] ?></td>
                            <td><?= $recente['ano'] ?></td>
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
    <title>Biblioteca Digital - Dashboard</title>
    <link rel="stylesheet" href="/projeto/public/css/style.css">
</head>
<body>
    <div class="container-dashboard">
        <aside class="sidebar">
            <h2>Biblioteca Digital</h2>
            <nav>
                <a href="/projeto/public/?url=dashboard" class="active">Início</a>   
                <a href="/projeto/public/?url=livros">Livros</a>  
                <a href="/projeto/public/?url=usuarios">Usuários</a>    
                <a href="/projeto/public/?url=login">Sair</a>
            </nav>
        </aside>

        <main class="main-content">
            <header>
                <h1>Olá, fulano (a)!</h1>
                <div class="user-info">Fulano (a) | <a href="/projeto/public/?url=login">Sair</a></div>
            </header>

            <p>Acompanhe o resumo das atividades hoje.</p>

            <div class="stats-container" style="display: flex; gap: 20px; margin-bottom: 20px;">
                <div class="stat-box" style="background: #e0e0e0; padding: 20px; border-radius: 8px;">
                    <h3>LIVROS</h3>
                    <h2><?= $stats['livros'] ?></h2>
                    <p>Cadastrados</p>
                </div>
                <div class="stat-box" style="background: #e0e0e0; padding: 20px; border-radius: 8px;">
                    <h3>USUÁRIOS</h3>
                    <h2><?= $stats['usuarios'] ?></h2>
                    <p>Ativos</p>
                </div>
            </div>

            <h3>Livros Adicionados Recentemente</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>Ano</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentes as $recente): ?>
                        <tr>
                            <td><?= $recente['titulo'] ?></td>
                            <td><?= $recente['autor'] ?></td>
                            <td><?= $recente['ano'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
>>>>>>> a82d2ffe981e48ce440ee55a3d828e58a2c3c99f
</html>