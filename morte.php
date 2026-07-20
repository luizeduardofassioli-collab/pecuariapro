<?php
// pages/morte.php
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
        
        $stmt = $pdo->prepare("INSERT INTO morte (id_usuario, id_animal, data_morte, causa, observacao) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $id_usuario,
            $_POST['id_animal'],
            $_POST['data_morte'],
            sanitize($_POST['causa']),
            sanitize($_POST['observacao'])
        ]);
        
        $stmt = $pdo->prepare("UPDATE animais SET status = 'morto' WHERE id = ?");
        $stmt->execute([$_POST['id_animal']]);
        
        $pdo->commit();
        setMessage('Registro de morte salvo com sucesso!', 'success');
        redirect('morte.php');
        
    } catch (Exception $e) {
        $pdo->rollBack();
        setMessage('Erro ao registrar: ' . $e->getMessage(), 'error');
    }
}

$stmt = $pdo->prepare("
    SELECT m.*, a.brinco
    FROM morte m
    JOIN animais a ON m.id_animal = a.id
    WHERE m.id_usuario = ?
    ORDER BY m.data_morte DESC
    LIMIT 20
");
$stmt->execute([$id_usuario]);
$mortes = $stmt->fetchAll();
?>
<?php include '../includes/header.php'; ?>

<section class="screen active">
    <div class="page-header">
        <h2>Registro de Morte</h2>
        <p>Registre os óbitos do rebanho</p>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-<?php echo $message['type']; ?>">
            <?php echo $message['msg']; ?>
        </div>
    <?php endif; ?>

    <div class="alert alert-warning">
        Ao registrar uma morte, o animal será marcado como MORTO no sistema.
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
                                <?php echo $animal['brinco']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Data da Morte <span class="required">*</span></label>
                    <input type="date" name="data_morte" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
            </div>
            <div class="form-group">
                <label>Causa da Morte <span class="required">*</span></label>
                <select name="causa" class="form-control" required>
                    <option value="">Selecione</option>
                    <option value="Doença">Doença</option>
                    <option value="Acidente">Acidente</option>
                    <option value="Idade">Idade</option>
                    <option value="Aborto">Aborto</option>
                    <option value="Infecção">Infecção</option>
                    <option value="Parasita">Parasita</option>
                    <option value="Outra">Outra</option>
                </select>
            </div>
            <div class="form-group">
                <label>Observação</label>
                <textarea name="observacao" class="form-control" rows="3" placeholder="Observações sobre o ocorrido..."></textarea>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-danger">Registrar</button>
                <a href="home.php" class="btn btn-outline">Voltar</a>
            </div>
        </form>
    </div>

    <h3 style="margin: 30px 0 15px;">Histórico de Mortes</h3>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Animal</th>
                    <th>Data</th>
                    <th>Causa</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($mortes)): ?>
                    <?php foreach($mortes as $morte): ?>
                        <tr>
                            <td><strong><?php echo $morte['brinco']; ?></strong></td>
                            <td><?php echo formatDate($morte['data_morte']); ?></td>
                            <td><?php echo $morte['causa']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" style="text-align:center; color:#a0aec0; padding:30px;">
                            Nenhum registro de morte
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php include '../includes/footer.php'; ?>