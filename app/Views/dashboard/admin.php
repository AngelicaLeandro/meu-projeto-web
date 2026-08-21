<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca Digital - Dashboard</title>
    <link rel="stylesheet" href="/projeto/public/css/reset.css">
    <link rel="stylesheet" href="/projeto/public/css/style.css">
    <link rel="stylesheet" href="/projeto/public/css/admin.css">
    <link rel="stylesheet" href="/projeto/public/css/tabela.css">

    <script src="/projeto/public/js/botaoNav.js" defer></script>
    
</head>
<body>
    <div class="container-dashboard">
        <?php require_once __DIR__ . '/../components/sidebar.php'; ?> 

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

    <?php require_once __DIR__ . '/../components/footer.php'; ?>   

</body>
</html>