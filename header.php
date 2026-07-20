<?php
// includes/header.php
if (!isset($_SESSION)) {
    session_start();
}

$pagina_atual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PecuáriaPro</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header class="header">
    <div class="container">
        <div class="logo">
            <span class="logo-icon">🐂</span>
            <div>
                <h1>Pecuária<span>Pro</span></h1>
                <small>Gestão de Corte</small>
            </div>
        </div>
        <div class="user-area">
            <?php if (isset($_SESSION['usuario_nome'])): ?>
                <div class="user-avatar"><?php echo substr($_SESSION['usuario_nome'], 0, 2); ?></div>
                <div>
                    <div class="user-name"><?php echo $_SESSION['usuario_nome']; ?></div>
                    <div class="user-email"><?php echo $_SESSION['usuario_email']; ?></div>
                </div>
                <a href="../actions/logout.php" class="btn-logout">🚪</a>
            <?php else: ?>
                <a href="../pages/login.php" class="btn-logout" style="background: #48bb78;">🔑</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<nav class="nav">
    <div class="container">
        <ul>
            <li><a href="../pages/home.php" class="<?php echo $pagina_atual == 'home.php' ? 'active' : ''; ?>">🏠</a></li>
            <li><a href="../pages/animais.php" class="<?php echo $pagina_atual == 'animais.php' ? 'active' : ''; ?>">🐄</a></li>
            <li><a href="../pages/vacinacao.php" class="<?php echo $pagina_atual == 'vacinacao.php' ? 'active' : ''; ?>">💉</a></li>
            <li><a href="../pages/parto.php" class="<?php echo $pagina_atual == 'parto.php' ? 'active' : ''; ?>">🤰</a></li>
            <li><a href="../pages/desmama.php" class="<?php echo $pagina_atual == 'desmama.php' ? 'active' : ''; ?>">🍼</a></li>
            <li><a href="../pages/pesagem.php" class="<?php echo $pagina_atual == 'pesagem.php' ? 'active' : ''; ?>">⚖️</a></li>
            <li><a href="../pages/localizacao.php" class="<?php echo $pagina_atual == 'localizacao.php' ? 'active' : ''; ?>">📍</a></li>
            <li><a href="../pages/alimentacao.php" class="<?php echo $pagina_atual == 'alimentacao.php' ? 'active' : ''; ?>">🌾</a></li>
            <li><a href="../pages/embarque.php" class="<?php echo $pagina_atual == 'embarque.php' ? 'active' : ''; ?>">🚛</a></li>
            <li><a href="../pages/morte.php" class="<?php echo $pagina_atual == 'morte.php' ? 'active' : ''; ?>">⚰️</a></li>
            <li><a href="../pages/pesquisa.php" class="<?php echo $pagina_atual == 'pesquisa.php' ? 'active' : ''; ?>">🔍</a></li>
            <li><a href="../pages/relatorios.php" class="<?php echo $pagina_atual == 'relatorios.php' ? 'active' : ''; ?>">📊</a></li>
        </ul>
    </div>
</nav>