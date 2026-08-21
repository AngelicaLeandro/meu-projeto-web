<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca Digital - Dashboard</title>
    <link rel="stylesheet" href="/projeto/public/css/reset.css">
    <link rel="stylesheet" href="/projeto/public/css/tabela.css">
    <link rel="stylesheet" href="/projeto/public/css/admin.css">
    <script src="/projeto/public/js/botaoNav.js" defer></script>
</head>
<body>
    <div class="container-dashboard">
        <aside class="sidebar">
            <h2>Biblioteca Digital</h2>
                <button id="btn-nav">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>     

            <nav class="navbar">
                <ul class = "menu">
                    <li>
                        <a href="/projeto/public/?url=dashboard" class="active">Início</a>
                    </li>
                    <li>
                        <a href="/projeto/public/?url=livros">Livros</a>  
                    </li>
                    <li>
                        <a href="/projeto/public/?url=usuarios">Usuários</a>    
                    </li>
                    <li>
                        <a href="/projeto/public/?url=login">Sair</a>
                    </li>
                </ul>    
            </nav>
        </aside>

        <main class="main-content">
            <header>
                <h1>Olá, fulano (a)!</h1>
                <div class="user-info"> <a href="/projeto/public/?url=login">Sair</a></div>
            </header>

            <p>Acompanhe o resumo das atividades hoje.</p>

            <div class="stats-container" >
                <div class="stat-box">
                    <h3>LIVROS</h3>
                    <h2><?= $stats['livros'] ?></h2>
                    <p>Cadastrados</p>
                </div>
                <div class="stat-box" >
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
    <footer>
        <h2>&copy; <?= date('Y') ?>  Biblioteca digital</h2>
        <p>Todos os direitos reservados</p>
    </footer>
</body>
</html>