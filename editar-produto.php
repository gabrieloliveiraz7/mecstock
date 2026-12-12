<?php
require_once 'includes/auth.php';
exigirLogin();

require_once 'includes/produtos_helper.php';
$locais = locaisEstoque();

$codigo = $_GET['codigo'] ?? '';
$produto = getProdutoPorCodigo($codigo);

if (!$produto) {
    header('Location: produtos.php');
    exit;
}

$titulo = 'Editar Produto';
$subtitulo = 'Alterar dados do produto ' . $codigo;
$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $qtd = (int)($_POST['quantidade'] ?? 0);
    $min = (int)($_POST['minimo'] ?? 0);
    atualizarProduto($codigo, [
        'nome' => trim($_POST['nome'] ?? ''),
        'categoria' => trim($_POST['categoria'] ?? ''),
        'marca' => trim($_POST['marca'] ?? ''),
        'quantidade' => $qtd,
        'minimo' => $min,
        'preco' => (float)($_POST['preco'] ?? 0),
        'localizacao' => trim($_POST['localizacao'] ?? ''),
        'status' => ($qtd <= $min) ? 'baixo' : 'normal',
    ]);
    $mensagem = 'Produto atualizado com sucesso!';
    $produto = getProdutoPorCodigo($codigo);
}
?>
<?php include 'includes/header.php'; ?>

<?php if ($mensagem): ?>
  <div class="alert alert-success" data-toast="1" style="margin-bottom:20px;"><?= htmlspecialchars($mensagem) ?></div>
<?php endif; ?>

<div class="card" style="max-width:560px;">
  <div class="card-header">
    <h3>Editar: <?= htmlspecialchars($produto['nome']) ?></h3>
  </div>
  <div class="card-body">
    <form method="POST" action="editar-produto.php?codigo=<?= urlencode($codigo) ?>">
      <div class="form-group">
        <label>Código</label>
        <input type="text" value="<?= htmlspecialchars($produto['codigo']) ?>" disabled style="background:#F3F4F6;">
      </div>
      <div class="form-group">
        <label>Nome</label>
        <input type="text" name="nome" required value="<?= htmlspecialchars($produto['nome']) ?>">
      </div>
      <div class="form-group">
        <label>Categoria</label>
        <input type="text" name="categoria" required value="<?= htmlspecialchars($produto['categoria']) ?>">
      </div>
      <div class="form-group">
        <label>Marca</label>
        <input type="text" name="marca" value="<?= htmlspecialchars($produto['marca'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Quantidade</label>
        <input type="number" name="quantidade" min="0" value="<?= (int)$produto['quantidade'] ?>">
      </div>
      <div class="form-group">
        <label>Estoque mínimo</label>
        <input type="number" name="minimo" min="0" value="<?= (int)$produto['minimo'] ?>">
      </div>
      <div class="form-group">
        <label>Preço (R$)</label>
        <input type="number" name="preco" step="0.01" min="0" value="<?= number_format($produto['preco'], 2, '.', '') ?>">
      </div>
      <div class="form-group">
        <label>Localização</label>
        <select name="localizacao" required>
          <?php
            $locAtual = $produto['localizacao'] ?? '';
            foreach ($locais as $loc):
          ?>
            <option value="<?= htmlspecialchars($loc) ?>" <?= $loc === $locAtual ? 'selected' : '' ?>><?= htmlspecialchars($loc) ?></option>
          <?php endforeach; ?>
          <?php if ($locAtual && !in_array($locAtual, $locais, true)): ?>
            <option value="<?= htmlspecialchars($locAtual) ?>" selected><?= htmlspecialchars($locAtual) ?></option>
          <?php endif; ?>
        </select>
      </div>
      <div style="display:flex;gap:10px;margin-top:8px;">
        <button type="submit" class="btn btn-primary">Salvar alterações</button>
        <a href="produtos.php" class="btn btn-outline">Voltar</a>
      </div>
    </form>
  </div>
</div>

<style>
  .form-group { margin-bottom: 16px; }
  .form-group label { display:block; font-size:13px; font-weight:600; margin-bottom:6px; color:var(--gray-700); }
  .form-group input,
  .form-group select {
    width:100%; padding:10px 12px; border:1.5px solid var(--gray-300); border-radius:8px; font-size:14px;
  }
</style>

<?php include 'includes/footer.php'; ?>
