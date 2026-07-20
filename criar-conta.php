<?php
// pages/criar-conta.php
require_once '../config/database.php';

if (isLoggedIn()) {
    redirect('home.php');
}

$message = getMessage();
$perguntas = getPerguntasSeguranca();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Conta - PecuáriaPro</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .register-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1a202c 0%, #2d3748 100%);
            padding: 20px;
        }
        .register-box {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            width: 100%;
            max-width: 500px;
        }
        .register-box h2 { text-align: center; margin-bottom: 25px; }
    </style>
</head>
<body>
    <div class="register-page">
        <div class="register-box">
            <h2>📝 Criar Conta</h2>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $message['type']; ?>">
                    <?php echo $message['msg']; ?>
                </div>
            <?php endif; ?>

            <form action="../actions/cadastro.php" method="POST">
                <div class="form-group">
                    <label>Nome Completo <span class="required">*</span></label>
                    <input type="text" name="nome" class="form-control" placeholder="Seu nome" required>
                </div>
                <div class="form-group">
                    <label>E-mail <span class="required">*</span></label>
                    <input type="email" name="email" class="form-control" placeholder="seu@email.com" required>
                </div>
                <div class="form-group">
                    <label>Senha <span class="required">*</span></label>
                    <input type="password" name="senha" class="form-control" placeholder="Mínimo 6 caracteres" required minlength="6">
                </div>
                <div class="form-group">
                    <label>Confirmar Senha <span class="required">*</span></label>
                    <input type="password" name="confirmar_senha" class="form-control" placeholder="Confirme sua senha" required>
                </div>
                
                <div class="form-group">
                    <label>Pergunta de Segurança <span class="required">*</span></label>
                    <select name="pergunta_seguranca" class="form-control" required>
                        <option value="">Selecione uma pergunta</option>
                        <?php foreach($perguntas as $pergunta): ?>
                            <option value="<?php echo $pergunta; ?>"><?php echo $pergunta; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Resposta <span class="required">*</span></label>
                    <input type="text" name="resposta_seguranca" class="form-control" placeholder="Sua resposta" required>
                </div>
                
                <div class="form-group">
                    <label>Telefone</label>
                    <input type="text" name="telefone" class="form-control" placeholder="(11) 99999-9999">
                </div>
                <div class="form-group">
                    <label>Nome da Fazenda</label>
                    <input type="text" name="fazenda" class="form-control" placeholder="Nome da sua fazenda">
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;">✅</button>
            </form>

            <div style="text-align:center; margin-top:20px; font-size:14px;">
                <p>Já tem conta? <a href="login.php" style="color:#4299e1; text-decoration:none;">Fazer login</a></p>
            </div>
        </div>
    </div>
</body>
</html>