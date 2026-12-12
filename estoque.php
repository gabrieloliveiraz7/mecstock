<?php
require_once 'includes/auth.php';
exigirLogin();
require_once 'includes/produtos_helper.php';
require_once 'includes/fornecedores_helper.php';

$produtos = getProdutos(true);
$fornecedores = getFornecedores(true);
$historico = getMovimentacoes(15);

$titulo = 'Estoque';
$subtitulo = 'Entrada, saída e posição das peças';
$msg = '';
$msgTipo = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo = $_POST['tipo'] ?? '';
    $codigo = $_POST['produto'] ?? '';
    $qtd = (int)($_POST['quantidade'] ?? 0);
    $obs = trim($_POST['obs'] ?? '');
    $motivo = trim($_POST['motivo'] ?? '');
    $fornecedorId = (int)($_POST['fornecedor_id'] ?? 0);

    if ($codigo && $qtd > 0 && in_array($tipo, ['entrada', 'saida'], true)) {
        $resultado = registrarMovimentacao($tipo, $codigo, $qtd, [
            'obs' => $obs,
            'motivo' => $tipo === 'saida'
                ? ($motivo !== '' ? $motivo : 'Movimentação manual')
                : 'Reposição de estoque',
            'fornecedor_id' => $fornecedorId ?: null,
        ]);
        $msg = $resultado['msg'];
        $msgTipo = !empty($resultado['ok']) ? 'success' : 'error';
        $produtos = getProdutos(true);
        $historico = getMovimentacoes(15);
    }
}

$categoriaFiltro = trim($_GET['categoria'] ?? '');
$statusFiltro = trim($_GET['status'] ?? '');
$busca = trim($_GET['q'] ?? '');

$categorias = [];
foreach ($produtos as $pCat) {
    $c = trim($pCat['categoria'] ?? '');
    if ($c !== '') $categorias[$c] = true;
}
$categorias = array_keys($categorias);
sort($categorias);

$lista = $produtos;
if ($categoriaFiltro !== '') {
    $lista = array_values(array_filter($lista, fn($p) => ($p['categoria'] ?? '') === $categoriaFiltro));
}
if (in_array($statusFiltro, ['baixo', 'normal', 'esgotado'], true)) {
    $lista = array_values(array_filter($lista, fn($p) => ($p['status'] ?? '') === $statusFiltro));
}
if ($busca !== '') {
    $q = mb_strtolower($busca);
    $lista = array_values(array_filter($lista, function ($p) use ($q) {
        $txt = mb_strtolower(($p['codigo'] ?? '') . ' ' . ($p['nome'] ?? '') . ' ' . ($p['marca'] ?? '') . ' ' . ($p['categoria'] ?? ''));
        return strpos($txt, $q) !== false;
    }));
}
?>
<?php include 'includes/header.php'; ?>

<?php if ($msg): ?>
  <div class="alert alert-<?= $msgTipo === 'error' ? 'error' : 'success' ?>" data-toast="1" style="margin-bottom:20px;">
    <?= htmlspecialchars($msg) ?>
  </div>
<?php endif; ?>

<div class="page-header" style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;">
  <div>
    <h2>Estoque atual</h2>
    <p>Consulte quantidades e registre entrada ou baixa de peça.</p>
  </div>
  <div class="estoque-actions no-print">
    <button type="button" class="btn btn-primary btn-acao" onclick="abrirModal('entrada')">+ Entrada</button>
    <button type="button" class="btn btn-outline btn-acao" onclick="abrirModal('saida')">− Saída</button>
  </div>
</div>

<form method="GET" action="estoque.php" class="filters-bar no-print">
  <div class="form-group" style="flex:1;min-width:200px;">
    <label>Buscar</label>
    <input type="text" name="q" value="<?= htmlspecialchars($busca) ?>" placeholder="Nome, código, marca ou categoria">
  </div>
  <div class="form-group">
    <label>Categoria</label>
    <select name="categoria">
      <option value="">Todas</option>
      <?php foreach ($categorias as $cat): ?>
        <option value="<?= htmlspecialchars($cat) ?>" <?= $categoriaFiltro === $cat ? 'selected' : '' ?>><?= htmlspecialchars($cat) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="form-group">
    <label>Status</label>
    <select name="status">
      <option value="">Todos</option>
      <option value="normal" <?= $statusFiltro === 'normal' ? 'selected' : '' ?>>Normal</option>
      <option value="baixo" <?= $statusFiltro === 'baixo' ? 'selected' : '' ?>>Baixo</option>
      <option value="esgotado" <?= $statusFiltro === 'esgotado' ? 'selected' : '' ?>>Esgotado</option>
    </select>
  </div>
  <button type="submit" class="btn btn-primary" style="height:38px;">Filtrar</button>
  <a href="estoque.php" class="btn btn-outline" style="height:38px;display:inline-flex;align-items:center;">Limpar</a>
