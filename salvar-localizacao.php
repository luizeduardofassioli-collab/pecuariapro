<?php
// actions/salvar-localizacao.php
require_once '../config/database.php';

if (!isLoggedIn()) {
    redirect('../pages/login.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $stmt = $pdo->prepare("INSERT INTO localizacao (id_usuario, id_animal, data_registro, piquete, observacao) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $_SESSION['usuario_id'],
            $_POST['id_animal'],
            $_POST['data_registro'],
            sanitize($_POST['piquete']),
            sanitize($_POST['observacao'])
        ]);
        
        setMessage('Localização registrada com sucesso!', 'success');
        redirect('../pages/localizacao.php');
        
    } catch (Exception $e) {
        setMessage('Erro ao registrar: ' . $e->getMessage(), 'error');
        redirect('../pages/localizacao.php');
    }
}