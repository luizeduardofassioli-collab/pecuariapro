<?php
// actions/buscar-dados.php
require_once '../config/database.php';

if (!isLoggedIn()) {
    echo json_encode(['error' => 'Não autorizado']);
    exit();
}

$id_usuario = $_SESSION['usuario_id'];
$tipo = $_GET['tipo'] ?? '';
$id = $_GET['id'] ?? 0;

header('Content-Type: application/json');

switch ($tipo) {
    case 'partos':
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM partos WHERE id_mae = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        echo json_encode(['total' => $result['total']]);
        break;
        
    case 'animal':
        $stmt = $pdo->prepare("SELECT * FROM animais WHERE id = ? AND id_usuario = ?");
        $stmt->execute([$id, $id_usuario]);
        $animal = $stmt->fetch();
        echo json_encode($animal ?: ['error' => 'Animal não encontrado']);
        break;
        
    case 'vacas':
        $stmt = $pdo->prepare("SELECT id, brinco, nome FROM animais WHERE id_usuario = ? AND sexo = 'F' ORDER BY brinco");
        $stmt->execute([$id_usuario]);
        $vacas = $stmt->fetchAll();
        echo json_encode($vacas);
        break;
        
    case 'estatisticas':
        $stats = [];
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM animais WHERE id_usuario = ?");
        $stmt->execute([$id_usuario]);
        $stats['total_animais'] = $stmt->fetch()['total'];
        
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM partos p JOIN animais a ON p.id_mae = a.id WHERE a.id_usuario = ? AND MONTH(p.data_parto) = MONTH(CURRENT_DATE())");
        $stmt->execute([$id_usuario]);
        $stats['partos_mes'] = $stmt->fetch()['total'];
        
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM vacinacao WHERE id_usuario = ? AND proxima_dose <= DATE_ADD(CURRENT_DATE(), INTERVAL 7 DAY) AND proxima_dose >= CURRENT_DATE()");
        $stmt->execute([$id_usuario]);
        $stats['alertas'] = $stmt->fetch()['total'];
        
        echo json_encode($stats);
        break;
        
    default:
        echo json_encode(['error' => 'Tipo de consulta não reconhecido']);
        break;
}