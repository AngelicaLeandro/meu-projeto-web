<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca Digital - Novo Livro</title>

    <link rel="stylesheet" href="/projeto/public/css/reset.css">
    <link rel="stylesheet" href="/projeto/public/css/style.css">
    <link rel="stylesheet" href="/projeto/public/css/tabela.css">

    <script src="/projeto/public/js/botaoNav.js" defer></script>
</head>

<body>

<div class="container-dashboard">

    <?php require_once __DIR__ . '/../components/sidebar.php'; ?>

    <main class="main-content">

        <header>
            <h1>Novo Livro</h1>

            <div class="user-info">
                <?php if (isset($_SESSION['usuario_nome'])): ?>
                    <?= htmlspecialchars($_SESSION['usuario_nome']) ?>
                <?php endif; ?>

                |
                <a href="/projeto/public/?url=logout">Sair</a>
            </div>
        </header>

        <?php if (isset($_SESSION['erro'])): ?>

            <div class="mensagem erro">
                <?= htmlspecialchars($_SESSION['erro']) ?>
            </div>

            <?php unset($_SESSION['erro']); ?>

        <?php endif; ?>

        <div style="margin-bottom: 20px;">
            <a href="/projeto/public/?url=livros">
                &larr; Voltar para listagem
            </a>
        </div>

        <form
            action="/projeto/public/?url=livros/salvar"
            method="POST"
            enctype="multipart/form-data"
            class="form-container"
        >

            <div style="display: flex; gap: 20px; margin-bottom: 15px;">

                <div style="flex: 1;">
                    <label for="nome_livro">Título</label>

                    <input
                        type="text"
                        id="nome_livro"
                        name="nome_livro"
                        required
                        style="width: 100%;"
                    >
                </div>

                <div style="flex: 1;">
                    <label for="autor">Autor</label>

                    <input
                        type="text"
                        id="autor"
                        name="autor"
                        required
                        style="width: 100%;"
                    >
                </div>

            </div>

            <div style="display: flex; gap: 20px; margin-bottom: 15px;">

                <div style="flex: 1;">
                    <label for="isbn">ISBN</label>

                    <input
                        type="text"
                        id="isbn"
                        name="isbn"
                        required
                        style="width: 100%;"
                    >
                </div>

                <div style="flex: 1;">
                    <label for="ano_publicacao">Ano de publicação</label>

                    <input
                        type="number"
                        id="ano_publicacao"
                        name="ano_publicacao"
                        min="1000"
                        max="<?= date('Y') ?>"
                        required
                        style="width: 100%;"
                    >
                </div>

            </div>

            <div style="display: flex; gap: 20px; margin-bottom: 15px;">

                <div style="flex: 1;">
                    <label for="id_subcategoria">
                        Categoria / Subcategoria
                    </label>

                    <select
                        id="id_subcategoria"
                        name="id_subcategoria"
                        required
                        style="width: 100%; padding: 8px;"
                    >

                        <option value="">
                            Selecione uma subcategoria
                        </option>

                        <?php foreach ($subcategorias as $subcategoria): ?>

                            <option
                                value="<?= $subcategoria['id_subcategoria'] ?>"
                            >
                                <?= htmlspecialchars($subcategoria['categoria']) ?>
                                -
                                <?= htmlspecialchars($subcategoria['nome']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

            </div>

            <div style="margin-bottom: 15px;">

                <label for="descricao">
                    Descrição / Sinopse
                </label>

                <textarea
                    id="descricao"
                    name="descricao"
                    rows="5"
                    required
                    maxlength="1000"
                    style="width: 100%;"
                ></textarea>

            </div>

            <div style="margin-bottom: 20px;">

                <label for="arquivo">
                    Upload do Livro (PDF)
                </label>

                <input
                    type="file"
                    id="arquivo"
                    name="arquivo"
                    accept="application/pdf"
                >

            </div>

            <div style="margin-bottom: 20px;">

                <label for="capa">
                    Capa do Livro
                </label>

                <input
                    type="file"
                    id="capa"
                    name="capa"
                    accept="image/jpeg,image/png,image/webp"
                >

            </div>

            <div>

                <button
                    type="submit"
                    class="btn-primary"
                >
                    SALVAR
                </button>

                <a
                    href="/projeto/public/?url=livros"
                    class="btn-secondary"
                    style="
                        margin-left: 10px;
                        text-decoration: none;
                        padding: 10px;
                        background: #ccc;
                        color: #000;
                        border-radius: 4px;
                    "
                >
                    CANCELAR
                </a>

            </div>

        </form>

    </main>

</div>

<?php require_once __DIR__ . '/../components/footer.php'; ?>

</body>
</html>