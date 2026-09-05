<aside class="sidebar">

    <h2>Biblioteca Digital</h2>

    <button id="btn-nav">
        <span></span>
        <span></span>
        <span></span>
    </button>

    <nav class="navbar">

        <ul class="menu">

            <?php if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] === 'administrador'): ?>

                <li>
                    <a href="<?= BASE_URL ?>?url=dashboard">
                        Início
                    </a>
                </li>

            <?php else: ?>

                <li>
                    <a href="<?= BASE_URL ?>?url=inicio">
                        Início
                    </a>
                </li>

            <?php endif; ?>

            <li>
                <a href="<?= BASE_URL ?>?url=livros">
                    Livros
                </a>
            </li>

            <?php if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] === 'administrador'): ?>

                <li>
                    <a href="<?= BASE_URL ?>/?url=usuarios">
                        Usuários
                    </a>
                </li>

            <?php endif; ?>

            <li>
                <a href="<?= BASE_URL ?>?url=perfil">
                    Perfil
                </a>
            </li>

            <li>
                <a href="<?= BASE_URL ?>?url=logout">
                    Sair
                </a>
            </li>

        </ul>

    </nav>

</aside>