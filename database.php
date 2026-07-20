<?php
// config/database.php

define('DB_HOST', 'localhost');
define('DB_NAME', 'pecuariapro');
define('DB_USER', 'root');
define('DB_PASS', '');

// Iniciar sessão se não estiver iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    die("Erro de conexão: " . $e->getMessage());
}

function isLoggedIn() {
    return isset($_SESSION['usuario_id']) && !empty($_SESSION['usuario_id']);
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function setMessage($msg, $type = 'success') {
    $_SESSION['mensagem'] = $msg;
    $_SESSION['tipo_msg'] = $type;
}

function getMessage() {
    if (isset($_SESSION['mensagem'])) {
        $msg = $_SESSION['mensagem'];
        $type = $_SESSION['tipo_msg'] ?? 'success';
        unset($_SESSION['mensagem']);
        unset($_SESSION['tipo_msg']);
        return ['msg' => $msg, 'type' => $type];
    }
    return null;
}

function sanitize($input) {
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    return htmlspecialchars(strip_tags(trim($input)));
}

function formatDate($date) {
    if (empty($date) || $date == '0000-00-00') return '-';
    return date('d/m/Y', strtotime($date));
}

function formatWeight($weight) {
    if (empty($weight)) return '0,00';
    return number_format((float)$weight, 2, ',', '.');
}

function formatMoney($value) {
    if (empty($value)) return 'R$ 0,00';
    return 'R$ ' . number_format((float)$value, 2, ',', '.');
}

function getPerguntasSeguranca() {
    return [
        'Qual o nome da sua fazenda?',
        'Qual o nome do seu primeiro animal?',
        'Qual a data do seu aniversário?',
        'Qual o nome da sua mãe?',
        'Qual o nome do seu pai?',
        'Qual a sua cidade natal?',
        'Qual o nome do seu melhor amigo?',
        'Qual a sua comida favorita?',
        'Qual o nome do seu pet?',
        'Qual a sua cor favorita?'
    ];
}

function getStatusBadge($status) {
    $classes = [
        'ativo' => 'badge-success',
        'desmamado' => 'badge-info',
        'vendido' => 'badge-warning',
        'morto' => 'badge-danger'
    ];
    return $classes[$status] ?? 'badge-gray';
}
?>