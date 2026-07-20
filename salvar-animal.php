<?php
// actions/salvar-animal.php
require_once '../config/database.php';

if (!isLoggedIn()) {
    redirect('../pages/login.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $stmt = $pdo->prepare("INSERT INTO animais (id_usuario, brinco, nome, raca, sexo, data_nascimento, peso_nascimento, peso_atual, observacoes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_SESSION['usuario_id'],
            sanitize($_POST['brinco']),
            sanitize($_POST['nome']),
            sanitize($_POST['raca']),
            $_POST['sexo'],
            $_POST['data_nascimento'],
            $_POST['peso_nascimento'],
            $_POST['peso_nascimento'],
            sanitize($_POST['observacoes'])
        ]);
        
        setMessage('Animal cadastrado com sucesso!', 'success');
        redirect('../pages/animais.php');
        
    } catch (Exception $e) {
        setMessage('Erro ao cadastrar: ' . $e->getMessage(), 'error');
        redirect('../pages/animais.php');
    }
}