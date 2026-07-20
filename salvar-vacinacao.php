<?php
// actions/salvar-vacinacao.php
require_once '../config/database.php';

if (!isLoggedIn()) {
    redirect('../pages/login.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $stmt = $pdo->prepare("INSERT INTO vacinacao (id_usuario, id_animal, data_vacina, tipo_vacina, lote, proxima_dose, observacao) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_SESSION['usuario_id'],
            $_POST['id_animal'],
            $_POST['data_vacina'],
            sanitize($_POST['tipo_vacina']),
            sanitize($_POST['lote']),
            $_POST['proxima_dose'],
            sanitize($_POST['observacao'])
        ]);
        
        setMessage('Vacinação registrada com sucesso!', 'success');
        redirect('../pages/vacinacao.php');
        
    } catch (Exception $e) {
        setMessage('Erro ao registrar: ' . $e->getMessage(), 'error');
        redirect('../pages/vacinacao.php');
    }
}