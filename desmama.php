<?php
// pages/desmama.php
require_once '../config/database.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$message = getMessage();
$id_usuario = $_SESSION['usuario_id'];

$stmt = $pdo->prepare("
    SELECT id, brinco, raca, data_nascimento, peso_atual 
    FROM animais 
    WHERE id_usuario = ? 
    AND status = 'ativo' 
    AND TIMESTAMPDIFF(MONTH, data_nascimento, CURDATE()) BETWEEN 3 AND 12
    ORDER BY data_nascimento ASC
");
$stmt->execute([$id_usuario]);
$animais = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'cadastrar') {
    try {
        $pdo->beginTransaction();
        
        $stmt = $pdo->prepare("
            INSERT INTO desmama (
                id_usuario, 
                id_animal, 
                data_desmama, 
                peso_desmame, 
                idade_desmame_meses, 
                metodo, 
                estresse, 
                observacao
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $id_usuario,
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
        redirect('desmama.php');
        
    } catch (Exception $e) {
        $pdo->rollBack();
        setMessage('Erro ao registrar: ' . $e->getMessage(), 'error');
    }
}

$stmt = $pdo->prepare("
    SELECT d.*, a.brinco, a.raca
    FROM desmama d
    JOIN animais a ON d.id_animal = a.id
    WHERE d.id_usuario = ?
    ORDER BY d.data_desmama DESC
    LIMIT 30
");
$stmt->execute([$id_usuario]);
$desmamas = $stmt->fetchAll();

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM desmama WHERE id_usuario = ?");
$stmt->execute([$id_usuario]);
$totalDesmama = $stmt->fetch()['total'];

$stmt = $pdo->prepare("SELECT AVG(peso_desmame) as media_peso FROM desmama WHERE id_usuario = ?");
$stmt->execute([$id_usuario]);
$mediaPeso = $stmt->fetch()['media_peso'] ?? 0;

$stmt = $pdo->prepare("SELECT AVG(idade_desmame_meses) as media_idade FROM desmama WHERE id_usuario = ?");
$stmt->execute([$id_usuario]);
$mediaIdade = $stmt->fetch()['media_idade'] ?? 0;
?>
<?php include '../includes/header.php'; ?>

<section class="screen active">
    <div class="page-header">
        <h2>Desmama</h2>
        <p>Registro de desmama dos bezerros</p>
    </div>

    <div class="stats">
        <div class="stat-card blue">
            <div class="number"><?php echo $totalDesmama; ?></div>
            <div class="label">Total de Desmamas</div>
        </div>
        <div class="stat-card purple">
            <div class="number"><?php echo formatWeight($mediaPeso); ?></div>
            <div class="label">Peso Médio ao Desmame</div>
        </div>
        <div class="stat-card green">
            <div class="number"><?php echo number_format($mediaIdade, 1, ',', '.'); ?></div>
            <div class="label">Idade Média (meses)</div>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-<?php echo $message['type']; ?>">
            <?php echo $message['msg']; ?>
        </div>
    <?php endif; ?>

    <div class="alert alert-info">
        Animais com idade entre <strong>3 e 12 meses</strong> estão aptos para desmama.
    </div>

    <div class="form-card">
        <form action="" method="POST">
            <input type="hidden" name="action" value="cadastrar">
            
            <div class="form-row">
                <div class="form-group">
                    <label>Animal (Bezerro) <span class="required">*</span></label>
                    <select name="id_animal" class="form-control" required>
                        <option value="">Selecione um bezerro</option>
                        <?php foreach($animais as $animal): 
                            $idade_meses = floor((time() - strtotime($animal['data_nascimento'])) / (30 * 24 * 60 * 60));
                        ?>
                            <option value="<?php echo $animal['id']; ?>">
                                <?php echo $animal['brinco']; ?> (<?php echo $animal['raca']; ?>) - <?php echo $idade_meses; ?> meses
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Data da Desmama <span class="required">*</span></label>
                    <input type="date" name="data_desmama" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Peso ao Desmame (kg) <span class="required">*</span></label>
                    <input type="number" step="0.01" name="peso_desmame" class="form-control" placeholder="0,00" required>
                </div>
                <div class="form-group">
                    <label>Idade ao Desmame (meses) <span class="required">*</span></label>
                    <input type="number" step="0.5" name="idade_desmame_meses" class="form-control" placeholder="0,0" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Método</label>
                    <select name="metodo" class="form-control">
                        <option value="gradual">Gradual</option>
                        <option value="abrupto">Abrupto</option>
                        <option value="com_curral">Com Curral</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Nível de Estresse</label>
                    <select name="estresse" class="form-control">
                        <option value="baixo">Baixo</option>
                        <option value="medio">Médio</option>
                        <option value="alto">Alto</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label>Observação</label>
                <textarea name="observacao" class="form-control" rows="3" placeholder="Observações sobre a desmama..."></textarea>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Registrar</button>
                <a href="home.php" class="btn btn-outline">Voltar</a>
            </div>
        </form>
    </div>

    <h3 style="margin: 30px 0 15px;">Histórico de Desmama</h3>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Animal</th>
                    <th>Data</th>
                    <th>Peso (kg)</th>
                    <th>Idade (meses)</th>
                    <th>Método</th>
                    <th>Estresse</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($desmamas)): ?>
                    <?php foreach($desmamas as $desmama): ?>
                        <tr>
                            <td><strong><?php echo $desmama['brinco']; ?></strong></td>
                            <td><?php echo formatDate($desmama['data_desmama']); ?></td>
                            <td><?php echo formatWeight($desmama['peso_desmame']); ?></td>
                            <td><?php echo $desmama['idade_desmame_meses']; ?></td>
                            <td><?php echo ucfirst($desmama['metodo']); ?></td>
                            <td>
                                <span class="badge badge-<?php echo $desmama['estresse'] == 'baixo' ? 'success' : ($desmama['estresse'] == 'medio' ? 'warning' : 'danger'); ?>">
                                    <?php echo ucfirst($desmama['estresse']); ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center; color:#a0aec0; padding:30px;">
                            Nenhuma desmama registrada
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php include '../includes/footer.php'; ?>