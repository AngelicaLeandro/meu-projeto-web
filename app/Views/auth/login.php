<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Biblioteca Digital - Login</title>
    <link rel="stylesheet" href="/projeto/public/css/reset.css">
    <link rel="stylesheet" href="/projeto/public/css/login.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="icon-header">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                </svg>
            </div>
            
            <h2>Acesse o sistema</h2>
            
            <form action="/projeto/public/?url=dashboard" method="POST">
                <div class="input-group">
                    <label for="username">E-mail ou Telefone</label>
                    <input type="text" id="username" name="username" required>
                </div>
                
                <div class="input-group">
                    <label for="password">Senha</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <div class="form-actions">
                    <label>
                        <input type="checkbox" name="remember"> Lembrar-me
                    </label>
                    <a href="#" class="forgot-link">Esqueceu a senha?</a>
                </div>
                
                <button type="submit" class="btn-submit">Entrar</button>
            </form>
            
            <div class="divider">
                <span>Ou entre com:</span>
            </div>
            
            <div class="social-login">
                <button class="btn-social">Facebook</button>
                <button class="btn-social">Instagram</button>
            </div>
        </div>
    </div>
</body>
</html>