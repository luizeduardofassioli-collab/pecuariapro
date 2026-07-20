<?php
// pages/alimentacao.php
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
        $stmt = $pdo->prepare("INSERT INTO alimentacao (id_usuario, id_animal, data_alimentacao, tipo_raca, quantidade_kg, observacao) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $id_usuario,
            $_POST['id_animal'],
            $_POST['data_alimentacao'],
            sanitize($_POST['tipo_raca']),
            $_POST['quantidade_kg'],
            sanitize($_POST['observacao'])
        ]);
        
        setMessage('Alimentação registrada com sucesso!', 'success');
        redirect('alimentacao.php');
        
    } catch (Exception $e) {
        setMessage('Erro ao registrar: ' . $e->getMessage(), 'error');
    }
}

$stmt = $pdo->prepare("
    SELECT a.*, an.brinco
    FROM alimentacao a
    JOIN animais an ON a.id_animal = an.id
    WHERE a.id_usuario = ?
    ORDER BY a.data_alimentacao DESC
    LIMIT 20
");
$stmt->execute([$id_usuario]);
$alimentacoes = $stmt->fetchAll();
?>
<?php include '../includes/header.php'; ?>

<section class="screen active">
    <div class="page-header">
        <h2>Registro de Alimentação</h2>
        <p>Controle a alimentação dos animais</p>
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
                    <input type="date" name="data_alimentacao" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Tipo de Ração <span class="required">*</span></label>
                    <input type="text" name="tipo_raca" class="form-control" placeholder="Ex: Ração de Crescimento, Silagem..." required>
                </div>
                <div class="form-group">
                    <label>Quantidade (kg) <span class="required">*</span></label>
                    <input type="number" step="0.1" name="quantidade_kg" class="form-control" placeholder="0,0" required>
                </div>
            </div>
            <div class="form-group">
                <label>Observação</label>
                <textarea name="observacao" class="form-control" rows="2" placeholder="Observações..."></textarea>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Registrar</button>
                <a href="home.php" class="btn btn-outline">Voltar</a>
            </div>
        </form>
    </div>

    <h3 style="margin: 30px 0 15px;">Últimas Alimentações</h3>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Animal</th>
                    <th>Data</th>
                    <th>Ração</th>
                    <th>Quantidade</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($alimentacoes)): ?>
                    <?php foreach($alimentacoes as $alim): ?>
                        <tr>
                            <td><strong><?php echo $alim['brinco']; ?></strong></td>
                            <td><?php echo formatDate($alim['data_alimentacao']); ?></td>
                            <td><?php echo $alim['tipo_raca']; ?></td>
                            <td><?php echo formatWeight($alim['quantidade_kg']); ?> kg</td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align:center; color:#a0aec0; padding:30px;">
                            Nenhuma alimentação registrada
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php include '../includes/footer.php'; ?>