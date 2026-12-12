<?php
require_once 'includes/auth.php';
exigirLogin();
require_once 'includes/fornecedores_helper.php';

$titulo = 'Fornecedores';
$subtitulo = 'Quem abastece o depósito';
$mensagem = '';
$tipoMsg = 'success';

if (isset($_GET['remover'])) {
    $idRemover = (int)$_GET['remover'];
    $db = getDB();
    $stmt = $db->prepare("UPDATE fornecedores SET ativo = 0 WHERE id = ?");
    if ($stmt->execute([$idRemover])) {
        $mensagem = 'Fornecedor removido com sucesso.';
    } else {
        $mensagem = 'Não foi possível remover o fornecedor.';
        $tipoMsg = 'error';
    }
}

$lista = getFornecedores(true);
?>
<?php include 'includes/header.php'; ?>

<?php if ($mensagem): ?>
  <div class="alert alert-<?= $tipoMsg === 'error' ? 'error' : 'success' ?>" data-toast="1" style="margin-bottom:20px;">
    <?= htmlspecialchars($mensagem) ?>
  </div>
<?php endif; ?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
  <h2 style="font-size:18px;font-weight:700;">Fornecedores cadastrados</h2>
  <a href="novo-fornecedor.php" class="btn btn-primary">+ Novo fornecedor</a>
</div>

<div class="card">
  <div class="card-body" style="padding:0;">
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th>Empresa</th>
            <th>Contato</th>
            <th>Telefone</th>
            <th>E-mail</th>
            <th>Produtos</th>
            <th style="width:160px;">Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($lista) === 0): ?>
            <tr>
              <td colspan="6" style="text-align:center;padding:28px;color:var(--gray-500);">
                Nenhum fornecedor cadastrado.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($lista as $f): ?>
            <tr>
              <td><strong><?= htmlspecialchars($f['empresa']) ?></strong></td>
              <td><?= htmlspecialchars($f['contato']) ?></td>
              <td><?= htmlspecialchars($f['telefone']) ?></td>
              <td><?= htmlspecialchars($f['email']) ?></td>
              <td><?= (int)$f['produtos'] ?></td>
              <td style="display:flex;gap:6px;flex-wrap:wrap;">
                <a href="editar-fornecedor.php?id=<?= (int)$f['id'] ?>"
                   class="btn btn-sm btn-outline"
                   style="padding:5px 10px;font-size:12px;">Editar</a>
                <a href="fornecedores.php?remover=<?= (int)$f['id'] ?>"
                   class="btn btn-sm btn-outline"
                   style="padding:5px 10px;font-size:12px;color:#DC2626;border-color:#FECACA;"
                   onclick="return confirm('Tem certeza que deseja remover este fornecedor?')">
                  Remover
                </a>
              </td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
