<?php
// actions/salvar-desmama.php
require_once '../config/database.php';

if (!isLoggedIn()) {
    redirect('../pages/login.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $pdo->beginTransaction();
        
        $stmt = $pdo->prepare("INSERT INTO desmama (id_usuario, id_animal, data_desmama, peso_desmame, idade_desmame_meses, metodo, estresse, observacao) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_SESSION['usuario_id'],
            $_POST['id_animal'],
            $_POST['data_desmama'],
            $_POST['peso_desmame'],
            $_POST['idade_desmame_meses'],
            $_POST['metodo'],
            $_POST['estresse'],
            sanitize($_POST['observacao'])
        ]);
        
        $stmt = $pdo->prepare("UPDATE animais SET status = 'desmamado' WHERE id = ?");
        $stmt->execute([$_POST['id_animal']]);
        
        $pdo->commit();
        setMessage('Desmama registrada com sucesso!', 'success');
        redirect('../pages/desmama.php');
        
    } catch (Exception $e) {
        $pdo->rollBack();
        setMessage('Erro ao registrar: ' . $e->getMessage(), 'error');
        redirect('../pages/desmama.php');
    }
}