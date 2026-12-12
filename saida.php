<?php
require_once 'includes/auth.php';
exigirLogin();
require_once 'includes/produtos_helper.php';

$titulo = 'Nova Saída';
$subtitulo = 'Registrar baixa de peça do depósito';
$msg = '';
$tipoMsg = 'success';

$produtos = getProdutos(true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo = trim($_POST['produto'] ?? '');
    $qtd = (int)($_POST['quantidade'] ?? 0);
    $motivo = trim($_POST['motivo'] ?? 'Utilização em veículo');
    $obs = trim($_POST['obs'] ?? '');

    $resultado = registrarMovimentacao('saida', $codigo, $qtd, [
        'motivo' => $motivo,
        'obs' => $obs,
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
    <h3>Registrar saída de estoque</h3>
  </div>
  <div class="card-body">
    <form method="POST" action="saida.php">
      <div class="form-group">
        <label for="produto">Produto</label>
        <select id="produto" name="produto" required>
          <option value="">Selecione o produto...</option>
          <?php foreach ($produtos as $p): ?>
            <option value="<?= htmlspecialchars($p['codigo']) ?>">
              <?= htmlspecialchars($p['codigo'] . ' — ' . $p['nome'] . ' (qtd: ' . $p['quantidade'] . ')') ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label for="quantidade">Quantidade</label>
        <input type="number" id="quantidade" name="quantidade" min="1" required placeholder="Ex: 2">
      </div>
      <div class="form-group">
        <label for="motivo">Motivo</label>
        <select id="motivo" name="motivo" required>
          <option value="">Selecione...</option>
          <option value="Utilização em veículo">Utilização em veículo</option>
          <option value="Venda">Venda</option>
          <option value="Transferência">Transferência</option>
          <option value="Ajuste de inventário">Ajuste de inventário</option>
          <option value="Outro">Outro</option>
        </select>
      </div>
      <div class="form-group">
        <label for="obs">Observação</label>
        <input type="text" id="obs" name="obs" placeholder="Ex: placa do veículo">
      </div>
      <div class="form-actions" style="display:flex;gap:10px;margin-top:8px;">
        <button type="submit" class="btn btn-primary">Registrar saída</button>
        <a href="estoque.php" class="btn btn-outline">Cancelar</a>
      </div>
    </form>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
