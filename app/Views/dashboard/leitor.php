<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Biblioteca Digital - Início</title>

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
        href="/projeto/public/css/inicio.css"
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

            <h1>Início</h1>

            <div class="user-info">

                <?= htmlspecialchars($_SESSION['usuario_nome'] ?? '') ?>

                |

                <a href="/projeto/public/?url=logout">
                    Sair
                </a>

            </div>

        </header>

        <section class="inicio-conteudo">

            <div class="inicio-boas-vindas">

                <h2>
                    Bem-vindo,
                    <?= htmlspecialchars($_SESSION['usuario_nome'] ?? '') ?>!
                </h2>

                <p>
                    Consulte os livros disponíveis na Biblioteca Digital.
                </p>

            </div>

            <div class="inicio-acesso">

                <a
                    href="/projeto/public/?url=livros"
                    class="inicio-card"
                >

                    <div class="inicio-card-conteudo">

                        <h3>Livros</h3>

                        <p>
                            Consulte o acervo disponível na Biblioteca Digital.
                        </p>

                    </div>

                    <span class="inicio-card-seta">
                        →
                    </span>

                </a>

                <?php if (
                    isset($_SESSION['tipo_usuario']) &&
                    $_SESSION['tipo_usuario'] === 'administrador'
                ): ?>

                    <a
                        href="/projeto/public/?url=usuarios"
                        class="inicio-card"
                    >

                        <div class="inicio-card-conteudo">

                            <h3>Usuários</h3>

                            <p>
                                Gerencie os usuários cadastrados na Biblioteca Digital.
                            </p>

                        </div>

                        <span class="inicio-card-seta">
                            →
                        </span>

                    </a>

                <?php endif; ?>

            </div>

            <section class="livros-recentes">

                <div class="secao-titulo">

                    <h2>
                        Livros Adicionados Recentemente
                    </h2>

                    <a
                        href="/projeto/public/?url=livros"
                    >
                        Ver todos
                    </a>

                </div>

                <?php if (!empty($recentes)): ?>

                    <div class="livros-recentes-grid">

                        <?php foreach ($recentes as $livro): ?>

                            <div class="livro-recente">

                                <div class="livro-capa">

                                    <?php if (!empty($livro['capa'])): ?>

                                        <img
                                            src="/projeto/public/uploads/capas/<?= htmlspecialchars($livro['capa']) ?>"
                                            alt="Capa de <?= htmlspecialchars($livro['titulo']) ?>"
                                        >

                                    <?php else: ?>

                                        <div class="sem-capa">
                                            Sem capa
                                        </div>

                                    <?php endif; ?>

                                </div>

                                <div class="livro-info">

                                    <h3>
                                        <?= htmlspecialchars($livro['titulo']) ?>
                                    </h3>

                                    <p>
                                        <?= htmlspecialchars($livro['autor']) ?>
                                    </p>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    </div>

                <?php else: ?>

                    <div class="nenhum-livro">

                        <p>
                            Nenhum livro foi adicionado recentemente.
                        </p>

                    </div>

                <?php endif; ?>

            </section>

        </section>

    </main>

</div>

<?php require_once __DIR__ . '/../components/footer.php'; ?>

</body>

</html>