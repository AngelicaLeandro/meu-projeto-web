<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Biblioteca Digital - Gerenciar Usuários</title>

    <link rel="stylesheet" href="<?= BASE_URL ?>css/reset.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/actionsBar.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/tabela.css">

    <script src="<?= BASE_URL ?>js/botaoNav.js" defer></script>
</head>

<body>

<div class="container-dashboard">

    <?php require_once __DIR__ . '/../components/sidebar.php'; ?>

    <main class="main-content">

        <header>

            <h1>Gerenciar Usuários</h1>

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
                    value="usuarios"
                >

                <input
                    class="busca"
                    name="busca"
                    type="text"
                    placeholder="Pesquisar por nome, CPF ou e-mail..."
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

            <a
                href="<?= BASE_URL ?>?url=usuarios/novo"
                class="btn-primary"
            >
                + NOVO USUÁRIO
            </a>

        </div>
       
        <div>
            
        <table class="data-table">

            <thead>

                <tr>
                    <th>Nome</th>
                    <th>CPF</th>
                    <th>E-mail</th>
                    <th>Telefone</th>
                    <th>Tipo</th>
                    <th>Ações</th>
                </tr>

            </thead>

            <tbody>

                <?php if (empty($usuarios)): ?>

                    <tr>

                        <td
                            colspan="6"
                            style="text-align: center;"
                        >
                            Nenhum usuário encontrado.
                        </td>

                    </tr>

                <?php else: ?>

                    <?php foreach ($usuarios as $usuario): ?>

                        <tr>

                            <td data-label="Nome">
                                <?= htmlspecialchars($usuario['nome']) ?>
                            </td>

                            <td data-label="CPF">
                                <?= htmlspecialchars($usuario['cpf']) ?>
                            </td>

                            <td data-label="E-mail">
                                <?= htmlspecialchars($usuario['email']) ?>
                            </td>

                            <td data-label="Telefone">
                                <?= htmlspecialchars($usuario['telefone']) ?>
                            </td>

                            <td data-label="Tipo de usuário">
                                <?= htmlspecialchars($usuario['tipo_usuario']) ?>
                            </td>

                            <td>

                                <div class="btns-editar">

                                    <a
                                        href="<?= BASE_URL ?>?url=usuarios/editar&id=<?= $usuario['id'] ?>"
                                        class="btn-edit"
                                    ><i class="bi bi-pencil-square"></i>
                                        Editar
                                    </a>

                                    <a
                                        href="<?= BASE_URL ?>?url=usuarios/excluir&id=<?= $usuario['id'] ?>"
                                        class="btn-delete"
                                        onclick="return confirm('Tem certeza que deseja excluir este usuário?');"
                                    ><i class="bi bi-trash"></i>
                                        Excluir
                                    </a>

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