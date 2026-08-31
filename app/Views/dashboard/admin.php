<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Biblioteca Digital - Dashboard</title>

    <link
        rel="stylesheet"
        href="/projeto/public/css/reset.css"
    >

    <link
        rel="stylesheet"
        href="/projeto/public/css/style.css"
    >

    <link
        rel="stylesheet"
        href="/projeto/public/css/admin.css"
    >

    <link
        rel="stylesheet"
        href="/projeto/public/css/tabela.css"
    >

    <script
        src="/projeto/public/js/botaoNav.js"
        defer
    ></script>

</head>

<body>

<div class="container-dashboard">

    <?php require_once __DIR__ . '/../components/sidebar.php'; ?>

    <main class="main-content">

        <header>

            <h1>
                Olá, <?= htmlspecialchars($_SESSION['usuario_nome'] ?? 'Administrador') ?>!
            </h1>

            <div class="user-info">

                <a href="/projeto/public/?url=logout">
                    Sair
                </a>

            </div>

        </header>

        <p>
            Acompanhe o resumo das atividades hoje.
        </p>

        <div class="stats-container">

            <div class="stat-box">

                <h3>
                    LIVROS
                </h3>

                <h2>
                    <?= $stats['livros'] ?>
                </h2>

                <p>
                    Cadastrados
                </p>

            </div>

            <a
                href="/projeto/public/?url=usuarios"
                style="text-decoration: none; color: inherit;"
            >

                <div class="stat-box">

                    <h3>
                        USUÁRIOS
                    </h3>

                    <h2>
                        <?= $stats['usuarios'] ?>
                    </h2>

                    <p>
                        Ativos
                    </p>

                </div>

            </a>

        </div>

        <h3>
            Livros Adicionados Recentemente
        </h3>

        <table class="data-table">

            <thead>

                <tr>

                    <th>
                        Capa
                    </th>

                    <th>
                        Título
                    </th>

                    <th>
                        Autor
                    </th>

                    <th>
                        Ano
                    </th>

                </tr>

            </thead>

            <tbody>

                <?php if (empty($recentes)): ?>

                    <tr>

                        <td
                            colspan="4"
                            style="text-align: center;"
                        >
                            Nenhum livro cadastrado recentemente.
                        </td>

                    </tr>

                <?php else: ?>

                    <?php foreach ($recentes as $recente): ?>

                        <tr>

                            <td>

                                <?php if (!empty($recente['capa'])): ?>

                                    <img
                                        src="/projeto/public/uploads/capas/<?= htmlspecialchars($recente['capa']) ?>"
                                        alt="Capa de <?= htmlspecialchars($recente['titulo']) ?>"
                                        style="width: 60px; height: 80px; object-fit: cover; border-radius: 4px;"
                                    >

                                <?php else: ?>

                                    <span>
                                        Sem capa
                                    </span>

                                <?php endif; ?>

                            </td>

                            <td>
                                <?= htmlspecialchars($recente['titulo']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($recente['autor']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($recente['ano']) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>

    </main>

</div>

</body>

</html>