<?php
require_once 'includes/auth.php';
exigirLogin();
require_once 'includes/fornecedores_helper.php';

$id = (int)($_GET['id'] ?? 0);
$fornecedor = getFornecedorPorId($id);
if (!$fornecedor || !$fornecedor['ativo']) {
    header('Location: fornecedores.php');
    exit;
}

$titulo = 'Editar Fornecedor';
$subtitulo = 'Atualizar dados de ' . $fornecedor['empresa'];
$msg = '';
$sucesso = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ok = atualizarFornecedor($id, [
        'empresa'  => $_POST['empresa'] ?? '',
        'contato'  => $_POST['contato'] ?? '',
        'telefone' => $_POST['telefone'] ?? '',
        'email'    => $_POST['email'] ?? '',
    ]);
    if ($ok) {
        $sucesso = true;
        $msg = 'Fornecedor atualizado com sucesso!';
        $fornecedor = getFornecedorPorId($id);
    } else {
        $msg = 'Não foi possível atualizar o fornecedor.';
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
    <form method="POST" action="editar-fornecedor.php?id=<?= $id ?>">
      <div class="form-group">
        <label>Nome da empresa</label>
        <input type="text" name="empresa" required value="<?= htmlspecialchars($fornecedor['empresa']) ?>">
      </div>
      <div class="form-group">
        <label>Nome do contato</label>
        <input type="text" name="contato" required value="<?= htmlspecialchars($fornecedor['contato']) ?>">
      </div>
      <div class="form-group">
        <label>Telefone</label>
        <input type="text" name="telefone" required value="<?= htmlspecialchars($fornecedor['telefone']) ?>">
      </div>
      <div class="form-group">
        <label>E-mail</label>
        <input type="email" name="email" required value="<?= htmlspecialchars($fornecedor['email']) ?>">
      </div>
      <div class="form-actions" style="display:flex;gap:10px;margin-top:8px;">
        <button type="submit" class="btn btn-primary">Salvar alterações</button>
        <a href="fornecedores.php" class="btn btn-outline">Voltar</a>
      </div>
    </form>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
