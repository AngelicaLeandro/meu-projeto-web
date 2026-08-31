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
                    <a href="/projeto/public/?url=dashboard">
                        Início
                    </a>
                </li>

            <?php else: ?>

                <li>
                    <a href="/projeto/public/?url=inicio">
                        Início
                    </a>
                </li>

            <?php endif; ?>

            <li>
                <a href="/projeto/public/?url=livros">
                    Livros
                </a>
            </li>

            <?php if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] === 'administrador'): ?>

                <li>
                    <a href="/projeto/public/?url=usuarios">
                        Usuários
                    </a>
                </li>

            <?php endif; ?>

            <li>
                <a href="/projeto/public/?url=logout">
                    Sair
                </a>
            </li>

        </ul>

    </nav>

</aside>