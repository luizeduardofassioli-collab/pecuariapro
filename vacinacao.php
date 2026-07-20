<?php
// pages/vacinacao.php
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
        $stmt = $pdo->prepare("INSERT INTO vacinacao (id_usuario, id_animal, data_vacina, tipo_vacina, lote, proxima_dose, observacao) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $id_usuario,
            $_POST['id_animal'],
            $_POST['data_vacina'],
            sanitize($_POST['tipo_vacina']),
            sanitize($_POST['lote']),
            $_POST['proxima_dose'],
            sanitize($_POST['observacao'])
        ]);
        
        setMessage('Vacinação registrada com sucesso!', 'success');
        redirect('vacinacao.php');
        
    } catch (Exception $e) {
        setMessage('Erro ao registrar: ' . $e->getMessage(), 'error');
    }
}

$stmt = $pdo->prepare("
    SELECT v.*, a.brinco
    FROM vacinacao v
    JOIN animais a ON v.id_animal = a.id
    WHERE v.id_usuario = ?
    ORDER BY v.data_vacina DESC
    LIMIT 20
");
$stmt->execute([$id_usuario]);
$vacinacoes = $stmt->fetchAll();
?>
<?php include '../includes/header.php'; ?>

<section class="screen active">
    <div class="page-header">
        <h2>Vacinação</h2>
        <p>Registro de vacinas aplicadas</p>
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
                    <input type="date" name="data_vacina" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Tipo de Vacina <span class="required">*</span></label>
                    <input type="text" name="tipo_vacina" class="form-control" placeholder="Ex: Febre Aftosa, Brucelose..." required>
                </div>
                <div class="form-group">
                    <label>Lote</label>
                    <input type="text" name="lote" class="form-control" placeholder="Número do lote">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Próxima Dose</label>
                    <input type="date" name="proxima_dose" class="form-control">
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

    <h3 style="margin: 30px 0 15px;">Histórico de Vacinação</h3>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Animal</th>
                    <th>Vacina</th>
                    <th>Data</th>
                    <th>Próxima Dose</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($vacinacoes)): ?>
                    <?php foreach($vacinacoes as $vacina): ?>
                        <tr>
                            <td><strong><?php echo $vacina['brinco']; ?></strong></td>
                            <td><?php echo $vacina['tipo_vacina']; ?></td>
                            <td><?php echo formatDate($vacina['data_vacina']); ?></td>
                            <td><?php echo $vacina['proxima_dose'] ? formatDate($vacina['proxima_dose']) : '-'; ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align:center; color:#a0aec0; padding:30px;">
                            Nenhuma vacinação registrada
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php include '../includes/footer.php'; ?>