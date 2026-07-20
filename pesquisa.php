<?php
// pages/pesquisa.php
require_once '../config/database.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$id_usuario = $_SESSION['usuario_id'];
$resultados = [];
$busca_realizada = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['buscar'])) {
    $brinco = sanitize($_POST['brinco']);
    
    $busca_realizada = true;
    
    if (!empty($brinco)) {
        $sql = "SELECT id, brinco, raca, sexo, data_nascimento, peso_atual, status FROM animais WHERE id_usuario = ? AND brinco LIKE ?";
        $params = [$id_usuario, "%$brinco%"];
        
        $sql .= " ORDER BY brinco";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $resultados = $stmt->fetchAll();
    }
}
?>
<?php include '../includes/header.php'; ?>

<section class="screen active">
    <div class="page-header">
        <h2>Pesquisa por Brinco</h2>
        <p>Encontre informações específicas sobre seus animais</p>
    </div>

    <div class="form-card">
        <form action="" method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label>Brinco</label>
                    <input type="text" name="brinco" class="form-control" placeholder="Digite o brinco do animal..." value="<?php echo $_POST['brinco'] ?? ''; ?>">
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" name="buscar" class="btn btn-primary">Pesquisar</button>
                <a href="pesquisa.php" class="btn btn-outline">Limpar</a>
            </div>
        </form>
    </div>

    <?php if ($busca_realizada): ?>
        <h3 style="margin: 30px 0 15px;">Resultados da Pesquisa (<?php echo count($resultados); ?> encontrados)</h3>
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
                    <?php if (!empty($resultados)): ?>
                        <?php foreach($resultados as $item): ?>
                            <tr>
                                <td><strong><?php echo $item['brinco']; ?></strong></td>
                                <td><?php echo $item['raca']; ?></td>
                                <td><span class="badge badge-sex-<?php echo strtolower($item['sexo']); ?>">
                                    <?php echo $item['sexo'] == 'M' ? 'Macho' : 'Fêmea'; ?>
                                </span></td>
                                <td><?php echo $item['data_nascimento'] ? formatDate($item['data_nascimento']) : '-'; ?></td>
                                <td><?php echo formatWeight($item['peso_atual']); ?> kg</td>
                                <td>
                                    <span class="badge <?php echo getStatusBadge($item['status']); ?>">
                                        <?php echo ucfirst($item['status']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align:center; color:#a0aec0; padding:30px;">
                                Nenhum resultado encontrado
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php include '../includes/footer.php'; ?>