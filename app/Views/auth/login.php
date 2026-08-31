<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Biblioteca Digital - Login</title>

    <link rel="stylesheet" href="/projeto/public/css/reset.css">
    <link rel="stylesheet" href="/projeto/public/css/login.css">
</head>

<body>

<section class="lado-esquerdo">

    <h2>
        <span class="nome-completo">
            Biblioteca Digital
        </span>
    </h2>

</section>

<div class="login-container">

    <div class="login-box">

        <div class="icon-header">

            <svg
                width="40"
                height="40"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
            >

                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>

                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>

            </svg>

        </div>

        <h2>
            Acesse o sistema
        </h2>

        <?php if (isset($_SESSION['mensagem_erro'])): ?>

            <div class="mensagem_erro">
                <?php foreach ($_SESSION['mensagem_erro'] as $erro): ?>
                    <p><?= htmlspecialchars($erro) ?><p>
                <?php endforeach; ?>
            </div>

            <?php unset($_SESSION['mensagem_erro']); ?>

        <?php endif; ?>

        <form
            action="/projeto/public/?url=login/autenticar"
            method="POST" novalidate
        >

            <div class="input-group">

                <label for="username">
                    E-mail
                </label>

                <input
                    type="email"
                    id="username"
                    name="username"
                    required
                >

            </div>

            <div class="input-group">

                <label for="password">
                    Senha
                </label>

                <div class="input-password-wrapper">

                    <input
                        type="password"
                        id="password"
                        name="password"
                        required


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

            <div class="form-actions">

                <label>
                    <input
                        type="checkbox"
                        name="remember"
                    >
                    Lembrar-me
                </label>

                <a
                    href="#"
                    class="forgot-link"
                >
                    Esqueceu a senha?
                </a>

            </div>

            <button
                type="submit"
                class="btn-submit"
            >
                Acessar
            </button>

        </form>

    </div>

</div>

<script>

const togglePassword = document.querySelector('#togglePassword');
const password = document.querySelector('#password');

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