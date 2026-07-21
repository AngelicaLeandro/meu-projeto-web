<<<<<<< HEAD
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Biblioteca Digital - Cadastrar Usuário</title>
    <link rel="stylesheet" href="/projeto/public/css/style.css">
</head>
<body>
    <div class="container-dashboard">
        <aside class="sidebar">
            <h2>Biblioteca Digital</h2>
            <nav>
                <a href="/projeto/public/?url=dashboard">Início</a>   
                <a href="/projeto/public/?url=livros">Livros</a>  
                <a href="/projeto/public/?url=usuarios" class="active">Usuários</a>    
                <a href="/projeto/public/?url=login">Sair</a>
            </nav>
        </aside>

        <main class="main-content">
            <header>
                <h1>Cadastrar Usuário</h1>
                <div class="user-info">Fulano (a) | <a href="/projeto/public/?url=login">Sair</a></div>
            </header>

            <div style="margin-bottom: 20px;">
                <a href="/projeto/public/?url=usuarios">&larr; Voltar para listagem</a>
            </div>

            <form action="/projeto/public/?url=usuarios" method="POST" enctype="multipart/form-data" class="form-container">
                <div style="display: flex; gap: 20px; align-items: center; margin-bottom: 20px;">
                    <div style="width: 100px; height: 100px; border: 1px dashed #000; display: flex; align-items: center; justify-content: center;">
                        <span>Foto</span>
                    </div>
                    <div>
                        <label>Upload Photo</label><br>
                        <input type="file" name="foto_perfil">
                    </div>
                </div>

                <div style="margin-bottom: 15px;">
                    <label>Nome Completo</label>
                    <input type="text" name="nome" required style="width: 100%;">
                </div>

                <div style="display: flex; gap: 20px; margin-bottom: 15px;">
                    <div style="flex: 1;">
                        <label>CPF</label>
                        <input type="text" name="cpf" required style="width: 100%;">
                    </div>
                    <div style="flex: 1;">
                        <label>E-mail</label>
                        <input type="email" name="email" required style="width: 100%;">
                    </div>
                    <div style="flex: 1;">
                        <label>Telefone</label>
                        <input type="text" name="telefone" style="width: 100%;">
                    </div>
                </div>

                <div style="display: flex; gap: 20px; margin-bottom: 20px;">
                    <div style="flex: 1;">
                        <label>Senha</label>
                        <input type="password" name="senha" required style="width: 100%;">
                    </div>
                    <div style="flex: 1;">
                        <label>Tipo de Usuário</label>
                        <select name="tipo_usuario" style="width: 100%; padding: 5px;">
                            <option value="leitor">Leitor</option>
                            <option value="administrador">Administrador</option>
                        </select>
                    </div>
                </div>

                <div>
                    <button type="submit" class="btn-primary">SALVAR</button>
                    <a href="/projeto/public/?url=usuarios" class="btn-secondary" style="margin-left: 10px; text-decoration: none; padding: 10px; background: #ccc; color: #000; border-radius: 4px;">CANCELAR</a>
                </div>
            </form>
        </main>
    </div>
</body>
=======
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Biblioteca Digital - Cadastrar Usuário</title>
    <link rel="stylesheet" href="/projeto/public/css/style.css">
</head>
<body>
    <div class="container-dashboard">
        <aside class="sidebar">
            <h2>Biblioteca Digital</h2>
            <nav>
                <a href="/projeto/public/?url=dashboard">Início</a>   
                <a href="/projeto/public/?url=livros">Livros</a>  
                <a href="/projeto/public/?url=usuarios" class="active">Usuários</a>    
                <a href="/projeto/public/?url=login">Sair</a>
            </nav>
        </aside>

        <main class="main-content">
            <header>
                <h1>Cadastrar Usuário</h1>
                <div class="user-info">Fulano (a) | <a href="/projeto/public/?url=login">Sair</a></div>
            </header>

            <div style="margin-bottom: 20px;">
                <a href="/projeto/public/?url=usuarios">&larr; Voltar para listagem</a>
            </div>

            <form action="/projeto/public/?url=usuarios" method="POST" enctype="multipart/form-data" class="form-container">
                <div style="display: flex; gap: 20px; align-items: center; margin-bottom: 20px;">
                    <div style="width: 100px; height: 100px; border: 1px dashed #000; display: flex; align-items: center; justify-content: center;">
                        <span>Foto</span>
                    </div>
                    <div>
                        <label>Upload Photo</label><br>
                        <input type="file" name="foto_perfil">
                    </div>
                </div>

                <div style="margin-bottom: 15px;">
                    <label>Nome Completo</label>
                    <input type="text" name="nome" required style="width: 100%;">
                </div>

                <div style="display: flex; gap: 20px; margin-bottom: 15px;">
                    <div style="flex: 1;">
                        <label>CPF</label>
                        <input type="text" name="cpf" required style="width: 100%;">
                    </div>
                    <div style="flex: 1;">
                        <label>E-mail</label>
                        <input type="email" name="email" required style="width: 100%;">
                    </div>
                    <div style="flex: 1;">
                        <label>Telefone</label>
                        <input type="text" name="telefone" style="width: 100%;">
                    </div>
                </div>

                <div style="display: flex; gap: 20px; margin-bottom: 20px;">
                    <div style="flex: 1;">
                        <label>Senha</label>
                        <input type="password" name="senha" required style="width: 100%;">
                    </div>
                    <div style="flex: 1;">
                        <label>Tipo de Usuário</label>
                        <select name="tipo_usuario" style="width: 100%; padding: 5px;">
                            <option value="leitor">Leitor</option>
                            <option value="administrador">Administrador</option>
                        </select>
                    </div>
                </div>

                <div>
                    <button type="submit" class="btn-primary">SALVAR</button>
                    <a href="/projeto/public/?url=usuarios" class="btn-secondary" style="margin-left: 10px; text-decoration: none; padding: 10px; background: #ccc; color: #000; border-radius: 4px;">CANCELAR</a>
                </div>
            </form>
        </main>
    </div>
</body>
>>>>>>> a82d2ffe981e48ce440ee55a3d828e58a2c3c99f
</html>