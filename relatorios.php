<?php
// pages/relatorios.php
require_once '../config/database.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$id_usuario = $_SESSION['usuario_id'];
$message = getMessage();

// ============================================================
// RELATORIO GERAL
// ============================================================

$stmt = $pdo->prepare("SELECT COUNT(*) as total, SUM(CASE WHEN sexo = 'M' THEN 1 ELSE 0 END) as machos, SUM(CASE WHEN sexo = 'F' THEN 1 ELSE 0 END) as femeas FROM animais WHERE id_usuario = ?");
$stmt->execute([$id_usuario]);
$statsAnimais = $stmt->fetch();

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM partos p JOIN animais a ON p.id_mae = a.id WHERE a.id_usuario = ?");
$stmt->execute([$id_usuario]);
$totalPartos = $stmt->fetch()['total'];

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM vacinacao WHERE id_usuario = ?");
$stmt->execute([$id_usuario]);
$totalVacinacoes = $stmt->fetch()['total'];

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM pesagem WHERE id_usuario = ?");
$stmt->execute([$id_usuario]);
$totalPesagens = $stmt->fetch()['total'];

$stmt = $pdo->prepare("SELECT p.*, a.brinco as brinco_mae FROM partos p JOIN animais a ON p.id_mae = a.id WHERE a.id_usuario = ? ORDER BY p.data_parto DESC LIMIT 10");
$stmt->execute([$id_usuario]);
$ultimosPartos = $stmt->fetchAll();

$stmt = $pdo->prepare("SELECT v.*, a.brinco FROM vacinacao v JOIN animais a ON v.id_animal = a.id WHERE v.id_usuario = ? ORDER BY v.data_vacina DESC LIMIT 10");
$stmt->execute([$id_usuario]);
$ultimasVacinacoes = $stmt->fetchAll();

$stmt = $pdo->prepare("SELECT raca, COUNT(*) as total FROM animais WHERE id_usuario = ? GROUP BY raca ORDER BY total DESC");
$stmt->execute([$id_usuario]);
$racas = $stmt->fetchAll();

// ============================================================
// RELATORIO POR ANIMAL
// ============================================================

$animal_selecionado = isset($_GET['id_animal']) ? $_GET['id_animal'] : 0;
$dados_animal = null;
$historico_animal = [];

if ($animal_selecionado > 0) {
    // Buscar dados do animal
    $stmt = $pdo->prepare("SELECT * FROM animais WHERE id = ? AND id_usuario = ?");
    $stmt->execute([$animal_selecionado, $id_usuario]);
    $dados_animal = $stmt->fetch();
    
    if ($dados_animal) {
        // Buscar historico de pesagem
        $stmt = $pdo->prepare("SELECT * FROM pesagem WHERE id_animal = ? ORDER BY data_pesagem DESC");
        $stmt->execute([$animal_selecionado]);
        $historico_animal['pesagens'] = $stmt->fetchAll();
        
        // Buscar historico de vacinacao
        $stmt = $pdo->prepare("SELECT * FROM vacinacao WHERE id_animal = ? ORDER BY data_vacina DESC");
        $stmt->execute([$animal_selecionado]);
        $historico_animal['vacinacoes'] = $stmt->fetchAll();
        
        // Buscar historico de localizacao
        $stmt = $pdo->prepare("SELECT * FROM localizacao WHERE id_animal = ? ORDER BY data_registro DESC");
        $stmt->execute([$animal_selecionado]);
        $historico_animal['localizacoes'] = $stmt->fetchAll();
        
        // Buscar historico de alimentacao
        $stmt = $pdo->prepare("SELECT * FROM alimentacao WHERE id_animal = ? ORDER BY data_alimentacao DESC");
        $stmt->execute([$animal_selecionado]);
        $historico_animal['alimentacoes'] = $stmt->fetchAll();
        
        // Buscar historico de partos (se for femea)
        if ($dados_animal['sexo'] == 'F') {
            $stmt = $pdo->prepare("SELECT * FROM partos WHERE id_mae = ? ORDER BY data_parto DESC");
            $stmt->execute([$animal_selecionado]);
            $historico_animal['partos'] = $stmt->fetchAll();
        }
        
        // Buscar embarque
        $stmt = $pdo->prepare("SELECT * FROM embarque WHERE id_animal = ? ORDER BY data_embarque DESC");
        $stmt->execute([$animal_selecionado]);
        $historico_animal['embarques'] = $stmt->fetchAll();
        
        // Buscar morte
        $stmt = $pdo->prepare("SELECT * FROM morte WHERE id_animal = ?");
        $stmt->execute([$animal_selecionado]);
        $historico_animal['morte'] = $stmt->fetch();
    }
}