</form>

<div class="card">
  <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
    <h3 style="margin:0;font-size:15px;">Itens no depósito <small style="font-weight:500;color:var(--gray-500);">(<?= count($lista) ?>)</small></h3>
  </div>
  <div class="card-body" style="padding:0;">
    <div class="table-responsive">
      <table class="table" id="tabelaEstoque">
        <thead>
          <tr>
            <th>Código</th>
            <th>Produto</th>
            <th>Categoria</th>
            <th>Qtd</th>
            <th>Mínimo</th>
            <th>Localização</th>
            <th>Status</th>
            <th>Preço</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($lista) === 0): ?>
            <tr>
              <td colspan="8">
                <div class="empty-state-box">
                  <strong>Nenhum item encontrado</strong>
                  <p>Tente outros filtros ou registre uma entrada de estoque.</p>
                  <button type="button" class="btn btn-primary" onclick="abrirModal('entrada')">+ Entrada</button>
                </div>
              </td>
            </tr>
          <?php endif; ?>
          <?php foreach ($lista as $p): ?>
          <tr>
            <td><code><?= htmlspecialchars($p['codigo']) ?></code></td>
            <td>
              <strong><?= htmlspecialchars($p['nome']) ?></strong><br>
              <small class="text-muted"><?= htmlspecialchars($p['marca'] ?? '') ?></small>
            </td>
            <td><?= htmlspecialchars($p['categoria']) ?></td>
            <td><strong><?= (int)$p['quantidade'] ?></strong></td>
            <td><?= (int)$p['minimo'] ?></td>
            <td><?= htmlspecialchars($p['localizacao'] ?? '') ?></td>
            <td>
              <?php if ($p['status'] === 'esgotado'): ?>
                <span class="badge badge-danger">Esgotado</span>
              <?php elseif ($p['status'] === 'baixo'): ?>
                <span class="badge badge-warning">Baixo</span>
              <?php else: ?>
                <span class="badge badge-success">Normal</span>
              <?php endif; ?>
            </td>
            <td>R$ <?= number_format($p['preco'], 2, ',', '.') ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="card" style="margin-top:24px;">
  <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
    <h3 style="margin:0;">Histórico recente de movimentações</h3>
    <a href="relatorios.php" class="btn btn-outline no-print" style="padding:6px 12px;font-size:12px;">Ver relatórios</a>
  </div>
  <div class="card-body" style="padding:0;">
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th>Data</th>
            <th>Tipo</th>
            <th>Produto</th>
            <th>Qtd</th>
            <th>Motivo / Obs</th>
            <th>Usuário</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($historico)): ?>
            <tr>
              <td colspan="6">
                <div class="empty-state-box">
                  <strong>Nenhuma movimentação registrada</strong>
                  <p>As entradas e saídas aparecerão aqui automaticamente.</p>
                </div>
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($historico as $h): ?>
              <tr>
                <td><?= htmlspecialchars($h['data']) ?></td>
                <td>
                  <?php if ($h['tipo'] === 'entrada'): ?>
                    <span class="badge badge-success">Entrada</span>
                  <?php else: ?>
                    <span class="badge badge-warning">Saída</span>
                  <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($h['produto']) ?></td>
                <td><strong><?= (int)$h['quantidade'] ?></strong></td>
                <td><?= htmlspecialchars(trim(($h['motivo'] ?? '') . (empty($h['obs']) ? '' : ' — ' . $h['obs']))) ?></td>
                <td><?= htmlspecialchars($h['usuario'] ?: '—') ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div id="modalMov" class="modal-overlay" hidden>
  <div class="modal-box">
    <div class="modal-header">
      <h3 id="modalTitulo">Registrar movimentação</h3>
      <button type="button" class="modal-close" onclick="fecharModal()" aria-label="Fechar">×</button>
    </div>
    <form method="POST" action="estoque.php" class="modal-body">
      <input type="hidden" name="tipo" id="modalTipo" value="entrada">

      <div class="form-group">
        <label for="produto">Produto</label>
        <select id="produto" name="produto" required>
          <option value="">Selecione...</option>
          <?php foreach ($produtos as $p): ?>
            <option value="<?= htmlspecialchars($p['codigo']) ?>">
              <?= htmlspecialchars($p['codigo'] . ' — ' . $p['nome'] . ' (qtd: ' . $p['quantidade'] . ')') ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label for="quantidade">Quantidade</label>
        <input type="number" id="quantidade" name="quantidade" min="1" required placeholder="Ex: 5">
      </div>

      <div class="form-group" id="grupoFornecedor">
        <label for="fornecedor_id">Fornecedor</label>
        <select id="fornecedor_id" name="fornecedor_id">
          <option value="">Selecione...</option>
          <?php foreach ($fornecedores as $f): ?>
            <option value="<?= (int)$f['id'] ?>"><?= htmlspecialchars($f['empresa']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group" id="grupoMotivo" hidden>
        <label for="motivo">Motivo</label>
        <select id="motivo" name="motivo">
          <option value="Utilização em veículo">Utilização em veículo</option>
          <option value="Venda">Venda</option>
          <option value="Ajuste de inventário">Ajuste de inventário</option>
          <option value="Outro">Outro</option>
        </select>
      </div>

      <div class="form-group">
        <label for="obs">Observação (opcional)</label>
        <textarea id="obs" name="obs" rows="2" placeholder="Ex: Nota fiscal 1234"></textarea>
      </div>

      <div class="modal-actions">
        <button type="submit" class="btn btn-primary btn-acao" id="btnSalvar">Confirmar</button>
        <button type="button" class="btn btn-outline btn-acao" onclick="fecharModal()">Cancelar</button>
      </div>
    </form>
  </div>
</div>

<script>
function abrirModal(tipo) {
  const modal = document.getElementById('modalMov');
  const titulo = document.getElementById('modalTitulo');
  const tipoInput = document.getElementById('modalTipo');
  const grupoForn = document.getElementById('grupoFornecedor');
  const grupoMotivo = document.getElementById('grupoMotivo');
  const btn = document.getElementById('btnSalvar');

  tipoInput.value = tipo;
  if (tipo === 'entrada') {
    titulo.textContent = '+ Registrar entrada';
    grupoForn.hidden = false;
    grupoMotivo.hidden = true;
    btn.textContent = 'Confirmar entrada';
  } else {
    titulo.textContent = '− Registrar saída';
    grupoForn.hidden = true;
    grupoMotivo.hidden = false;
    btn.textContent = 'Confirmar saída';
  }
  modal.hidden = false;
  document.body.style.overflow = 'hidden';
}

function fecharModal() {
  document.getElementById('modalMov').hidden = true;
  document.body.style.overflow = '';
}

document.getElementById('modalMov').addEventListener('click', function(e) {
  if (e.target === this) fecharModal();
});
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') fecharModal();
});
</script>

