<?php
// pages/localizacao.php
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
        $stmt = $pdo->prepare("INSERT INTO localizacao (id_usuario, id_animal, data_registro, piquete, observacao) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $id_usuario,
            $_POST['id_animal'],
            $_POST['data_registro'],
            sanitize($_POST['piquete']),
            sanitize($_POST['observacao'])
        ]);
        
        setMessage('Localização registrada com sucesso!', 'success');
        redirect('localizacao.php');
        
    } catch (Exception $e) {
        setMessage('Erro ao registrar: ' . $e->getMessage(), 'error');
    }
}

$stmt = $pdo->prepare("
    SELECT l.*, a.brinco
    FROM localizacao l
    JOIN animais a ON l.id_animal = a.id
    WHERE l.id_usuario = ?
    ORDER BY l.data_registro DESC
    LIMIT 20
");
$stmt->execute([$id_usuario]);
$localizacoes = $stmt->fetchAll();
?>
<?php include '../includes/header.php'; ?>

<section class="screen active">
    <div class="page-header">
        <h2>Localização dos Animais</h2>
        <p>Controle onde cada animal está</p>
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
                    <input type="date" name="data_registro" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Piquete/Lote <span class="required">*</span></label>
                    <input type="text" name="piquete" class="form-control" placeholder="Ex: Piquete 1, Lote A..." required>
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

    <h3 style="margin: 30px 0 15px;">Últimas Localizações</h3>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Animal</th>
                    <th>Data</th>
                    <th>Piquete/Lote</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($localizacoes)): ?>
                    <?php foreach($localizacoes as $loc): ?>
                        <tr>
                            <td><strong><?php echo $loc['brinco']; ?></strong></td>
                            <td><?php echo formatDate($loc['data_registro']); ?></td>
                            <td><?php echo $loc['piquete']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" style="text-align:center; color:#a0aec0; padding:30px;">
                            Nenhuma localização registrada
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php include '../includes/footer.php'; ?>