// Buscar lista de animais para o select
$stmt = $pdo->prepare("SELECT id, brinco, raca FROM animais WHERE id_usuario = ? ORDER BY brinco");
$stmt->execute([$id_usuario]);
$lista_animais = $stmt->fetchAll();
?>
<?php include '../includes/header.php'; ?>

<section class="screen active">
    <div class="page-header">
        <h2>Relatorios</h2>
        <p>Analises e relatorios da fazenda</p>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-<?php echo $message['type']; ?>">
            <?php echo $message['msg']; ?>
        </div>
    <?php endif; ?>

    <!-- TABS -->
    <div class="tabs">
        <button class="tab active" onclick="showTab('relatorio-geral')">Relatorio Geral</button>
        <button class="tab" onclick="showTab('relatorio-animal')">Relatorio por Animal</button>
    </div>

    <!-- ============================================================
    RELATORIO GERAL
    ============================================================ -->
    <div id="relatorio-geral" class="tab-content active">
        <div class="form-card">
            <h3 style="font-size:18px; margin-bottom:20px;">Resumo do Rebanho</h3>
            
            <div class="stats">
                <div class="stat-card">
                    <div class="number"><?php echo $statsAnimais['total']; ?></div>
                    <div class="label">Total Animais</div>
                </div>
                <div class="stat-card blue">
                    <div class="number"><?php echo $statsAnimais['machos']; ?></div>
                    <div class="label">Machos</div>
                </div>
                <div class="stat-card purple">
                    <div class="number"><?php echo $statsAnimais['femeas']; ?></div>
                    <div class="label">Femeas</div>
                </div>
                <div class="stat-card orange">
                    <div class="number"><?php echo $totalPartos; ?></div>
                    <div class="label">Total Partos</div>
                </div>
                <div class="stat-card green">
                    <div class="number"><?php echo $totalVacinacoes; ?></div>
                    <div class="label">Total Vacinacoes</div>
                </div>
                <div class="stat-card red">
                    <div class="number"><?php echo $totalPesagens; ?></div>
                    <div class="label">Total Pesagens</div>
                </div>
            </div>

            <?php if (!empty($racas)): ?>
                <div style="margin-bottom:20px;">
                    <h4 style="font-size:15px; margin-bottom:15px;">Distribuicao por Raca</h4>
                    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(150px,1fr)); gap:10px;">
                        <?php foreach($racas as $raca): ?>
                            <div style="background:#f7fafc; padding:12px; border-radius:8px; text-align:center;">
                                <strong><?php echo $raca['raca']; ?></strong>
                                <p style="font-size:20px; font-weight:700; color:#48bb78;"><?php echo $raca['total']; ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <h4 style="font-size:15px; margin: 25px 0 15px;">Ultimos Partos</h4>
            <div class="table-wrap" style="margin-bottom:25px;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Brinco Mae</th>
                            <th>Brinco Bezerro</th>
                            <th>Data Parto</th>
                            <th>Peso</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($ultimosPartos as $parto): ?>
                            <tr>
                                <td><strong><?php echo $parto['brinco_mae']; ?></strong></td>
                                <td><strong><?php echo $parto['brinco_bezerro']; ?></strong></td>
                                <td><?php echo formatDate($parto['data_parto']); ?></td>
                                <td><?php echo formatWeight($parto['peso_medio']); ?> kg</td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($ultimosPartos)): ?>
                            <tr><td colspan="4" style="text-align:center; color:#a0aec0;">Nenhum parto registrado</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <h4 style="font-size:15px; margin: 25px 0 15px;">Ultimas Vacinacoes</h4>
            <div class="table-wrap" style="margin-bottom:25px;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Animal</th>
                            <th>Vacina</th>
                            <th>Data</th>
                            <th>Proxima</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($ultimasVacinacoes as $vacina): ?>
                            <tr>
                                <td><strong><?php echo $vacina['brinco']; ?></strong></td>
                                <td><?php echo $vacina['tipo_vacina']; ?></td>
                                <td><?php echo formatDate($vacina['data_vacina']); ?></td>
                                <td><?php echo $vacina['proxima_dose'] ? formatDate($vacina['proxima_dose']) : '-'; ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($ultimasVacinacoes)): ?>
                            <tr><td colspan="4" style="text-align:center; color:#a0aec0;">Nenhuma vacinacao registrada</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="form-actions">
                <button class="btn btn-primary" onclick="window.print()">Imprimir Relatorio</button>
                <button class="btn btn-secondary" onclick="alert('Funcao de exportacao em desenvolvimento')">Exportar</button>
                <a href="home.php" class="btn btn-outline">Voltar</a>
            </div>
        </div>
    </div>

    <!-- ============================================================
    RELATORIO POR ANIMAL
    ============================================================ -->
    <div id="relatorio-animal" class="tab-content">
        <div class="form-card">
            <h3 style="font-size:18px; margin-bottom:20px;">Relatorio por Animal</h3>
            
            <form action="" method="GET" style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:20px;">
                <div style="flex:1; min-width:200px;">
                    <select name="id_animal" class="form-control" required>
                        <option value="">Selecione um animal</option>
                        <?php foreach($lista_animais as $animal): ?>
                            <option value="<?php echo $animal['id']; ?>" <?php echo $animal_selecionado == $animal['id'] ? 'selected' : ''; ?>>
                                <?php echo $animal['brinco']; ?> - <?php echo $animal['raca']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Buscar</button>
                <a href="relatorios.php" class="btn btn-outline">Limpar</a>
            </form>

            <?php if ($animal_selecionado > 0 && $dados_animal): ?>
                <!-- Dados do Animal -->
                <div style="background:#f7fafc; padding:20px; border-radius:10px; margin-bottom:20px;">
                    <h4 style="font-size:16px; margin-bottom:15px;">Dados do Animal</h4>
                    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px,1fr)); gap:10px;">
                        <div><strong>Brinco:</strong> <?php echo $dados_animal['brinco']; ?></div>
                        <div><strong>Raca:</strong> <?php echo $dados_animal['raca']; ?></div>
                        <div><strong>Sexo:</strong> <?php echo $dados_animal['sexo'] == 'M' ? 'Macho' : 'Femea'; ?></div>
                        <div><strong>Data Nascimento:</strong> <?php echo $dados_animal['data_nascimento'] ? formatDate($dados_animal['data_nascimento']) : '-'; ?></div>
                        <div><strong>Peso Nascimento:</strong> <?php echo formatWeight($dados_animal['peso_nascimento']); ?> kg</div>
                        <div><strong>Peso Atual:</strong> <?php echo formatWeight($dados_animal['peso_atual']); ?> kg</div>
                        <div><strong>Observacoes:</strong> <?php echo $dados_animal['observacoes'] ?: '-'; ?></div>
                    </div>
                </div>

                <!-- Historico de Pesagem -->
                <?php if (!empty($historico_animal['pesagens'])): ?>
                    <h4 style="font-size:15px; margin: 20px 0 15px;">Historico de Pesagem</h4>
                    <div class="table-wrap" style="margin-bottom:20px;">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Data</th>
                                    <th>Peso (kg)</th>
                                    <th>Observacao</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($historico_animal['pesagens'] as $pesagem): ?>
                                    <tr>
                                        <td><?php echo formatDate($pesagem['data_pesagem']); ?></td>
                                        <td><?php echo formatWeight($pesagem['peso_kg']); ?></td>
                                        <td><?php echo $pesagem['observacao'] ?: '-'; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

                <!-- Historico de Vacinacao -->
                <?php if (!empty($historico_animal['vacinacoes'])): ?>
                    <h4 style="font-size:15px; margin: 20px 0 15px;">Historico de Vacinacao</h4>
                    <div class="table-wrap" style="margin-bottom:20px;">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Data</th>
                                    <th>Vacina</th>
                                    <th>Lote</th>
                                    <th>Proxima Dose</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($historico_animal['vacinacoes'] as $vacina): ?>
                                    <tr>
                                        <td><?php echo formatDate($vacina['data_vacina']); ?></td>
                                        <td><?php echo $vacina['tipo_vacina']; ?></td>
                                        <td><?php echo $vacina['lote'] ?: '-'; ?></td>
                                        <td><?php echo $vacina['proxima_dose'] ? formatDate($vacina['proxima_dose']) : '-'; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

                <!-- Historico de Localizacao -->
                <?php if (!empty($historico_animal['localizacoes'])): ?>
                    <h4 style="font-size:15px; margin: 20px 0 15px;">Historico de Localizacao</h4>
                    <div class="table-wrap" style="margin-bottom:20px;">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Data</th>
                                    <th>Piquete/Lote</th>
                                    <th>Observacao</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($historico_animal['localizacoes'] as $loc): ?>
                                    <tr>
                                        <td><?php echo formatDate($loc['data_registro']); ?></td>
                                        <td><?php echo $loc['piquete']; ?></td>
                                        <td><?php echo $loc['observacao'] ?: '-'; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

                <!-- Historico de Alimentacao -->
                <?php if (!empty($historico_animal['alimentacoes'])): ?>
                    <h4 style="font-size:15px; margin: 20px 0 15px;">Historico de Alimentacao</h4>
                    <div class="table-wrap" style="margin-bottom:20px;">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Data</th>
                                    <th>Racao</th>
                                    <th>Observacao</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($historico_animal['alimentacoes'] as $alim): ?>
                                    <tr>
                                        <td><?php echo formatDate($alim['data_alimentacao']); ?></td>
                                        <td><?php echo $alim['tipo_raca']; ?></td>
                                        <td><?php echo $alim['observacao'] ?: '-'; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

                <!-- Historico de Partos (se for femea) -->
                <?php if ($dados_animal['sexo'] == 'F' && !empty($historico_animal['partos'])): ?>
                    <h4 style="font-size:15px; margin: 20px 0 15px;">Historico de Partos</h4>
                    <div class="table-wrap" style="margin-bottom:20px;">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Data Parto</th>
                                    <th>Brinco Bezerro</th>
                                    <th>Data Nascimento</th>
                                    <th>Peso</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($historico_animal['partos'] as $parto): ?>
                                    <tr>
                                        <td><?php echo formatDate($parto['data_parto']); ?></td>
                                        <td><strong><?php echo $parto['brinco_bezerro']; ?></strong></td>
                                        <td><?php echo formatDate($parto['data_nascimento']); ?></td>
                                        <td><?php echo formatWeight($parto['peso_medio']); ?> kg</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

                <!-- Embarque -->
                <?php if (!empty($historico_animal['embarques'])): ?>
                    <h4 style="font-size:15px; margin: 20px 0 15px;">Historico de Embarque</h4>
                    <div class="table-wrap" style="margin-bottom:20px;">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Data</th>
                                    <th>Destino</th>
                                    <th>Observacao</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($historico_animal['embarques'] as $emb): ?>
                                    <tr>
                                        <td><?php echo formatDate($emb['data_embarque']); ?></td>
                                        <td><?php echo $emb['destino']; ?></td>
                                        <td><?php echo $emb['observacao'] ?: '-'; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

                <!-- Morte -->
                <?php if (!empty($historico_animal['morte'])): ?>
                    <h4 style="font-size:15px; margin: 20px 0 15px;">Registro de Morte</h4>
                    <div class="table-wrap" style="margin-bottom:20px;">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Data</th>
                                    <th>Causa</th>
                                    <th>Observacao</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?php echo formatDate($historico_animal['morte']['data_morte']); ?></td>
                                    <td><?php echo $historico_animal['morte']['causa']; ?></td>
                                    <td><?php echo $historico_animal['morte']['observacao'] ?: '-'; ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

                <div class="form-actions">
                    <button class="btn btn-primary" onclick="window.print()">Imprimir Relatorio</button>
                    <button class="btn btn-secondary" onclick="alert('Funcao de exportacao em desenvolvimento')">Exportar</button>
                </div>

            <?php elseif ($animal_selecionado > 0 && !$dados_animal): ?>
                <div class="alert alert-error">Animal nao encontrado.</div>
            <?php else: ?>
                <div class="alert alert-info">Selecione um animal para visualizar o relatorio completo.</div>
            <?php endif; ?>
        </div>
    </div>
</section>

<script>
function showTab(tabId) {
    // Esconde todos os tabs
    document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tabs .tab').forEach(t => t.classList.remove('active'));
    
    // Mostra o tab selecionado
    const target = document.getElementById(tabId);
    if (target) target.classList.add('active');
    
    const tab = document.querySelector(`.tabs .tab[onclick*="${tabId}"]`);
    if (tab) tab.classList.add('active');
}
</script>

<?php include '../includes/footer.php'; ?>