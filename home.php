<?php
// pages/home.php
require_once '../config/database.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$id_usuario = $_SESSION['usuario_id'];

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM animais WHERE id_usuario = ?");
$stmt->execute([$id_usuario]);
$totalAnimais = $stmt->fetch()['total'];

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM animais WHERE id_usuario = ? AND status = 'ativo'");
$stmt->execute([$id_usuario]);
$ativos = $stmt->fetch()['total'];

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM partos p JOIN animais a ON p.id_mae = a.id WHERE a.id_usuario = ? AND MONTH(p.data_parto) = MONTH(CURRENT_DATE())");
$stmt->execute([$id_usuario]);
$partosMes = $stmt->fetch()['total'];

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM vacinacao WHERE id_usuario = ? AND proxima_dose <= DATE_ADD(CURRENT_DATE(), INTERVAL 7 DAY) AND proxima_dose >= CURRENT_DATE()");
$stmt->execute([$id_usuario]);
$alertas = $stmt->fetch()['total'];

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM desmama WHERE id_usuario = ? AND MONTH(data_desmama) = MONTH(CURRENT_DATE())");
$stmt->execute([$id_usuario]);
$desmamaMes = $stmt->fetch()['total'];
?>
<?php include '../includes/header.php'; ?>

<section class="screen active">
    <div class="page-header">
        <h2>📊 Dashboard</h2>
        <p>Visão geral da sua fazenda</p>
    </div>

    <div class="stats">
        <div class="stat-card">
            <div class="number"><?php echo $totalAnimais; ?></div>
            <div class="label">Total de Animais</div>
        </div>
        <div class="stat-card blue">
            <div class="number"><?php echo $ativos; ?></div>
            <div class="label">Animais Ativos</div>
        </div>
        <div class="stat-card purple">
            <div class="number"><?php echo $partosMes; ?></div>
            <div class="label">Partos no Mês</div>
        </div>
        <div class="stat-card green">
            <div class="number"><?php echo $desmamaMes; ?></div>
            <div class="label">Desmama no Mês</div>
        </div>
        <div class="stat-card orange">
            <div class="number"><?php echo $alertas; ?></div>
            <div class="label">Alertas</div>
        </div>
    </div>

    <h3 style="font-size: 16px; margin: 25px 0 15px;">Módulos</h3>
    <div class="menu-grid">
        <div class="menu-item" onclick="window.location.href='animais.php'">
            <span class="icon">🐄</span>
            <span class="name">Animais</span>
        </div>
        <div class="menu-item" onclick="window.location.href='vacinacao.php'">
            <span class="icon">💉</span>
            <span class="name">Vacinação</span>
        </div>
        <div class="menu-item" onclick="window.location.href='parto.php'">
            <span class="icon">🤰</span>
            <span class="name">Parto</span>
        </div>
        <div class="menu-item" onclick="window.location.href='desmama.php'">
            <span class="icon">🍼</span>
            <span class="name">Desmama</span>
        </div>
        <div class="menu-item" onclick="window.location.href='pesagem.php'">
            <span class="icon">⚖️</span>
            <span class="name">Pesagem</span>
        </div>
        <div class="menu-item" onclick="window.location.href='localizacao.php'">
            <span class="icon">📍</span>
            <span class="name">Localização</span>
        </div>
        <div class="menu-item" onclick="window.location.href='alimentacao.php'">
            <span class="icon">🌾</span>
            <span class="name">Alimentação</span>
        </div>
        <div class="menu-item" onclick="window.location.href='embarque.php'">
            <span class="icon">🚛</span>
            <span class="name">Embarque</span>
        </div>
        <div class="menu-item" onclick="window.location.href='morte.php'">
            <span class="icon">⚰️</span>
            <span class="name">Morte</span>
        </div>
        <div class="menu-item" onclick="window.location.href='pesquisa.php'">
            <span class="icon">🔍</span>
            <span class="name">Pesquisa</span>
        </div>
        <div class="menu-item" onclick="window.location.href='relatorios.php'">
            <span class="icon">📊</span>
            <span class="name">Relatórios</span>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>