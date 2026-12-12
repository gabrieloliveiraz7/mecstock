<?php
require_once 'includes/auth.php';
exigirLogin();
require_once 'includes/produtos_helper.php';
require_once 'includes/fornecedores_helper.php';

$titulo = 'Nova Entrada';
$subtitulo = 'Registrar peça que chegou ao depósito';
$msg = '';
$tipoMsg = 'success';

$produtos = getProdutos(true);
$fornecedores = getFornecedores(true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo = trim($_POST['produto'] ?? '');
    $qtd = (int)($_POST['quantidade'] ?? 0);
    $fornecedorId = (int)($_POST['fornecedor_id'] ?? 0);
    $obs = trim($_POST['obs'] ?? '');

    $resultado = registrarMovimentacao('entrada', $codigo, $qtd, [
        'fornecedor_id' => $fornecedorId ?: null,
        'obs' => $obs,
        'motivo' => 'Entrada de estoque',
    ]);
    $msg = $resultado['msg'];
    $tipoMsg = $resultado['ok'] ? 'success' : 'error';
    if ($resultado['ok']) {
        $produtos = getProdutos(true);
    }
}
?>
<?php include 'includes/header.php'; ?>

<?php if ($msg): ?>
  <div class="alert alert-<?= $tipoMsg === 'success' ? 'success' : 'error' ?>" data-toast="1" style="margin-bottom:20px;">
    <?= htmlspecialchars($msg) ?>
  </div>
<?php endif; ?>

<div class="card" style="max-width:560px;">
  <div class="card-header">
    <h3>Registrar entrada de estoque</h3>
  </div>
  <div class="card-body">
    <form method="POST" action="entrada.php">
      <div class="form-group">
        <label for="produto">Produto</label>
        <select id="produto" name="produto" required>
          <option value="">Selecione o produto...</option>
          <?php foreach ($produtos as $p): ?>
            <option value="<?= htmlspecialchars($p['codigo']) ?>">
              <?= htmlspecialchars($p['codigo'] . ' — ' . $p['nome']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label for="quantidade">Quantidade</label>
        <input type="number" id="quantidade" name="quantidade" min="1" required placeholder="Ex: 10">
      </div>
      <div class="form-group">
        <label for="fornecedor_id">Fornecedor</label>
        <select id="fornecedor_id" name="fornecedor_id">
          <option value="">Selecione...</option>
          <?php foreach ($fornecedores as $f): ?>
            <option value="<?= (int)$f['id'] ?>"><?= htmlspecialchars($f['empresa']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label for="obs">Observação</label>
        <input type="text" id="obs" name="obs" placeholder="Opcional">
      </div>
      <div class="form-actions" style="display:flex;gap:10px;margin-top:8px;">
        <button type="submit" class="btn btn-primary">Registrar entrada</button>
        <a href="estoque.php" class="btn btn-outline">Cancelar</a>
      </div>
    </form>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