<style>
  .estoque-actions { display: flex; gap: 10px; }
  .btn-acao {
    min-width: 130px;
    padding: 10px 18px !important;
    font-size: 14px !important;
    height: 40px;
    box-sizing: border-box;
  }
  code { background: var(--gray-100); padding: 2px 6px; border-radius: 4px; font-size: 13px; }
  .modal-overlay {
    position: fixed; inset: 0; background: rgba(15, 23, 42, 0.55);
    display: flex; align-items: center; justify-content: center;
    z-index: 1000; padding: 20px;
  }
  .modal-overlay[hidden] { display: none !important; }
  .modal-box {
    background: #fff; border-radius: 14px; width: 100%; max-width: 440px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.2); overflow: hidden;
  }
  .modal-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 16px 20px; border-bottom: 1px solid var(--gray-200);
  }
  .modal-header h3 { font-size: 16px; font-weight: 700; margin: 0; }
  .modal-close {
    border: none; background: transparent; font-size: 24px; line-height: 1;
    color: var(--gray-500); cursor: pointer; padding: 0 4px;
  }
  .modal-body { padding: 20px; }
  .modal-body .form-group { margin-bottom: 14px; }
  .modal-body label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: var(--gray-700); }
  .modal-body input, .modal-body select, .modal-body textarea {
    width: 100%; padding: 10px 12px; border: 1.5px solid var(--gray-300);
    border-radius: 8px; font-size: 14px;
  }
  .modal-actions { display: flex; gap: 10px; margin-top: 8px; }
</style>

<?php include 'includes/footer.php'; ?>
