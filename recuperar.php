<?php
// actions/recuperar.php
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $step = $_POST['step'] ?? 1;
    
    if ($step == 1) {
        $email = sanitize($_POST['email']);
        
        $stmt = $pdo->prepare("SELECT id, pergunta_seguranca FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch();
        
        if ($usuario) {
            redirect('../pages/recuperar-senha.php?step=2&email=' . urlencode($email));
        } else {
            setMessage('E-mail não encontrado!', 'error');
            redirect('../pages/recuperar-senha.php');
        }
        
    } elseif ($step == 2) {
        $email = sanitize($_POST['email']);
        $resposta = sanitize($_POST['resposta']);
        $nova_senha = $_POST['nova_senha'];
        $confirmar_nova_senha = $_POST['confirmar_nova_senha'];
        
        if ($nova_senha !== $confirmar_nova_senha) {
            setMessage('As senhas não coincidem!', 'error');
            redirect('../pages/recuperar-senha.php?step=2&email=' . urlencode($email));
        }
        
        if (strlen($nova_senha) < 6) {
            setMessage('A senha deve ter no mínimo 6 caracteres!', 'error');
            redirect('../pages/recuperar-senha.php?step=2&email=' . urlencode($email));
        }
        
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch();
        
        if ($usuario && strtolower($resposta) == strtolower($usuario['resposta_seguranca'])) {
            $nova_senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
            
            $stmt = $pdo->prepare("UPDATE usuarios SET senha = ? WHERE email = ?");
            $stmt->execute([$nova_senha_hash, $email]);
            
            setMessage('Senha alterada com sucesso! Faça login.', 'success');
            redirect('../pages/login.php');
        } else {
            setMessage('Resposta incorreta!', 'error');
            redirect('../pages/recuperar-senha.php?step=2&email=' . urlencode($email));
        }
    }
}