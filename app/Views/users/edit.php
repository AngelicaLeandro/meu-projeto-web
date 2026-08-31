<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Biblioteca Digital - Editar Usuário</title>

    <link rel="stylesheet" href="/projeto/public/css/reset.css">
    <link rel="stylesheet" href="/projeto/public/css/style.css">

    <script src="/projeto/public/js/botaoNav.js" defer></script>
</head>

<body>

<div class="container-dashboard">

    <?php require_once __DIR__ . '/../components/sidebar.php'; ?>

    <main class="main-content">

        <header>

            <h1>Editar Usuário</h1>

            <div class="user-info">

                <?php if (isset($_SESSION['usuario_nome'])): ?>
                    <?= htmlspecialchars($_SESSION['usuario_nome']) ?>
                <?php endif; ?>

                |
                <a href="/projeto/public/?url=logout">
                    Sair
                </a>

            </div>

        </header>

        <div style="margin-bottom: 20px;">

            <a href="/projeto/public/?url=usuarios">
                &larr; Voltar para listagem
            </a>

        </div>

        <form
            action="/projeto/public/?url=usuarios/atualizar"
            method="POST"
            enctype="multipart/form-data"
            class="form-container"
        >

            <input
                type="hidden"
                name="id"
                value="<?= $usuario['id'] ?>"
            >

            <div style="margin-bottom: 15px;">

                <label for="nome">
                    Nome Completo
                </label>

                <input
                    type="text"
                    id="nome"
                    name="nome"
                    value="<?= htmlspecialchars($usuario['nome']) ?>"
                    required
                    style="width: 100%;"
                >

            </div>

            <div style="display: flex; gap: 20px; margin-bottom: 15px;">

                <div style="flex: 1;">

                    <label for="cpf">
                        CPF
                    </label>

                    <input
                        type="text"
                        id="cpf"
                        name="cpf"
                        value="<?= htmlspecialchars($usuario['cpf']) ?>"
                        required
                        style="width: 100%;"
                    >

                </div>

                <div style="flex: 1;">

                    <label for="email">
                        E-mail
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= htmlspecialchars($usuario['email']) ?>"
                        required
                        style="width: 100%;"
                    >

                </div>

                <div style="flex: 1;">

                    <label for="telefone">
                        Telefone
                    </label>

                    <input
                        type="text"
                        id="telefone"
                        name="telefone"
                        value="<?= htmlspecialchars($usuario['telefone']) ?>"
                        style="width: 100%;"
                    >

                </div>

            </div>

            <div style="display: flex; gap: 20px; margin-bottom: 20px;">

                <div style="flex: 1;">

                    <label for="tipo_usuario">
                        Tipo de Usuário
                    </label>

                    <select
                        id="tipo_usuario"
                        name="tipo_usuario"
                        style="width: 100%; padding: 5px;"
                    >

                        <option
                            value="leitor"
                            <?= $usuario['tipo_usuario'] === 'leitor' ? 'selected' : '' ?>
                        >
                            Leitor
                        </option>

                        <option
                            value="administrador"
                            <?= $usuario['tipo_usuario'] === 'administrador' ? 'selected' : '' ?>
                        >
                            Administrador
                        </option>

                    </select>

                </div>

                <div style="flex: 1;">

                    <label for="foto_perfil">
                        Alterar foto
                    </label>

                    <input
                        type="file"
                        id="foto_perfil"
                        name="foto_perfil"
                        accept="image/jpeg,image/png,image/webp"
                        style="width: 100%;"
                    >

                </div>

            </div>

            <div>

                <button
                    type="submit"
                    class="btn-primary"
                >
                    ATUALIZAR
                </button>

                <a
                    href="/projeto/public/?url=usuarios"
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