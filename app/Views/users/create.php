<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Biblioteca Digital - Cadastrar Usuário</title>

    <link
        rel="stylesheet"
        href="<?= BASE_URL ?>css/reset.css"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
    >
  

    <link
        rel="stylesheet"
        href="<?= BASE_URL ?>css/style.css"
    >

    <link
        rel="stylesheet"
        href="<?= BASE_URL ?>css/formulario.css"
    >

    <script
        src="<?= BASE_URL ?>js/botaoNav.js"
        defer
    ></script>

</head>

<body>

<div class="container-dashboard">

    <?php require_once __DIR__ . '/../components/sidebar.php'; ?>

    <main class="main-content">

        <header>

            <h1>
                Cadastrar Usuário
            </h1>

            <div class="user-info">

                <?= htmlspecialchars($_SESSION['usuario_nome'] ?? '') ?>

                |

                <a href="<?= BASE_URL ?>?url=logout">
                    Sair
                </a>

            </div>

        </header>

        <div style="margin-bottom: 20px;">

            <a href="<?= BASE_URL ?>?url=usuarios" >
                &larr; Voltar para listagem
            </a>

        </div>

        <?php if (!empty($_SESSION['erro'])): ?>

            <div class="mensagem erro">
                <?php foreach ($_SESSION['erro'] as $erro): ?>
                    <p><?= htmlspecialchars($erro) ?></p>
                <?php endforeach; ?>

            </div>

            <?php unset($_SESSION['erro']); ?>

        <?php endif; ?>

        <form 
            action="<?= BASE_URL ?>?url=usuarios/salvar"
            method="POST"
            enctype="multipart/form-data"
            class="form-container"
            novalidate
        >

            <div style="display: flex; gap: 20px; align-items: center; margin-bottom: 20px;">

                <div class="foto_perfil" id = "previaFoto">

                    <span>
                        Foto
                    </span>

                </div>

                <div class="input-foto-container">

                    <input
                        type="file"
                        id="foto_perfil"
                        name="foto_perfil"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                </div>

            </div>

            <div style="margin-bottom: 15px;">

                <label for="nome">
                    Nome Completo
                </label>

                <input
                    type="text"
                    id="nome"
                    name="nome"
                    required
                    maxlength="100"
                    placeholder ="Digite o nome completo"
                    value="<?= htmlspecialchars($nome ?? '') ?>"
                >

            </div>

            <div
                style="display: flex; gap: 20px; margin-bottom: 15px;"
            >

                <div style="flex: 1;">

                    <label for="cpf">
                        CPF
                    </label>

                    <input
                        type="text"
                        id="cpf"
                        name="cpf"
                        required
                        maxlength="14"
                        placeholder ="000.000.000-00"
                        value="<?=htmlspecialchars($cpf ?? '') ?>"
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
                        required
                        maxlength="100"
                        placeholder = "exemplo@email.com"
                        value = "<?=htmlspecialchars($email ?? '')?>"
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
                        required
                        maxlength="20"
                        placeholder="(00) 00000-0000"
                        value = "<?=htmlspecialchars($telefone ?? '') ?>"
                    >

                </div>

            </div>

            <div
                style="display: flex; gap: 20px; margin-bottom: 20px;"
            >

                <div style="flex: 1;">

                    <label for="senha">
                        Senha
                    </label>

                    <div class="input-password-wrapper">

                    <input
                        type="password"
                        id="senha"
                        name="senha"
                        required
                        minlength="6"
                        placeholder="Exemplo@1"
                    >

                     <button
                        type="button"
                        id="togglePassword"
                        class="btn-toggle-password"
                        aria-label="Mostrar senha"
                    >

                        <svg
                            id="eyeIcon"
                            width="20"
                            height="20"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                        >

                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>

                            <circle
                                cx="12"
                                cy="12"
                                r="3"
                            ></circle>

                        </svg>

                    </button>
                    </div>

                </div>

                <div style="flex: 1;">

                    <label for="tipo_usuario">
                        Tipo de Usuário
                    </label>

                    <select
                        id="tipo_usuario"
                        name="tipo_usuario"
                        required
                        style="padding: 5px;"
                    >

                        <option value="leitor">
                            Leitor
                        </option>

                        <option value="administrador">
                            Administrador
                        </option>

                    </select>

                </div>

            </div>

            <div>

                <button
                    type="submit"
                    class="btn-primary"
                >
                    SALVAR
                </button>

                <a
                    href="<?= BASE_URL ?>?url=usuarios"
                    class="btn-secondary"
                >
                    CANCELAR
                </a>

            </div>

        </form>

    </main>

</div>

<?php require_once __DIR__ . '/../components/footer.php'; ?>

<script>

const togglePassword = document.querySelector('#togglePassword');
const password = document.querySelector('#senha');

togglePassword.addEventListener('click', () => {

    if (password.type === 'password') {
        password.type = 'text';
    } else {
        password.type = 'password';
    }

});
</script>

<script>
const inputFoto = document.querySelector('#foto_perfil');
const previewFoto = document.querySelector('#previaFoto');

inputFoto.addEventListener('change', function () {

    const arquivo = this.files[0];

    if (!arquivo) {
        previeaFoto.innerHTML = '<span>Foto</span>';
        return;
    }

    const imagem = document.createElement('img');

    imagem.src = URL.createObjectURL(arquivo);
    imagem.alt = 'Prévia da foto de perfil';

    previewFoto.innerHTML = '';
    previewFoto.appendChild(imagem);
});
</script>

</body>

</html>