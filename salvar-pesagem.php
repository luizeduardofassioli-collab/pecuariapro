<?php
// actions/salvar-pesagem.php
require_once '../config/database.php';

if (!isLoggedIn()) {
    redirect('../pages/login.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $pdo->beginTransaction();
        
        $stmt = $pdo->prepare("INSERT INTO pesagem (id_usuario, id_animal, data_pesagem, peso_kg, observacao) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $_SESSION['usuario_id'],
            $_POST['id_animal'],
            $_POST['data_pesagem'],
            $_POST['peso_kg'],
            sanitize($_POST['observacao'])
        ]);
        
        $stmt = $pdo->prepare("UPDATE animais SET peso_atual = ? WHERE id = ?");
        $stmt->execute([$_POST['peso_kg'], $_POST['id_animal']]);
        
        $pdo->commit();
        setMessage('Pesagem registrada com sucesso!', 'success');
        redirect('../pages/pesagem.php');
        
    } catch (Exception $e) {
        $pdo->rollBack();
        setMessage('Erro ao registrar: ' . $e->getMessage(), 'error');
        redirect('../pages/pesagem.php');
    }
}