<?php
// actions/cadastro.php
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = sanitize($_POST['nome']);
    $email = sanitize($_POST['email']);
    $senha = $_POST['senha'];
    $confirmar_senha = $_POST['confirmar_senha'];
    $pergunta_seguranca = sanitize($_POST['pergunta_seguranca']);
    $resposta_seguranca = sanitize($_POST['resposta_seguranca']);
    $telefone = sanitize($_POST['telefone']);
    $fazenda = sanitize($_POST['fazenda']);
    
    if ($senha !== $confirmar_senha) {
        setMessage('As senhas não coincidem!', 'error');
        redirect('../pages/criar-conta.php');
    }
    
    if (strlen($senha) < 6) {
        setMessage('A senha deve ter no mínimo 6 caracteres!', 'error');
        redirect('../pages/criar-conta.php');
    }
    
    try {
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha, pergunta_seguranca, resposta_seguranca, telefone, fazenda) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nome, $email, $senha_hash, $pergunta_seguranca, $resposta_seguranca, $telefone, $fazenda]);
        
        setMessage('Conta criada com sucesso! Faça login.', 'success');
        redirect('../pages/login.php');
        
    } catch (PDOException $e) {
        if ($e->errorInfo[1] == 1062) {
            setMessage('Este e-mail já está cadastrado!', 'error');
        } else {
            setMessage('Erro ao criar conta. Tente novamente.', 'error');
        }
        redirect('../pages/criar-conta.php');
    }
}