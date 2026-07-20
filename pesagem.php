<?php
// pages/pesagem.php
require_once '../config/database.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$message = getMessage();
$id_usuario = $_SESSION['usuario_id'];

$stmt = $pdo->prepare("SELECT id, brinco FROM animais WHERE id_usuario = ? AND status != 'morto'");
$stmt->execute([$id_usuario]);
$animais = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'cadastrar') {
    try {
        $pdo->beginTransaction();
        
        $stmt = $pdo->prepare("INSERT INTO pesagem (id_usuario, id_animal, data_pesagem, peso_kg, observacao) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $id_usuario,
            $_POST['id_animal'],
            $_POST['data_pesagem'],
            $_POST['peso_kg'],
            sanitize($_POST['observacao'])
        ]);
        
        $stmt = $pdo->prepare("UPDATE animais SET peso_atual = ? WHERE id = ?");
        $stmt->execute([$_POST['peso_kg'], $_POST['id_animal']]);
        
        $pdo->commit();
        setMessage('Pesagem registrada com sucesso!', 'success');
        redirect('pesagem.php');
        
    } catch (Exception $e) {
        $pdo->rollBack();
        setMessage('Erro ao registrar: ' . $e->getMessage(), 'error');
    }
}

$stmt = $pdo->prepare("
    SELECT p.*, a.brinco
    FROM pesagem p
    JOIN animais a ON p.id_animal = a.id
    WHERE p.id_usuario = ?
    ORDER BY p.data_pesagem DESC
    LIMIT 20
");
$stmt->execute([$id_usuario]);
$pesagens = $stmt->fetchAll();
?>
<?php include '../includes/header.php'; ?>

<section class="screen active">
    <div class="page-header">
        <h2>Registro de Pesagem</h2>
        <p>Acompanhe o ganho de peso dos animais</p>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-<?php echo $message['type']; ?>">
            <?php echo $message['msg']; ?>
        </div>
    <?php endif; ?>

    <div class="form-card">
        <form action="" method="POST">
            <input type="hidden" name="action" value="cadastrar">
            
            <div class="form-row">
                <div class="form-group">
                    <label>Animal <span class="required">*</span></label>
                    <select name="id_animal" class="form-control" required>
                        <option value="">Selecione</option>
                        <?php foreach($animais as $animal): ?>
                            <option value="<?php echo $animal['id']; ?>">
                                <?php echo $animal['brinco']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Data <span class="required">*</span></label>
                    <input type="date" name="data_pesagem" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Peso (kg) <span class="required">*</span></label>
                    <input type="number" step="0.01" name="peso_kg" class="form-control" placeholder="0,00" required>
                </div>
                <div class="form-group">
                    <label>Observação</label>
                    <textarea name="observacao" class="form-control" rows="2" placeholder="Observações..."></textarea>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Registrar</button>
                <a href="home.php" class="btn btn-outline">Voltar</a>
            </div>
        </form>
    </div>

    <h3 style="margin: 30px 0 15px;">Histórico de Pesagem</h3>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Animal</th>
                    <th>Data</th>
                    <th>Peso (kg)</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($pesagens)): ?>
                    <?php foreach($pesagens as $pesagem): ?>
                        <tr>
                            <td><strong><?php echo $pesagem['brinco']; ?></strong></td>
                            <td><?php echo formatDate($pesagem['data_pesagem']); ?></td>
                            <td><?php echo formatWeight($pesagem['peso_kg']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" style="text-align:center; color:#a0aec0; padding:30px;">
                            Nenhuma pesagem registrada
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php include '../includes/footer.php'; ?>