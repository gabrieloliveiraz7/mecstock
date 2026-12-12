<?php
date_default_timezone_set('America/Sao_Paulo');
require_once 'includes/auth.php';
exigirLogin();
require_once 'includes/produtos_helper.php';

$produtosAtivos = getProdutos(true);
$estoqueBaixo = array_values(array_filter($produtosAtivos, fn($p) => ($p['status'] ?? '') === 'baixo'));

// Custo estimado para repor até o mínimo
$custoRepos = 0;
$acoesRepos = [];
foreach ($estoqueBaixo as $p) {
    $falta = max(0, (int)$p['minimo'] - (int)$p['quantidade']);
    // sugerir comprar um pouco acima do mínimo (mínimo + 20% ou pelo menos a falta)
    $sugerido = max($falta, (int)ceil($p['minimo'] * 0.5));
    if ($falta > 0) {
        $sugerido = max($falta, $sugerido);
    } else {
        $sugerido = max(1, (int)ceil($p['minimo'] * 0.3));
    }
    $custo = $sugerido * (float)$p['preco'];
    $custoRepos += $custo;
    $acoesRepos[] = [
        'codigo' => $p['codigo'],
        'nome' => $p['nome'],
        'qtd_atual' => (int)$p['quantidade'],
        'minimo' => (int)$p['minimo'],
        'comprar' => $sugerido,
        'fornecedor' => $p['fornecedor'] ?? '—',
        'custo' => $custo,
        'prioridade' => ((int)$p['quantidade'] === 0) ? 'Urgente' : (((int)$p['quantidade'] <= (int)$p['minimo'] / 2) ? 'Alta' : 'Média'),
    ];
}

// Ordenar por prioridade
$ordem = ['Urgente' => 0, 'Alta' => 1, 'Média' => 2];
usort($acoesRepos, fn($a, $b) => ($ordem[$a['prioridade']] ?? 9) <=> ($ordem[$b['prioridade']] ?? 9));

// Capital concentrado (produtos com maior valor parado no estoque)
$porValor = $produtosAtivos;
usort($porValor, fn($a, $b) =>
    (($b['quantidade'] * $b['preco']) <=> ($a['quantidade'] * $a['preco']))
);
$topValor = array_slice($porValor, 0, 5);

$movimentacoes = getMovimentacoes(100);
// Análise de movimentações
$entradas = array_filter($movimentacoes, fn($m) => $m['tipo'] === 'entrada');
$saidas = array_filter($movimentacoes, fn($m) => $m['tipo'] === 'saida');
$qtdEntrada = array_sum(array_map(fn($m) => (int)$m['quantidade'], $entradas));
$qtdSaida = array_sum(array_map(fn($m) => (int)$m['quantidade'], $saidas));

// Produtos mais retirados (saídas)
$saidaPorProduto = [];
foreach ($saidas as $m) {
    $nome = $m['produto'];
    if (!isset($saidaPorProduto[$nome])) $saidaPorProduto[$nome] = 0;
    $saidaPorProduto[$nome] += (int)$m['quantidade'];
}
arsort($saidaPorProduto);
$maisSaidas = array_slice($saidaPorProduto, 0, 5, true);

// Fornecedores mais usados nas entradas
$fornCount = [];
foreach ($entradas as $m) {
    $f = $m['fornecedor'] ?? '—';
    if (!isset($fornCount[$f])) $fornCount[$f] = 0;
    $fornCount[$f]++;
}
arsort($fornCount);

$titulo = 'Relatórios';
$subtitulo = 'Reposição, capital parado e peças que mais saem';
?>
<?php include 'includes/header.php'; ?>

<div class="page-header" style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:20px;">
  <div>
    <h2 style="font-size:18px;font-weight:700;margin:0;">Relatório do depósito</h2>
    <p style="color:var(--gray-500);font-size:14px;margin:4px 0 0;">
      Comercial EstoqueSimples · <?= date('d/m/Y \à\s H:i') ?>
    </p>
  </div>
  <div style="display:flex;gap:10px;flex-wrap:wrap;">
    <button type="button" class="btn btn-primary btn-acao" onclick="window.print()">Imprimir</button>
    <a href="export-relatorio.php" class="btn btn-outline btn-acao">Exportar CSV</a>
  </div>
