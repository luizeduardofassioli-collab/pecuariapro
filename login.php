<?php
// pages/login.php
require_once '../config/database.php';

if (isLoggedIn()) {
    redirect('home.php');
}

$message = getMessage();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PecuáriaPro</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1a202c 0%, #2d3748 100%);
            padding: 20px;
        }
        .login-box {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            width: 100%;
            max-width: 420px;
        }
        .login-box .logo { text-align: center; margin-bottom: 30px; }
        .login-box .logo .icon { font-size: 48px; }
        .login-box .logo h1 { font-size: 28px; margin-top: 5px; }
        .login-box .logo h1 span { color: #48bb78; }
        .login-box .logo p { color: #718096; font-size: 14px; }
        .login-links { text-align: center; margin-top: 20px; font-size: 14px; }
        .login-links a { color: #4299e1; text-decoration: none; }
        .login-links a:hover { text-decoration: underline; }
        .login-links p { margin-top: 8px; color: #718096; }
    </style>
</head>
<body>
    <div class="login-page">
        <div class="login-box">
            <div class="logo">
                <div class="icon">🐂</div>
                <h1>Pecuária<span>Pro</span></h1>
                <p>Faça login para acessar o sistema</p>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $message['type']; ?>">
                    <?php echo $message['msg']; ?>
                </div>
            <?php endif; ?>

            <form action="../actions/login.php" method="POST">
                <div class="form-group">
                    <label>E-mail <span class="required">*</span></label>
                    <input type="email" name="email" class="form-control" placeholder="seu@email.com" required>
                </div>
                <div class="form-group">
                    <label>Senha <span class="required">*</span></label>
                    <input type="password" name="senha" class="form-control" placeholder="Digite sua senha" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;">🔑</button>
            </form>

            <div class="login-links">
                <a href="recuperar-senha.php">Esqueceu a senha?</a>
                <p>Não tem conta? <a href="criar-conta.php">Criar conta</a></p>
            </div>
        </div>
    </div>
</body>
</html>