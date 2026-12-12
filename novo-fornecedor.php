<?php
require_once 'includes/auth.php';
exigirLogin();
require_once 'includes/fornecedores_helper.php';

$titulo = 'Novo Fornecedor';
$subtitulo = 'Cadastrar novo fornecedor';
$msg = '';
$sucesso = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ok = adicionarFornecedor([
        'empresa'  => $_POST['empresa'] ?? '',
        'contato'  => $_POST['contato'] ?? '',
        'telefone' => $_POST['telefone'] ?? '',
        'email'    => $_POST['email'] ?? '',
    ]);
    if ($ok) {
        $sucesso = true;
        $msg = 'Fornecedor cadastrado com sucesso!';
    } else {
        $msg = 'Não foi possível cadastrar o fornecedor.';
    }
}
?>
<?php include 'includes/header.php'; ?>

<?php if ($msg): ?>
  <div class="alert alert-<?= $sucesso ? 'success' : 'error' ?>" data-toast="1" style="margin-bottom:20px;">
    <?= htmlspecialchars($msg) ?>
  </div>
<?php endif; ?>

<div class="card" style="max-width:560px;">
  <div class="card-header"><h3>Dados do fornecedor</h3></div>
  <div class="card-body">
    <form method="POST" action="novo-fornecedor.php">
      <div class="form-group">
        <label>Nome da empresa</label>
        <input type="text" name="empresa" required placeholder="Ex: Auto Peças Centro">
      </div>
      <div class="form-group">
        <label>Nome do contato</label>
        <input type="text" name="contato" required placeholder="Ex: João Silva">
      </div>
      <div class="form-group">
        <label>Telefone</label>
        <input type="text" name="telefone" required placeholder="(11) 99999-9999">
      </div>
      <div class="form-group">
        <label>E-mail</label>
        <input type="email" name="email" required placeholder="contato@empresa.com">
      </div>
      <div class="form-actions" style="display:flex;gap:10px;margin-top:8px;">
        <button type="submit" class="btn btn-primary">Salvar fornecedor</button>
        <a href="fornecedores.php" class="btn btn-outline">Voltar</a>
      </div>
    </form>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
