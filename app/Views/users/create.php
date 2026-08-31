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
        href="/projeto/public/css/reset.css"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
    >

    <link
        rel="stylesheet"
        href="/projeto/public/css/actionsBar.css"
    >

    <link
        rel="stylesheet"
        href="/projeto/public/css/style.css"
    >

    <link
        rel="stylesheet"
        href="/projeto/public/css/formulario.css"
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
                Cadastrar Usuário
            </h1>

            <div class="user-info">

                <?= htmlspecialchars($_SESSION['usuario_nome'] ?? '') ?>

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

        <?php if (!empty($_SESSION['erro'])): ?>

            <div class="mensagem erro">

                <?= htmlspecialchars($_SESSION['erro']) ?>

            </div>

            <?php unset($_SESSION['erro']); ?>

        <?php endif; ?>

        <form
            action="/projeto/public/?url=usuarios/salvar"
            method="POST"
            enctype="multipart/form-data"
            class="form-container"
        >

            <div
                style="display: flex; gap: 20px; align-items: center; margin-bottom: 20px;"
            >

                <div
                    style="width: 100px; height: 100px; border: 1px dashed #000; display: flex; align-items: center; justify-content: center;"
                >

                    <span>
                        Foto
                    </span>

                </div>

                <div>

                    <label for="foto_perfil">
                        Foto de perfil
                    </label>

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
                    style="width: 100%;"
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
                        required
                        maxlength="100"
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
                        required
                        maxlength="20"
                        style="width: 100%;"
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
                        style="width: 100%;"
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
                        style="width: 100%; padding: 5px;"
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
                    href="/projeto/public/?url=usuarios"
                    class="btn-secondary"
                    style="margin-left: 10px; text-decoration: none; padding: 10px; background: #ccc; color: #000; border-radius: 4px;"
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

</body>

</html>