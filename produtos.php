<?php
require_once 'includes/auth.php';
exigirLogin();

require_once 'includes/produtos_helper.php';

$titulo = 'Produtos';
$subtitulo = 'Cadastro e manutenção das peças do depósito';
$mensagem = '';
$tipoMsg = 'success';

// Inativar / Reativar
if (isset($_GET['acao']) && isset($_GET['codigo'])) {
    $codigo = $_GET['codigo'];
    $acao = $_GET['acao'];
    if ($acao === 'inativar' || $acao === 'reativar') {
        $novoEstado = alternarAtivoProduto($codigo);
        if ($novoEstado === false) {
            $mensagem = "Produto $codigo inativado com sucesso.";
        } elseif ($novoEstado === true) {
            $mensagem = "Produto $codigo reativado com sucesso.";
        }
    }
}

// Cadastrar novo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'cadastrar') {
    $codigoAuto = gerarProximoCodigo();
    adicionarProduto([
        'codigo' => $codigoAuto,
        'nome' => trim($_POST['nome'] ?? ''),
        'categoria' => trim($_POST['categoria'] ?? ''),
        'marca' => trim($_POST['marca'] ?? ''),
        'quantidade' => (int)($_POST['quantidade'] ?? 0),
        'minimo' => (int)($_POST['minimo'] ?? 0),
        'preco' => (float)($_POST['preco'] ?? 0),
        'fornecedor' => '',
        'localizacao' => trim($_POST['localizacao'] ?? ''),
    ]);
    $mensagem = "Produto cadastrado com sucesso! Código gerado: $codigoAuto";
}

$proximoCodigo = gerarProximoCodigo();
$locais = locaisEstoque();

$filtro = $_GET['filtro'] ?? 'ativos';
$categoriaFiltro = trim($_GET['categoria'] ?? '');
$statusFiltro = trim($_GET['status'] ?? '');
$busca = trim($_GET['q'] ?? '');

$lista = getProdutos($filtro !== 'inativos');
if ($filtro === 'inativos') {
    $lista = array_values(array_filter(getProdutos(false), fn($p) => ($p['ativo'] ?? true) === false));
}

$categorias = [];
foreach (getProdutos(false) as $pCat) {
    $c = trim($pCat['categoria'] ?? '');
    if ($c !== '') $categorias[$c] = true;
}
$categorias = array_keys($categorias);
sort($categorias);

if ($categoriaFiltro !== '') {
    $lista = array_values(array_filter($lista, fn($p) => ($p['categoria'] ?? '') === $categoriaFiltro));
}
if (in_array($statusFiltro, ['baixo', 'normal', 'esgotado'], true)) {
    $lista = array_values(array_filter($lista, fn($p) => ($p['status'] ?? '') === $statusFiltro));
}
if ($busca !== '') {
    $q = mb_strtolower($busca);
    $lista = array_values(array_filter($lista, function($p) use ($q) {
        $txt = mb_strtolower(($p['codigo'] ?? '') . ' ' . ($p['nome'] ?? '') . ' ' . ($p['marca'] ?? '') . ' ' . ($p['categoria'] ?? ''));
        return strpos($txt, $q) !== false;
    }));
}

function qsProdutos($extra = []) {
    $base = [
        'filtro' => $_GET['filtro'] ?? 'ativos',
        'categoria' => $_GET['categoria'] ?? '',
        'status' => $_GET['status'] ?? '',
        'q' => $_GET['q'] ?? '',
    ];
    $base = array_merge($base, $extra);
    $base = array_filter($base, fn($v) => $v !== '' && $v !== null);
    return 'produtos.php' . ($base ? ('?' . http_build_query($base)) : '');
}
?>
<?php include 'includes/header.php'; ?>

<?php if ($mensagem): ?>
  <div class="alert alert-<?= $tipoMsg === 'error' ? 'error' : 'success' ?>" data-toast="1" style="margin-bottom:20px;"><?= htmlspecialchars($mensagem) ?></div>
<?php endif; ?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
  <div style="display:flex;gap:8px;">
    <a href="<?= qsProdutos(['filtro' => 'ativos']) ?>" class="btn <?= $filtro === 'ativos' ? 'btn-primary' : 'btn-outline' ?>" style="padding:8px 14px;font-size:13px;">Ativos</a>
    <a href="<?= qsProdutos(['filtro' => 'inativos']) ?>" class="btn <?= $filtro === 'inativos' ? 'btn-primary' : 'btn-outline' ?>" style="padding:8px 14px;font-size:13px;">Inativos</a>
  </div>
</div>

<div class="card" style="margin-bottom:24px;">
  <div class="card-header"><h3>Cadastrar novo produto</h3></div>
  <div class="card-body">
    <form method="POST" action="produtos.php" style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
      <input type="hidden" name="acao" value="cadastrar">
      <div class="form-group">
        <label>Código <small style="font-weight:500;color:var(--gray-500);">(gerado automaticamente)</small></label>
        <input type="text" value="<?= htmlspecialchars($proximoCodigo) ?>" disabled style="background:#F3F4F6;color:var(--gray-700);font-weight:700;">
      </div>
      <div class="form-group">
        <label>Nome</label>
        <input type="text" name="nome" required placeholder="Nome do produto">
      </div>
      <div class="form-group">
        <label>Categoria</label>
        <select name="categoria" required>
          <option value="">Selecione...</option>
          <option value="Lubrificantes">Lubrificantes</option>
          <option value="Filtros">Filtros</option>
          <option value="Freios">Freios</option>
          <option value="Motor">Motor</option>
          <option value="Elétrica">Elétrica</option>
          <option value="Suspensão">Suspensão</option>
          <option value="Outros">Outros</option>
        </select>
      </div>
      <div class="form-group">
        <label>Marca</label>
        <input type="text" name="marca" placeholder="Ex: Bosch">
      </div>
      <div class="form-group">
        <label>Quantidade inicial</label>
        <input type="number" name="quantidade" min="0" value="0">
      </div>
      <div class="form-group">
        <label>Estoque mínimo</label>
        <input type="number" name="minimo" min="0" value="5">
      </div>
      <div class="form-group">
        <label>Preço (R$)</label>
        <input type="number" name="preco" step="0.01" min="0" placeholder="0.00">
      </div>
      <div class="form-group">
        <label>Localização</label>
        <select name="localizacao" required>
          <option value="">Selecione o local...</option>
          <?php foreach ($locais as $loc): ?>
            <option value="<?= htmlspecialchars($loc) ?>"><?= htmlspecialchars($loc) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div style="grid-column:1/-1;">
        <button type="submit" class="btn btn-primary">Cadastrar produto</button>
      </div>
    </form>
  </div>
