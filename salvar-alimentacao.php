<?php
// actions/salvar-alimentacao.php
require_once '../config/database.php';

if (!isLoggedIn()) {
    redirect('../pages/login.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $stmt = $pdo->prepare("INSERT INTO alimentacao (id_usuario, id_animal, data_alimentacao, tipo_raca, quantidade_kg, observacao) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_SESSION['usuario_id'],
            $_POST['id_animal'],
            $_POST['data_alimentacao'],
            sanitize($_POST['tipo_raca']),
            $_POST['quantidade_kg'],
            sanitize($_POST['observacao'])
        ]);
        
        setMessage('Alimentação registrada com sucesso!', 'success');
        redirect('../pages/alimentacao.php');
        
    } catch (Exception $e) {
        setMessage('Erro ao registrar: ' . $e->getMessage(), 'error');
        redirect('../pages/alimentacao.php');
    }
}