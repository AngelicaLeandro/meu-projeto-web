<<<<<<< HEAD
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Biblioteca Digital - Novo Livro</title>
    <link rel="stylesheet" href="/projeto/public/css/style.css">
</head>
<body>
    <div class="container-dashboard">
        <aside class="sidebar">
            <h2>Biblioteca Digital</h2>
            <nav>
                <a href="/projeto/public/?url=dashboard">Início</a>   
                <a href="/projeto/public/?url=livros" class="active">Livros</a>  
                <a href="/projeto/public/?url=usuarios">Usuários</a>    
                <a href="/projeto/public/?url=login">Sair</a>
            </nav>
        </aside>

        <main class="main-content">
            <header>
                <h1>Novo Livro</h1>
                <div class="user-info">Fulano (a) | <a href="/projeto/public/?url=login">Sair</a></div>
            </header>

            <div style="margin-bottom: 20px;">
                <a href="/projeto/public/?url=livros">&larr; Voltar para listagem</a>
            </div>

            <form action="/projeto/public/?url=livros" method="POST" enctype="multipart/form-data" class="form-container">
                <div style="display: flex; gap: 20px; margin-bottom: 15px;">
                    <div style="flex: 1;">
                        <label>Título</label>
                        <input type="text" name="titulo" required style="width: 100%;">
                    </div>
                    <div style="flex: 1;">
                        <label>Autor</label>
                        <input type="text" name="autor" required style="width: 100%;">
                    </div>
                </div>

                <div style="display: flex; gap: 20px; margin-bottom: 15px;">
                    <div style="flex: 1;">
                        <label>Categoria</label>
                        <input type="text" name="categoria" required style="width: 100%;">
                    </div>
                    <div style="flex: 1;">
                        <label>Editora</label>
                        <input type="text" name="editora" required style="width: 100%;">
                    </div>
                </div>

                <div style="display: flex; gap: 20px; margin-bottom: 15px;">
                    <div style="flex: 1;">
                        <label>Ano</label>
                        <input type="number" name="ano" required style="width: 100%;">
                    </div>
                    <div style="flex: 1;">
                        <label>ISBN</label>
                        <input type="text" name="isbn" required style="width: 100%;">
                    </div>
                </div>

                <div style="margin-bottom: 15px; width: 30%;">
                    <label>Quantidade</label>
                    <input type="number" name="quantidade" required style="width: 100%;">
                </div>

                <div style="margin-bottom: 15px;">
                    <label>Descrição / Sinopse</label>
                    <textarea name="descricao" rows="5" style="width: 100%;"></textarea>
                </div>

                <div style="margin-bottom: 20px;">
                    <label>Upload do Livro (PDF)</label>
                    <input type="file" name="arquivo_livro">
                </div>

                <div style="margin-bottom: 20px;">
                    <label>Capa do Livro (Imagem)</label>
                    <input type="file" name="capa_livro">
                </div>

                <div>
                    <button type="submit" class="btn-primary">SALVAR</button>
                    <a href="/projeto/public/?url=livros" class="btn-secondary" style="margin-left: 10px; text-decoration: none; padding: 10px; background: #ccc; color: #000; border-radius: 4px;">CANCELAR</a>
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
    <title>Biblioteca Digital - Novo Livro</title>
    <link rel="stylesheet" href="/projeto/public/css/style.css">
</head>
<body>
    <div class="container-dashboard">
        <aside class="sidebar">
            <h2>Biblioteca Digital</h2>
            <nav>
                <a href="/projeto/public/?url=dashboard">Início</a>   
                <a href="/projeto/public/?url=livros" class="active">Livros</a>  
                <a href="/projeto/public/?url=usuarios">Usuários</a>    
                <a href="/projeto/public/?url=login">Sair</a>
            </nav>
        </aside>

        <main class="main-content">
            <header>
                <h1>Novo Livro</h1>
                <div class="user-info">Fulano (a) | <a href="/projeto/public/?url=login">Sair</a></div>
            </header>

            <div style="margin-bottom: 20px;">
                <a href="/projeto/public/?url=livros">&larr; Voltar para listagem</a>
            </div>

            <form action="/projeto/public/?url=livros" method="POST" enctype="multipart/form-data" class="form-container">
                <div style="display: flex; gap: 20px; margin-bottom: 15px;">
                    <div style="flex: 1;">
                        <label>Título</label>
                        <input type="text" name="titulo" required style="width: 100%;">
                    </div>
                    <div style="flex: 1;">
                        <label>Autor</label>
                        <input type="text" name="autor" required style="width: 100%;">
                    </div>
                </div>

                <div style="display: flex; gap: 20px; margin-bottom: 15px;">
                    <div style="flex: 1;">
                        <label>Categoria</label>
                        <input type="text" name="categoria" required style="width: 100%;">
                    </div>
                    <div style="flex: 1;">
                        <label>Editora</label>
                        <input type="text" name="editora" required style="width: 100%;">
                    </div>
                </div>

                <div style="display: flex; gap: 20px; margin-bottom: 15px;">
                    <div style="flex: 1;">
                        <label>Ano</label>
                        <input type="number" name="ano" required style="width: 100%;">
                    </div>
                    <div style="flex: 1;">
                        <label>ISBN</label>
                        <input type="text" name="isbn" required style="width: 100%;">
                    </div>
                </div>

                <div style="margin-bottom: 15px; width: 30%;">
                    <label>Quantidade</label>
                    <input type="number" name="quantidade" required style="width: 100%;">
                </div>

                <div style="margin-bottom: 15px;">
                    <label>Descrição / Sinopse</label>
                    <textarea name="descricao" rows="5" style="width: 100%;"></textarea>
                </div>

                <div style="margin-bottom: 20px;">
                    <label>Upload do Livro (PDF)</label>
                    <input type="file" name="arquivo_livro">
                </div>

                <div style="margin-bottom: 20px;">
                    <label>Capa do Livro (Imagem)</label>
                    <input type="file" name="capa_livro">
                </div>

                <div>
                    <button type="submit" class="btn-primary">SALVAR</button>
                    <a href="/projeto/public/?url=livros" class="btn-secondary" style="margin-left: 10px; text-decoration: none; padding: 10px; background: #ccc; color: #000; border-radius: 4px;">CANCELAR</a>
                </div>
            </form>
        </main>
    </div>
</body>
>>>>>>> a82d2ffe981e48ce440ee55a3d828e58a2c3c99f
</html>