</div>

<form method="GET" action="produtos.php" class="filters-bar no-print">
  <input type="hidden" name="filtro" value="<?= htmlspecialchars($filtro) ?>">
  <div class="form-group" style="flex:1;min-width:200px;">
    <label>Buscar</label>
    <input type="text" name="q" value="<?= htmlspecialchars($busca) ?>" placeholder="Nome, código, marca...">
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
    <label>Status estoque</label>
    <select name="status">
      <option value="">Todos</option>
      <option value="normal" <?= $statusFiltro === 'normal' ? 'selected' : '' ?>>Normal</option>
      <option value="baixo" <?= $statusFiltro === 'baixo' ? 'selected' : '' ?>>Baixo</option>
      <option value="esgotado" <?= $statusFiltro === 'esgotado' ? 'selected' : '' ?>>Esgotado</option>
    </select>
  </div>
  <button type="submit" class="btn btn-primary" style="height:38px;">Filtrar</button>
  <a href="produtos.php?filtro=<?= urlencode($filtro) ?>" class="btn btn-outline" style="height:38px;display:inline-flex;align-items:center;">Limpar</a>
</form>

<div class="card">
  <div class="card-header">
    <h3><?= $filtro === 'inativos' ? 'Produtos inativos' : 'Produtos ativos' ?> <small style="font-weight:500;color:var(--gray-500);">(<?= count($lista) ?>)</small></h3>

  </div>
  <div class="card-body" style="padding:0;">
    <?php if (count($lista) === 0): ?>
      <div class="empty-state-box">
        <strong>Nenhum produto encontrado</strong>
        <p>Ajuste os filtros ou cadastre um novo item no formulário acima.</p>
        <a href="produtos.php" class="btn btn-outline">Limpar filtros</a>
      </div>
    <?php else: ?>
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th>Código</th>
            <th>Nome</th>
            <th>Categoria</th>
            <th>Qtd</th>
            <th>Mínimo</th>
            <th>Preço</th>
            <th>Status</th>
            <th style="width:140px;">Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($lista as $p): ?>
          <tr>
            <td><code><?= htmlspecialchars($p['codigo']) ?></code></td>
            <td>
              <strong><?= htmlspecialchars($p['nome']) ?></strong><br>
              <small class="text-muted"><?= htmlspecialchars($p['marca'] ?? '') ?></small>
            </td>
            <td><?= htmlspecialchars($p['categoria']) ?></td>
            <td><?= $p['quantidade'] ?></td>
            <td><?= $p['minimo'] ?></td>
            <td>R$ <?= number_format($p['preco'], 2, ',', '.') ?></td>
            <td>
              <?php if (($p['ativo'] ?? true) === false): ?>
                <span class="badge" style="background:#F3F4F6;color:#6B7280;">Inativo</span>
              <?php elseif ($p['status'] === 'esgotado'): ?>
                <span class="badge badge-danger">Esgotado</span>
              <?php elseif ($p['status'] === 'baixo'): ?>
                <span class="badge badge-warning">Baixo</span>
              <?php else: ?>
                <span class="badge badge-success">Normal</span>
              <?php endif; ?>
            </td>
            <td>
              <div style="display:flex;gap:6px;flex-wrap:wrap;">
                <a href="editar-produto.php?codigo=<?= urlencode($p['codigo']) ?>" class="btn btn-outline" style="padding:5px 10px;font-size:12px;">Editar</a>
                <?php if (($p['ativo'] ?? true) === true): ?>
                  <a href="produtos.php?acao=inativar&codigo=<?= urlencode($p['codigo']) ?>&filtro=<?= $filtro ?>"
                     class="btn btn-outline"
                     style="padding:5px 10px;font-size:12px;color:#B91C1C;border-color:#FECACA;"
                     onclick="return confirm('Inativar este produto?')">Inativar</a>
                <?php else: ?>
                  <a href="produtos.php?acao=reativar&codigo=<?= urlencode($p['codigo']) ?>&filtro=inativos"
                     class="btn btn-outline"
                     style="padding:5px 10px;font-size:12px;color:#047857;border-color:#A7F3D0;">Reativar</a>
                <?php endif; ?>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>
</div>

<style>
  .form-group label { display:block; font-size:13px; font-weight:600; margin-bottom:6px; color:var(--gray-700); }
  .form-group input,
  .form-group select {
    width:100%; padding:10px 12px; border:1.5px solid var(--gray-300); border-radius:8px; font-size:14px;
  }
  code { background:var(--gray-100); padding:2px 6px; border-radius:4px; font-size:13px; }
  @media (max-width:700px) {
    form[style] { grid-template-columns: 1fr !important; }
  }
</style>

<?php include 'includes/footer.php'; ?>
