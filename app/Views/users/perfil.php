<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Biblioteca Digital - Editar Usuário</title>

    <link rel="stylesheet" href="<?= BASE_URL ?>css/reset.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/formulario.css">


    <script src="<?= BASE_URL ?>/js/botaoNav.js" defer></script>
</head>

<body>

<div class="container-dashboard">

    <?php require_once __DIR__ . '/../components/sidebar.php'; ?>

    <main class="main-content">

        <header>

            <h1>Perfil</h1>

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

        <div style="margin-bottom: 20px;">

            <a href="<?= BASE_URL ?>?url=inicio">
                &larr; Voltar para a página inicial
            </a>

        </div>

        <form
            action="<?= BASE_URL ?>?url=usuarios/atualizar"
            method="POST"
            enctype="multipart/form-data"
            class="form-container"
        >

        
            <div style="display: flex; gap: 20px; align-items: center; margin-bottom: 20px;">

                <div class="foto_perfil" id = "previaFoto">
                    <?php if(!empty($usuario['foto_perfil'])):?>
                        <img src="<?= BASE_URL ?>uploads/perfis/<?= htmlspecialchars($usuario['foto_perfil']) ?>">
                    <?php else: ?>

                    <span>
                        Foto
                    </span>
                    <?php endif;?>

                </div>

            </div>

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
                    readonly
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
                        readonly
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
                        readonly

                       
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
                        readonly
                    >

                </div>

            </div>

            <div style="display: flex; gap: 20px; margin-bottom: 20px;">

                <div style="flex: 1;">

                    <label for="tipo_usuario">
                        Tipo de Usuário
                    </label>

                        <input id="tipo_usuario"
                        name="tipo_usuario"
                        value="<?= htmlspecialchars($usuario['tipo_usuario']) ?>"
                        readonly
                        >


                    </select>

                </div>
            </div>
                

        </form>

    </main>

</div>

<?php require_once __DIR__ . '/../components/footer.php'; ?>


</body>
</html>