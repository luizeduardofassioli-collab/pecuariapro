<?php
// pages/animais.php
require_once '../config/database.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$message = getMessage();
$id_usuario = $_SESSION['usuario_id'];

// Processar cadastro
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'cadastrar') {
    try {
        $stmt = $pdo->prepare("
            INSERT INTO animais (
                id_usuario, 
                brinco, 
                raca, 
                sexo, 
                data_nascimento, 
                peso_nascimento, 
                peso_atual, 
                observacoes
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $id_usuario,
            sanitize($_POST['brinco']),
            sanitize($_POST['raca']),
            $_POST['sexo'],
            $_POST['data_nascimento'],
            $_POST['peso_nascimento'],
            $_POST['peso_nascimento'],
            sanitize($_POST['observacoes'])
        ]);
        
        setMessage('Animal cadastrado com sucesso!', 'success');
        redirect('animais.php');
        
    } catch (PDOException $e) {
        if ($e->errorInfo[1] == 1452) {
            setMessage('Erro: Usuário não encontrado. Faça login novamente.', 'error');
            redirect('login.php');
        } else {
            setMessage('Erro ao cadastrar: ' . $e->getMessage(), 'error');
        }
    } catch (Exception $e) {
        setMessage('Erro ao cadastrar: ' . $e->getMessage(), 'error');
    }
}

$stmt = $pdo->prepare("SELECT * FROM animais WHERE id_usuario = ? ORDER BY id DESC");
$stmt->execute([$id_usuario]);
$animais = $stmt->fetchAll();
?>
<?php include '../includes/header.php'; ?>

<section class="screen active">
    <div class="page-header">
        <h2>Animais</h2>
        <p>Cadastro e gestão de animais</p>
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
                    <label>Brinco <span class="required">*</span></label>
                    <input type="text" name="brinco" class="form-control" placeholder="Ex: B001" required>
                </div>
                <div class="form-group">
                    <label>Raça <span class="required">*</span></label>
                    <input type="text" name="raca" class="form-control" placeholder="Ex: Nelore, Angus..." required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Sexo <span class="required">*</span></label>
                    <select name="sexo" class="form-control" required>
                        <option value="M">Macho</option>
                        <option value="F">Fêmea</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Data de Nascimento</label>
                    <input type="date" name="data_nascimento" class="form-control">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Peso ao Nascimento (kg)</label>
                    <input type="number" step="0.01" name="peso_nascimento" class="form-control" placeholder="0,00">
                </div>
                <div class="form-group">
                    <label>Observações</label>
                    <textarea name="observacoes" class="form-control" rows="2" placeholder="Observações..."></textarea>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Salvar</button>
                <a href="home.php" class="btn btn-outline">Voltar</a>
            </div>
        </form>
    </div>

    <h3 style="margin: 30px 0 15px;">Animais Cadastrados</h3>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Brinco</th>
                    <th>Raça</th>
                    <th>Sexo</th>
                    <th>Nascimento</th>
                    <th>Peso</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($animais)): ?>
                    <?php foreach($animais as $animal): ?>
                        <tr>
                            <td><strong><?php echo $animal['brinco']; ?></strong></td>
                            <td><?php echo $animal['raca']; ?></td>
                            <td><span class="badge badge-sex-<?php echo strtolower($animal['sexo']); ?>">
                                <?php echo $animal['sexo'] == 'M' ? 'Macho' : 'Fêmea'; ?>
                            </span></td>
                            <td><?php echo $animal['data_nascimento'] ? formatDate($animal['data_nascimento']) : '-'; ?></td>
                            <td><?php echo formatWeight($animal['peso_atual']); ?> kg</td>
                            <td>
                                <span class="badge <?php echo getStatusBadge($animal['status']); ?>">
                                    <?php echo ucfirst($animal['status']); ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center; color:#a0aec0; padding:30px;">
                            Nenhum animal cadastrado
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php include '../includes/footer.php'; ?>