</div>

<div id="areaImpressao">

  <!-- Mesmo modelo de cards da Dashboard -->
  <div class="stats-grid" style="margin-bottom:24px;">
    <div class="stat-card">
      <div class="stat-icon orange">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 9v4M12 17h.01"/><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
      </div>
      <div class="stat-info">
        <span class="stat-label">Itens para repor</span>
        <strong class="stat-value"><?= count($acoesRepos) ?></strong>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon green">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
      </div>
      <div class="stat-info">
        <span class="stat-label">Custo da reposição</span>
        <strong class="stat-value" style="white-space:nowrap;">R$ <?= number_format($custoRepos, 2, ',', '.') ?></strong>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon red">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/></svg>
      </div>
      <div class="stat-info">
        <span class="stat-label">Saídas no período</span>
        <strong class="stat-value"><?= $qtdSaida ?> un.</strong>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon blue">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
      </div>
      <div class="stat-info">
        <span class="stat-label">Entradas no período</span>
        <strong class="stat-value"><?= $qtdEntrada ?> un.</strong>
      </div>
    </div>
  </div>

  <!-- 1. O que comprar -->
  <div class="card" style="margin-bottom:24px;">
    <div class="card-header">
      <h3>1. Lista de compra sugerida</h3>
    </div>
    <div class="card-body" style="padding:0;">
      <?php if (count($acoesRepos) === 0): ?>
        <p style="padding:24px;color:var(--gray-500);text-align:center;">Nenhuma reposição necessária no momento.</p>
      <?php else: ?>
      <p class="rel-hint">Lista priorizada para evitar falta de produto e perda de venda. Use o fornecedor indicado para cotar a compra.</p>
      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th>Prioridade</th>
              <th>Produto</th>
              <th>Qtd atual</th>
              <th>Mínimo</th>
              <th>Comprar (sugestão)</th>
              <th>Fornecedor</th>
              <th>Custo estimado</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($acoesRepos as $a): ?>
            <tr>
              <td>
                <?php if ($a['prioridade'] === 'Urgente'): ?>
                  <span class="badge badge-danger">Urgente</span>
                <?php elseif ($a['prioridade'] === 'Alta'): ?>
                  <span class="badge badge-success">Alta</span>
                <?php else: ?>
                  <span class="badge" style="background:#FEF3C7;color:#92400E;">Média</span>
                <?php endif; ?>
              </td>
              <td>
                <strong><?= htmlspecialchars($a['nome']) ?></strong><br>
                <small class="text-muted"><?= htmlspecialchars($a['codigo']) ?></small>
              </td>
              <td><?= $a['qtd_atual'] ?></td>
              <td><?= $a['minimo'] ?></td>
              <td><strong><?= $a['comprar'] ?> un.</strong></td>
              <td><?= htmlspecialchars($a['fornecedor']) ?></td>
              <td>R$ <?= number_format($a['custo'], 2, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot>
            <tr>
              <td colspan="6" style="text-align:right;font-weight:600;">Total estimado da reposição</td>
              <td style="font-weight:700;">R$ <?= number_format($custoRepos, 2, ',', '.') ?></td>
            </tr>
          </tfoot>
        </table>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- 2. Capital parado -->
  <div class="card" style="margin-bottom:24px;">
    <div class="card-header">
      <h3>2. Onde está o capital parado (maior valor em estoque)</h3>
    </div>
    <div class="card-body" style="padding:0;">
      <p class="rel-hint">Os 5 produtos que mais concentram dinheiro no depósito. Serve para revisar compras excessivas.</p>
      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th>Produto</th>
              <th>Qtd</th>
              <th>Preço unit.</th>
              <th>Valor parado</th>
              <th>Fornecedor de origem</th>
              <th>% do estoque</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $valorTotal = array_sum(array_map(fn($p) => $p['quantidade'] * $p['preco'], $produtosAtivos));
            foreach ($topValor as $p):
              $valor = $p['quantidade'] * $p['preco'];
              $pct = $valorTotal > 0 ? ($valor / $valorTotal) * 100 : 0;
            ?>
            <tr>
              <td><strong><?= htmlspecialchars($p['nome']) ?></strong></td>
              <td><?= (int)$p['quantidade'] ?></td>
              <td>R$ <?= number_format((float)$p['preco'], 2, ',', '.') ?></td>
              <td><strong>R$ <?= number_format($valor, 2, ',', '.') ?></strong></td>
              <td><?= htmlspecialchars($p['fornecedor'] ?? '—') ?></td>
              <td><?= number_format($pct, 1, ',', '.') ?>%</td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- 3. O que mais sai -->
  <div class="card" style="margin-bottom:24px;">
    <div class="card-header">
      <h3>3. Produtos que mais saem (demanda)</h3>
    </div>
    <div class="card-body" style="padding:0;">
      <p class="rel-hint">Com base nas saídas registradas. Ajuda a priorizar o que não pode faltar no depósito.</p>
      <?php if (count($maisSaidas) === 0): ?>
        <p style="padding:24px;color:var(--gray-500);text-align:center;">Sem saídas registradas no período.</p>
      <?php else: ?>
      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th>#</th>
              <th>Produto</th>
              <th>Qtd saída</th>
              <th>Orientação</th>
            </tr>
          </thead>
          <tbody>
            <?php $i = 1; foreach ($maisSaidas as $nome => $qtd): ?>
            <tr>
              <td><?= $i++ ?></td>
              <td><strong><?= htmlspecialchars($nome) ?></strong></td>
              <td><?= $qtd ?> un.</td>
              <td style="color:var(--gray-600);font-size:13px;">Manter estoque acompanhado — alta rotatividade</td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- 4. Fornecedores nas entradas -->
  <div class="card">
    <div class="card-header">
      <h3>4. Fornecedores mais usados nas entradas</h3>
    </div>
    <div class="card-body" style="padding:0;">
      <p class="rel-hint">Quem mais abasteceu o depósito no período. Útil para negociar prazo e preço.</p>
      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th>Fornecedor</th>
              <th>Qtd de entradas</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($fornCount) === 0): ?>
            <tr><td colspan="2" style="text-align:center;color:var(--gray-500);">Sem entradas no período.</td></tr>
            <?php else: ?>
              <?php foreach ($fornCount as $nome => $qtd): ?>
              <tr>
                <td><strong><?= htmlspecialchars($nome) ?></strong></td>
                <td><?= $qtd ?></td>
              </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>

<style>
  /* usa o mesmo .stats-grid / .stat-card do style.css (dashboard) */
  .stat-icon svg {
  width: 22px;
  height: 22px;
}
  .btn-acao {
    min-width: 120px;
    padding: 10px 18px !important;
    font-size: 14px !important;
    height: 40px;
  }
  .rel-hint {
    padding: 12px 20px 4px;
    font-size: 13px;
    color: var(--gray-500);
    margin: 0;
  }
  .card-header h3 { font-size: 14px; font-weight: 650; }
  tfoot td { background: #F9FAFB; padding: 12px 16px; border-top: 1px solid var(--gray-200); }
  @media (max-width:900px) {
    .stats-grid { grid-template-columns: repeat(2, 1fr); }
  }
  @media print {
    .sidebar, .topbar, .page-header button, .menu-toggle, .btn-logout { display: none !important; }
    .app-layout, .main-content, .content-area { margin: 0 !important; padding: 0 !important; width: 100% !important; }
    .stat-card { box-shadow: none; border: 1px solid #ddd; }
    .card { break-inside: avoid; }
  }
</style>

<?php include 'includes/footer.php'; ?>
