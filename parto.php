<?php
// pages/parto.php
require_once '../config/database.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$message = getMessage();
$id_usuario = $_SESSION['usuario_id'];

$stmt = $pdo->prepare("SELECT id, brinco FROM animais WHERE id_usuario = ? AND sexo = 'F' AND status = 'ativo'");
$stmt->execute([$id_usuario]);
$vacas = $stmt->fetchAll();

function contarPartos($pdo, $id_mae) {
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM partos WHERE id_mae = ?");
    $stmt->execute([$id_mae]);
    return $stmt->fetch()['total'];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'cadastrar') {
    try {
        $id_mae = $_POST['id_mae'];
        $data_parto = $_POST['data_parto'];
        $peso_medio = $_POST['peso_medio'];
        $observacao = sanitize($_POST['observacao']);
        
        $brinco_bezerro = sanitize($_POST['brinco_bezerro']);
        $data_nascimento = $_POST['data_nascimento'];
        
        $stmt = $pdo->prepare("SELECT brinco FROM animais WHERE id = ?");
        $stmt->execute([$id_mae]);
        $brinco_mae = $stmt->fetch()['brinco'];
        
        $qtd_partos = contarPartos($pdo, $id_mae) + 1;
        
        $stmt = $pdo->prepare("INSERT INTO partos (id_mae, brinco_mae, brinco_bezerro, data_parto, data_nascimento, qtd_crias_total, peso_medio, observacao) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $id_mae, $brinco_mae, $brinco_bezerro,
            $data_parto, $data_nascimento, $qtd_partos,
            $peso_medio, $observacao
        ]);
        
        setMessage('Parto registrado com sucesso!', 'success');
        redirect('parto.php');
        
    } catch (Exception $e) {
        setMessage('Erro ao registrar parto: ' . $e->getMessage(), 'error');
    }
}

$stmt = $pdo->prepare("
    SELECT p.*, a.brinco as brinco_mae
    FROM partos p 
    JOIN animais a ON p.id_mae = a.id 
    WHERE a.id_usuario = ? 
    ORDER BY p.data_parto DESC 
    LIMIT 20
");
$stmt->execute([$id_usuario]);
$partos = $stmt->fetchAll();
?>
<?php include '../includes/header.php'; ?>

<section class="screen active">
    <div class="page-header">
        <h2>Registro de Parto</h2>
        <p>Registre o parto e o nascimento do bezerro</p>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-<?php echo $message['type']; ?>">
            <?php echo $message['msg']; ?>
        </div>
    <?php endif; ?>

    <div class="alert alert-info">
        O sistema calcula automaticamente a quantidade de partos da mãe.
    </div>

    <div class="form-card">
        <form action="" method="POST">
            <input type="hidden" name="action" value="cadastrar">
            
            <div class="form-section">
                <h4>Dados da Mãe</h4>
                <div class="form-row">
                    <div class="form-group">
                        <label>Brinco da Mãe <span class="required">*</span></label>
                        <select name="id_mae" class="form-control" id="maeSelect" required>
                            <option value="">Selecione a mãe</option>
                            <?php foreach($vacas as $vaca): ?>
                                <option value="<?php echo $vaca['id']; ?>">
                                    <?php echo $vaca['brinco']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Quantidade de Partos</label>
                        <input type="text" id="qtdPartos" class="form-control readonly" value="0" disabled>
                        <small style="color:#718096; font-size:12px;">Total de partos desta mãe</small>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Data do Parto <span class="required">*</span></label>
                        <input type="date" name="data_parto" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Peso Médio (kg)</label>
                        <input type="number" step="0.01" name="peso_medio" class="form-control" placeholder="0,00">
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h4>Dados do Bezerro</h4>
                <div class="form-row">
                    <div class="form-group">
                        <label>Brinco do Bezerro <span class="required">*</span></label>
                        <input type="text" name="brinco_bezerro" class="form-control" placeholder="Ex: B-2024-001" required>
                    </div>
                    <div class="form-group">
                        <label>Data de Nascimento <span class="required">*</span></label>
                        <input type="date" name="data_nascimento" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h4>Observações</h4>
                <div class="form-group">
                    <label>Observações do Parto</label>
                    <textarea name="observacao" class="form-control" rows="3" placeholder="Observações sobre o parto..."></textarea>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Registrar</button>
                <a href="home.php" class="btn btn-outline">Voltar</a>
            </div>
        </form>
    </div>

    <h3 style="margin: 30px 0 15px;">Partos Registrados</h3>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Brinco Mãe</th>
                    <th>Brinco Bezerro</th>
                    <th>Data Parto</th>
                    <th>Nascimento</th>
                    <th>Peso</th>
                    <th>Qtd Partos</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($partos)): ?>
                    <?php foreach($partos as $parto): ?>
                        <tr>
                            <td><strong><?php echo $parto['brinco_mae']; ?></strong></td>
                            <td><strong><?php echo $parto['brinco_bezerro']; ?></strong></td>
                            <td><?php echo formatDate($parto['data_parto']); ?></td>
                            <td><?php echo formatDate($parto['data_nascimento']); ?></td>
                            <td><?php echo formatWeight($parto['peso_medio']); ?> kg</td>
                            <td><span class="counter-badge"><?php echo $parto['qtd_crias_total']; ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center; color:#a0aec0; padding:30px;">
                            Nenhum parto registrado
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const maeSelect = document.getElementById('maeSelect');
    const qtdPartos = document.getElementById('qtdPartos');
    
    const partosData = {
        <?php foreach($vacas as $vaca): ?>
            '<?php echo $vaca['id']; ?>': <?php echo contarPartos($pdo, $vaca['id']); ?>,
        <?php endforeach; ?>
    };
    
    maeSelect.addEventListener('change', function() {
        const id = this.value;
        if (id && partosData[id] !== undefined) {
            qtdPartos.value = partosData[id] + ' partos';
        } else {
            qtdPartos.value = '0 partos';
        }
    });
});
</script>

<?php include '../includes/footer.php'; ?>