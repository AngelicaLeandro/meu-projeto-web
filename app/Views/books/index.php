<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Biblioteca Digital - Gerenciar Livros</title>

    <link rel="stylesheet" href="<?= BASE_URL ?>css/reset.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/actionsBar.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/livros.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/tabela.css">

    <script src="<?= BASE_URL ?>js/botaoNav.js" defer></script> 
</head>

<body>

<div class="container-dashboard">

    <?php require_once __DIR__ . '/../components/sidebar.php'; ?>

    <main class="main-content">

        <header>
            <h1>Gerenciar Livros</h1>

            <div class="user-info">

                <?php if (isset($_SESSION['usuario_nome'])): ?>
                    <?= htmlspecialchars($_SESSION['usuario_nome']) ?>
                <?php endif; ?>

                |

                <a href="<?= BASE_URL ?>?url=logout">
                    Sair
                </a>

            </div>
        </header>

        <?php if (isset($_SESSION['sucesso'])): ?>

            <div class="mensagem sucesso">
                <?= htmlspecialchars($_SESSION['sucesso']) ?>
            </div>

            <?php unset($_SESSION['sucesso']); ?>

        <?php endif; ?>

        <?php if (isset($_SESSION['erro'])): ?>

            <div class="mensagem erro">
                <?= htmlspecialchars($_SESSION['erro']) ?>
            </div>

            <?php unset($_SESSION['erro']); ?>

        <?php endif; ?>

        <div class="actions-bar">

            <form
                action="<?= BASE_URL ?>"
                method="GET"
                class="form-busca"
            >

                <input
                    type="hidden"
                    name="url"
                    value="livros"
                >

                <input
                    class="busca"
                    name="busca"
                    type="text"
                    placeholder="Buscar por título, autor ou ISBN..."
                    value="<?= htmlspecialchars($_GET['busca'] ?? '') ?>"
                >

                <button
                    id="btn-busca"
                    type="submit"
                    aria-label="Pesquisar"
                >
                    <i class="bi bi-search"></i>
                </button>

            </form>

            <?php if (
                isset($_SESSION['tipo_usuario']) &&
                $_SESSION['tipo_usuario'] === 'administrador'
            ): ?>

                <a
                    href="<?= BASE_URL ?>?url=livros/novo"
                    class="btn-primary"
                >
                    + NOVO LIVRO
                </a>

            <?php endif; ?>

        </div>

        <table class="data-table">

            <thead>

                <tr>
                    <th>Capa</th>
                    <th>ISBN</th>
                    <th>Título</th>
                    <th>Autor</th>
                    <th>Categoria</th>
                    <th>Ano</th>
                    <th>Ações</th>
                </tr>

            </thead>

            <tbody>

                <?php if (empty($livros)): ?>

                    <tr>

                        <td
                            colspan="7"
                            style="text-align: center;"
                        >
                            Nenhum livro encontrado.
                        </td>

                    </tr>

                <?php else: ?>

                    <?php foreach ($livros as $livro): ?>

                        <tr>

                            <td data-label="Capa">

                                <?php if (!empty($livro['capa'])): ?>

                                    <img
                                        src="<?= BASE_URL ?>uploads/capas/<?= htmlspecialchars($livro['capa']) ?>"
                                        alt="Capa de <?= htmlspecialchars($livro['nome_livro']) ?>"
                                        style="width: 60px; height: 85px; object-fit: cover; border-radius: 5px;"
                                    >

                                <?php else: ?>

                                    <span>Sem capa</span>

                                <?php endif; ?>

                            </td>

                            <td data-label ="ISBN">
                                <?= htmlspecialchars($livro['isbn']) ?>
                            </td>

                            <td data-label="Título">
                                <?= htmlspecialchars($livro['nome_livro']) ?>
                            </td>

                            <td data-label="Autor">
                                <?= htmlspecialchars($livro['autor']) ?>
                            </td>

                            <td data-label="Categoria">
                                <?= htmlspecialchars($livro['categoria']) ?>
                                -
                                <?= htmlspecialchars($livro['subcategoria']) ?>
                            </td>

                            <td data-label="Ano">
                                <?= date(
                                    'Y',
                                    strtotime($livro['ano_publicacao'])
                                ) ?>
                            </td>

                            <td>

                                <div class="btns-editar">

                                    <?php if (
                                        isset($_SESSION['tipo_usuario']) &&
                                        $_SESSION['tipo_usuario'] === 'administrador'
                                    ): ?>

                                        <a
                                            href="<?= BASE_URL ?>?url=livros/editar&id=<?= $livro['id_livro'] ?>"
                                            class="btn-edit"
                                        ><i class="bi bi-pencil-square"></i>
                                            Editar
                                        </a>

                                        <a
                                            href="<?= BASE_URL ?>?url=livros/excluir&id=<?= $livro['id_livro'] ?>"
                                            class="btn-delete"
                                            onclick="return confirm('Tem certeza que deseja excluir este livro?');"
                                        ><i class="bi bi-trash"></i>
                                            Excluir
                                        </a>

                                    <?php else: ?>

                                        <span>—</span>

                                    <?php endif; ?>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>

    </main>

</div>

<?php require_once __DIR__ . '/../components/footer.php'; ?>

</body>
</html>