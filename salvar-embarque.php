<?php
// actions/salvar-embarque.php
require_once '../config/database.php';

if (!isLoggedIn()) {
    redirect('../pages/login.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $pdo->beginTransaction();
        
        $stmt = $pdo->prepare("INSERT INTO embarque (id_usuario, id_animal, data_embarque, destino, valor_venda, peso_abate, rendimento_carcaca, observacao) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_SESSION['usuario_id'],
            $_POST['id_animal'],
            $_POST['data_embarque'],
            sanitize($_POST['destino']),
            $_POST['valor_venda'],
            $_POST['peso_abate'],
            $_POST['rendimento_carcaca'],
            sanitize($_POST['observacao'])
        ]);
        
        $stmt = $pdo->prepare("UPDATE animais SET status = 'vendido' WHERE id = ?");
        $stmt->execute([$_POST['id_animal']]);
        
        $pdo->commit();
        setMessage('Embarque registrado com sucesso!', 'success');
        redirect('../pages/embarque.php');
        
    } catch (Exception $e) {
        $pdo->rollBack();
        setMessage('Erro ao registrar: ' . $e->getMessage(), 'error');
        redirect('../pages/embarque.php');
    }
}