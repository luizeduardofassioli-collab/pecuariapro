<?php
// pages/embarque.php
require_once '../config/database.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$message = getMessage();
$id_usuario = $_SESSION['usuario_id'];

$stmt = $pdo->prepare("SELECT id, brinco, peso_atual FROM animais WHERE id_usuario = ? AND status = 'ativo' AND sexo = 'M'");
$stmt->execute([$id_usuario]);
$animais = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'cadastrar') {
    try {
        $pdo->beginTransaction();
        
        $stmt = $pdo->prepare("INSERT INTO embarque (id_usuario, id_animal, data_embarque, destino, valor_venda, peso_abate, rendimento_carcaca, observacao) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $id_usuario,
            $_POST['id_animal'],
            $_POST['data_embarque'],
            sanitize($_POST['destino']),
            $_POST['valor_venda'],
            $_POST['peso_abate'],
            $_POST['rendimento_carcaca'],
            sanitize($_POST['observacao'])
        ]);
        
        $stmt = $pdo->prepare("UPDATE animais SET status = 'vendido' WHERE id = ?");
        $stmt->execute([$_POST['id_animal']]);
        
        $pdo->commit();
        setMessage('Embarque registrado com sucesso!', 'success');
        redirect('embarque.php');
        
    } catch (Exception $e) {
        $pdo->rollBack();
        setMessage('Erro ao registrar: ' . $e->getMessage(), 'error');
    }
}

$stmt = $pdo->prepare("
    SELECT e.*, a.brinco, a.raca
    FROM embarque e
    JOIN animais a ON e.id_animal = a.id
    WHERE e.id_usuario = ?
    ORDER BY e.data_embarque DESC
    LIMIT 20
");
$stmt->execute([$id_usuario]);
$embarques = $stmt->fetchAll();
?>
<?php include '../includes/header.php'; ?>

<section class="screen active">
    <div class="page-header">
        <h2>Embarque</h2>
        <p>Registro de venda e abate de animais</p>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-<?php echo $message['type']; ?>">
            <?php echo $message['msg']; ?>
        </div>
    <?php endif; ?>

    <div class="alert alert-warning">
        Ao registrar um embarque, o animal será marcado como VENDIDO no sistema.
    </div>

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
                                <?php echo $animal['brinco']; ?> (<?php echo $animal['peso_atual']; ?> kg)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Data <span class="required">*</span></label>
                    <input type="date" name="data_embarque" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Destino <span class="required">*</span></label>
                    <input type="text" name="destino" class="form-control" placeholder="Ex: Frigorífico" required>
                </div>
                <div class="form-group">
                    <label>Valor da Venda (R$) <span class="required">*</span></label>
                    <input type="number" step="0.01" name="valor_venda" class="form-control" placeholder="0,00" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Peso Abate (kg)</label>
                    <input type="number" step="0.01" name="peso_abate" class="form-control" placeholder="0,00">
                </div>
                <div class="form-group">
                    <label>Rendimento (%)</label>
                    <input type="number" step="0.1" name="rendimento_carcaca" class="form-control" placeholder="0,0">
                </div>
            </div>
            <div class="form-group">
                <label>Observação</label>
                <textarea name="observacao" class="form-control" rows="2" placeholder="Observações..."></textarea>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-danger">Registrar</button>
                <a href="home.php" class="btn btn-outline">Voltar</a>
            </div>
        </form>
    </div>

    <h3 style="margin: 30px 0 15px;">Histórico de Embarques</h3>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Animal</th>
                    <th>Data</th>
                    <th>Destino</th>
                    <th>Valor</th>
                    <th>Peso Abate</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($embarques)): ?>
                    <?php foreach($embarques as $emb): ?>
                        <tr>
                            <td><strong><?php echo $emb['brinco']; ?></strong></td>
                            <td><?php echo formatDate($emb['data_embarque']); ?></td>
                            <td><?php echo $emb['destino']; ?></td>
                            <td><?php echo formatMoney($emb['valor_venda']); ?></td>
                            <td><?php echo formatWeight($emb['peso_abate']); ?> kg</td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align:center; color:#a0aec0; padding:30px;">
                            Nenhum embarque registrado
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php include '../includes/footer.php'; ?>