<?php
require_once 'includes/auth.php';
exigirLogin();
require_once 'includes/produtos_helper.php';
require_once 'includes/fornecedores_helper.php';

$titulo = 'Dashboard';
$subtitulo = 'O que está no depósito agora';

$produtos = getProdutos(true);
$totalProdutos = count($produtos);
$estoqueBaixo = array_filter($produtos, fn($p) => in_array($p['status'], ['baixo', 'esgotado'], true));
$estoqueEsgotado = array_filter($produtos, fn($p) => $p['status'] === 'esgotado');
$qtdEsgotado = count($estoqueEsgotado);
$qtdBaixo = count($estoqueBaixo);
$valorTotal = array_sum(array_map(fn($p) => $p['quantidade'] * $p['preco'], $produtos));
$ultimasMov = getMovimentacoes(5);
$totalFornecedores = count(getFornecedores(true));
?>
<?php include 'includes/header.php'; ?>

<?php if (isset($_GET['erro']) && $_GET['erro'] === 'permissao'): ?>
  <div class="alert alert-error" data-toast="1" style="margin-bottom:20px;">Você não tem permissão para acessar essa área.</div>
<?php endif; ?>


<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon blue">
      <!-- caixa de peça -->
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <path d="M3 8.5L12 4l9 4.5v7L12 20l-9-4.5v-7z"/>
        <path d="M3 8.5L12 13l9-4.5"/>
        <path d="M12 13v7"/>
      </svg>
    </div>
    <div class="stat-info">
      <span class="stat-label">Total de produtos</span>
      <strong class="stat-value"><?= $totalProdutos ?></strong>
    </div>
  </div>

  <div class="stat-card <?= $qtdBaixo > 0 ? 'alert-soft' : '' ?>">
    <div class="stat-icon orange">
      <!-- alerta reposição -->
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <path d="M12 3L2.5 19.5h19L12 3z"/>
        <path d="M12 10v4"/>
        <circle cx="12" cy="16.5" r="0.8" fill="currentColor" stroke="none"/>
      </svg>
    </div>
    <div class="stat-info">
      <span class="stat-label">Baixo / esgotado</span>
      <strong class="stat-value"><?= $qtdBaixo ?></strong>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-icon green">
      <!-- valor / ficha -->
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <rect x="3" y="6" width="18" height="12" rx="2"/>
        <circle cx="12" cy="12" r="3"/>
        <path d="M3 10h2.5M18.5 10H21M3 14h2.5M18.5 14H21"/>
      </svg>
    </div>
    <div class="stat-info">
      <span class="stat-label">Valor em estoque</span>
      <strong class="stat-value">R$ <?= number_format($valorTotal, 2, ',', '.') ?></strong>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-icon purple">
      <!-- caminhão fornecedor -->
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <path d="M1 16V7h11v9"/>
        <path d="M12 10h4l4 3v3h-8"/>
        <circle cx="5.5" cy="17.5" r="1.5"/>
        <circle cx="16.5" cy="17.5" r="1.5"/>
        <path d="M7 17.5h8"/>
      </svg>
    </div>
    <div class="stat-info">
      <span class="stat-label">Fornecedores</span>
      <strong class="stat-value"><?= $totalFornecedores ?></strong>
    </div>
  </div>
</div>

<nav class="quick-actions" aria-label="Ações rápidas">
  <span class="quick-actions-label">Acesso rápido</span>
  <a href="entrada.php" class="btn btn-primary">Registrar entrada</a>
  <a href="saida.php" class="btn btn-outline">Registrar saída</a>
  <a href="produtos.php" class="btn btn-outline">Consultar produtos</a>
</nav>

<div class="grid-2" style="margin-top: 0;">
  <!-- Alertas de estoque baixo -->
  <div class="card">
    <div class="card-header">
      <h3>Alertas de estoque</h3>
      <a href="estoque.php" class="btn-link">Ver todos</a>
    </div>
    <div class="card-body">
      <?php if ($qtdBaixo === 0): ?>
        <p class="empty-state">Nenhum produto com estoque baixo ou esgotado no momento.</p>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table">
            <thead>
              <tr>
                <th>Produto</th>
                <th>Qtd</th>
                <th>Mínimo</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($estoqueBaixo as $p): ?>
              <tr>
                <td>
                  <strong><?= htmlspecialchars($p['nome']) ?></strong><br>
                  <small class="text-muted"><?= htmlspecialchars($p['codigo']) ?></small>
                </td>
                <td><?= $p['quantidade'] ?></td>
                <td><?= $p['minimo'] ?></td>
                <td><?php if ($p['status'] === 'esgotado'): ?><span class="badge badge-danger">Esgotado</span><?php else: ?><span class="badge badge-warning">Baixo</span><?php endif; ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Últimas movimentações -->
  <div class="card">
    <div class="card-header">
      <h3>Últimas movimentações</h3>
      <a href="relatorios.php" class="btn-link">Ver todas</a>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th>Tipo</th>
              <th>Produto</th>
              <th>Qtd</th>
              <th>Data</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($ultimasMov)): ?>
              <tr><td colspan="4" class="text-muted">Ainda não existem movimentações registradas.</td></tr>
            <?php endif; ?>
            <?php foreach ($ultimasMov as $m): ?>
            <tr>
              <td>
                <?php if ($m['tipo'] === 'entrada'): ?>
                  <span class="badge badge-success">Entrada</span>
                <?php else: ?>
                  <span class="badge badge-danger">Saída</span>
                <?php endif; ?>
              </td>
              <td><?= htmlspecialchars($m['produto']) ?></td>
              <td><?= $m['quantidade'] ?></td>
              <td><?= $m['data'] ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<style>
  /* complementos locais — o visual base vem do style.css */
  .grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    margin-top: 4px;
  }
  @media (max-width: 1000px) {
    .grid-2 { grid-template-columns: 1fr; }
  }
</style>

<?php include 'includes/footer.php'; ?>
