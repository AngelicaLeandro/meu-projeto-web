<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca Digital - Gerenciar Usuários</title>
    <link rel="stylesheet" href="/projeto/public/css/reset.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/projeto/public/css/actionsBar.css">
    <link rel="stylesheet" href="/projeto/public/css/style.css">
    <link rel="stylesheet" href="/projeto/public/css/tabela.css">
    <script src="/projeto/public/js/botaoNav.js" defer></script>
</head>
<body>
    <div class="container-dashboard">
        <?php require_once __DIR__ . '/../components/sidebar.php'; ?>  

        <main class="main-content">
             <header>
                <h1>Gerenciar Usuários</h1>
                <div class="user-info">Fulano (a) | <a href="/projeto/public/?url=login">Sair</a></div>
            </header>
            

            <div class="actions-bar">
                <form action="/projeto/public/?url=usuarios" method="GET" class="form-busca">

                    <input class = "busca" name="busca" type="text" placeholder="Pesquisar por nome, CPF ou e-mail...">
                   <button id="btn-busca" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </form>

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
                            <td >
                                <div class="btns-editar">
                                    <button class="btn-edit">Editar</button>
                                     <button class="btn-delete">Excluir</button>
                                </div>
                                
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>
    <?php require_once __DIR__ . '/../components/footer.php'; ?>   
</body>
</html>