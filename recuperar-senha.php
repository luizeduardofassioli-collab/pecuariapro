<?php
// pages/recuperar-senha.php
require_once '../config/database.php';

if (isLoggedIn()) {
    redirect('home.php');
}

$message = getMessage();
$step = $_GET['step'] ?? 1;
$email = $_GET['email'] ?? '';
$pergunta = '';

if ($step == 2 && !empty($email)) {
    $stmt = $pdo->prepare("SELECT pergunta_seguranca FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $result = $stmt->fetch();
    if ($result) {
        $pergunta = $result['pergunta_seguranca'];
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Senha - PecuáriaPro</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .recover-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1a202c 0%, #2d3748 100%);
            padding: 20px;
        }
        .recover-box {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            width: 100%;
            max-width: 450px;
        }
        .recover-box h2 { text-align: center; margin-bottom: 10px; }
        .recover-box .subtitle { text-align: center; color: #718096; margin-bottom: 25px; }
    </style>
</head>
<body>
    <div class="recover-page">
        <div class="recover-box">
            <h2>🔑 Recuperar Senha</h2>
            <p class="subtitle"><?php echo $step == 1 ? 'Digite seu e-mail para recuperar a senha' : 'Responda a pergunta de segurança'; ?></p>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $message['type']; ?>">
                    <?php echo $message['msg']; ?>
                </div>
            <?php endif; ?>

            <?php if ($step == 1): ?>
                <form action="../actions/recuperar.php" method="POST">
                    <input type="hidden" name="step" value="1">
                    <div class="form-group">
                        <label>E-mail <span class="required">*</span></label>
                        <input type="email" name="email" class="form-control" placeholder="seu@email.com" required>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;">🔍</button>
                </form>
            <?php else: ?>
                <form action="../actions/recuperar.php" method="POST">
                    <input type="hidden" name="step" value="2">
                    <input type="hidden" name="email" value="<?php echo $email; ?>">
                    
                    <div class="form-group">
                        <label>Pergunta de Segurança</label>
                        <input type="text" class="form-control" value="<?php echo $pergunta; ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label>Sua Resposta <span class="required">*</span></label>
                        <input type="text" name="resposta" class="form-control" placeholder="Digite sua resposta" required>
                    </div>
                    <div class="form-group">
                        <label>Nova Senha <span class="required">*</span></label>
                        <input type="password" name="nova_senha" class="form-control" placeholder="Nova senha" required minlength="6">
                    </div>
                    <div class="form-group">
                        <label>Confirmar Nova Senha <span class="required">*</span></label>
                        <input type="password" name="confirmar_nova_senha" class="form-control" placeholder="Confirme a nova senha" required>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;">✅</button>
                </form>
            <?php endif; ?>

            <div style="text-align:center; margin-top:20px; font-size:14px;">
                <a href="login.php" style="color:#4299e1; text-decoration:none;">← Voltar ao login</a>
            </div>
        </div>
    </div>
</body>
</html>             