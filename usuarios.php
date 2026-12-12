<?php
require_once 'includes/auth.php';
exigirLogin();
exigirCargo('Proprietário');
require_once 'includes/usuarios_helper.php';

$titulo = 'Usuários';
$subtitulo = 'Quem pode usar o MecStock';
$mensagem = '';
$tipoMsg = 'success';
$editando = null;

// Carregar usuário para edição
if (isset($_GET['editar'])) {
    $editando = getUsuarioPorId((int)$_GET['editar']);
    if (!$editando || empty($editando['ativo'])) {
        $editando = null;
        $mensagem = 'Usuário não encontrado.';
        $tipoMsg = 'error';
    }
}

// Remover
if (isset($_GET['remover'])) {
    $ok = removerUsuario((int)$_GET['remover']);
    if ($ok) {
        $mensagem = 'Usuário removido com sucesso.';
    } else {
        $mensagem = 'Não foi possível remover: você não pode remover a si mesmo ou o último usuário.';
        $tipoMsg = 'error';
    }
}

// Cadastrar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'cadastrar') {
    $ok = adicionarUsuario([
        'nome' => trim($_POST['nome'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'senha' => trim($_POST['senha'] ?? ''),
        'cargo' => trim($_POST['cargo'] ?? 'Estoquista'),
    ]);
    if ($ok) {
        $mensagem = 'Usuário cadastrado com sucesso.';
    } else {
        $mensagem = 'Não foi possível cadastrar: e-mail já existe ou dados inválidos.';
        $tipoMsg = 'error';
    }
}

// Atualizar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'editar') {
    $id = (int)($_POST['id'] ?? 0);
    $ok = atualizarUsuario($id, [
        'nome' => trim($_POST['nome'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'cargo' => trim($_POST['cargo'] ?? 'Estoquista'),
        'senha' => trim($_POST['senha'] ?? ''),
    ]);
    if ($ok) {
        $mensagem = 'Usuário atualizado com sucesso.';
        $editando = null;
        // Atualiza sessão se for o próprio usuário
        if (isset($_SESSION['usuario_id']) && (int)$_SESSION['usuario_id'] === $id) {
            $atualizado = getUsuarioPorId($id);
            if ($atualizado) {
                $_SESSION['usuario_nome'] = $atualizado['nome'];
                $_SESSION['usuario_email'] = $atualizado['email'];
                $_SESSION['usuario_cargo'] = $atualizado['cargo'];
            }
        }
    } else {
        $mensagem = 'Não foi possível atualizar: e-mail já existe, senha inválida ou dados incompletos.';
        $tipoMsg = 'error';
        $editando = getUsuarioPorId($id) ?: null;
    }
}

$lista = getUsuarios();
$usuarioAtual = usuarioLogado();
?>
<?php include 'includes/header.php'; ?>

<?php if ($mensagem): ?>
  <div class="alert <?= $tipoMsg === 'error' ? 'alert-error' : 'alert-success' ?>" data-toast="1" style="margin-bottom:20px;">
    <?= htmlspecialchars($mensagem) ?>
  </div>
<?php endif; ?>

<?php if ($editando): ?>
<div class="card" style="margin-bottom:24px;border-color:#BFDBFE;">
  <div class="card-header" style="background:#EFF6FF;">
    <h3>Editar usuário</h3>
    <a href="usuarios.php" class="btn btn-outline" style="padding:5px 12px;font-size:12px;">Cancelar</a>
  </div>
  <div class="card-body">
    <form method="POST" action="usuarios.php" style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
      <input type="hidden" name="acao" value="editar">
      <input type="hidden" name="id" value="<?= (int)$editando['id'] ?>">
      <div class="form-group">
        <label>Nome completo</label>
        <input type="text" name="nome" required value="<?= htmlspecialchars($editando['nome']) ?>">
      </div>
      <div class="form-group">
        <label>E-mail</label>
        <input type="email" name="email" required value="<?= htmlspecialchars($editando['email']) ?>">
      </div>
      <div class="form-group">
        <label>Nova senha <small style="font-weight:400;color:var(--gray-500);">(deixe em branco para manter)</small></label>
        <input type="password" name="senha" minlength="4" placeholder="Mínimo 4 caracteres" autocomplete="new-password">
      </div>
      <div class="form-group">
        <label>Cargo</label>
        <select name="cargo" required>
          <option value="Estoquista" <?= $editando['cargo'] === 'Estoquista' ? 'selected' : '' ?>>Estoquista</option>
          <option value="Gerente de Estoque" <?= $editando['cargo'] === 'Gerente de Estoque' ? 'selected' : '' ?>>Gerente de Estoque</option>
          <option value="Proprietário" <?= $editando['cargo'] === 'Proprietário' ? 'selected' : '' ?>>Proprietário</option>
        </select>
      </div>
      <div style="grid-column:1/-1;">
        <button type="submit" class="btn btn-primary">Salvar alterações</button>
        <a href="usuarios.php" class="btn btn-outline" style="margin-left:8px;">Cancelar</a>
      </div>
    </form>
  </div>
</div>
<?php else: ?>
<div class="card" style="margin-bottom:24px;">
  <div class="card-header"><h3>Cadastrar novo usuário</h3></div>
  <div class="card-body">
    <form method="POST" action="usuarios.php" style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
      <input type="hidden" name="acao" value="cadastrar">
      <div class="form-group">
        <label>Nome completo</label>
        <input type="text" name="nome" required placeholder="Ex: João Silva">
      </div>
      <div class="form-group">
        <label>E-mail</label>
        <input type="email" name="email" required placeholder="joao@estoquesimples.com.br">
      </div>
      <div class="form-group">
        <label>Senha</label>
        <input type="password" name="senha" required minlength="4" placeholder="Mínimo 4 caracteres" autocomplete="new-password">
      </div>
      <div class="form-group">
        <label>Cargo</label>
        <select name="cargo" required>
          <option value="Estoquista">Estoquista</option>
          <option value="Gerente de Estoque">Gerente de Estoque</option>
          <option value="Proprietário">Proprietário</option>
        </select>
      </div>
      <div style="grid-column:1/-1;">
        <button type="submit" class="btn btn-primary">Cadastrar usuário</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<div class="card">
  <div class="card-header"><h3>Usuários do sistema</h3></div>
  <div class="card-body" style="padding:0;">
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th>Nome</th>
            <th>E-mail</th>
            <th>Cargo</th>
            <th style="width:160px;">Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($lista as $u): ?>
          <tr>
            <td>
              <strong><?= htmlspecialchars($u['nome']) ?></strong>
              <?php if ((int)$u['id'] === (int)($usuarioAtual['id'] ?? 0)): ?>
                <span class="badge" style="background:rgba(23,105,255,0.12);color:#1769FF;margin-left:6px;">Você</span>
              <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= htmlspecialchars($u['cargo']) ?></td>
            <td style="display:flex;gap:6px;flex-wrap:wrap;">
              <a href="usuarios.php?editar=<?= (int)$u['id'] ?>"
                 class="btn btn-sm btn-outline"
                 style="padding:5px 10px;font-size:12px;">
                Editar
              </a>
              <?php if ((int)$u['id'] !== (int)($usuarioAtual['id'] ?? 0)): ?>
                <a href="usuarios.php?remover=<?= (int)$u['id'] ?>"
                   class="btn btn-sm btn-outline"
                   style="padding:5px 10px;font-size:12px;color:#DC2626;border-color:#FECACA;"
                   onclick="return confirm('Remover este usuário?')">
                  Remover
                </a>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<style>
  .form-group { margin-bottom: 4px; }
  .form-group label { display:block; font-size:13px; font-weight:600; margin-bottom:6px; color:var(--gray-700); }
  .form-group input,
  .form-group select {
    width:100%; padding:10px 12px; border:1.5px solid var(--gray-300); border-radius:8px; font-size:14px; background:#fff;
  }
  .alert-error {
    background:#FEF2F2; color:#B91C1C; border:1px solid #FECACA;
    padding:12px 14px; border-radius:8px; font-size:13px;
  }
  .alert-success {
    background:#ECFDF5; color:#047857; border:1px solid #A7F3D0;
    padding:12px 14px; border-radius:8px; font-size:13px;
  }
  @media (max-width:700px) {
    form[style*="grid-template-columns"] { grid-template-columns: 1fr !important; }
  }
</style>

<?php include 'includes/footer.php'; ?>
