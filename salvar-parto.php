<?php
// actions/salvar-parto.php
require_once '../config/database.php';

if (!isLoggedIn()) {
    redirect('../pages/login.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $id_mae = $_POST['id_mae'];
        
        $stmt = $pdo->prepare("SELECT brinco FROM animais WHERE id = ?");
        $stmt->execute([$id_mae]);
        $brinco_mae = $stmt->fetch()['brinco'];
        
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM partos WHERE id_mae = ?");
        $stmt->execute([$id_mae]);
        $qtd_partos = $stmt->fetch()['total'] + 1;
        
        $stmt = $pdo->prepare("INSERT INTO partos (id_mae, brinco_mae, brinco_bezerro, data_parto, data_nascimento, qtd_crias_total, peso_medio, observacao) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $id_mae,
            $brinco_mae,
            sanitize($_POST['brinco_bezerro']),
            $_POST['data_parto'],
            $_POST['data_nascimento'],
            $qtd_partos,
            $_POST['peso_medio'],
            sanitize($_POST['observacao'])
        ]);
        
        setMessage('Parto registrado com sucesso!', 'success');
        redirect('../pages/parto.php');
        
    } catch (Exception $e) {
        setMessage('Erro ao registrar parto: ' . $e->getMessage(), 'error');
        redirect('../pages/parto.php');
    }
}