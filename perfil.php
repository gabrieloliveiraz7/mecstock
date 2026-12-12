<?php
require_once 'includes/auth.php';
exigirLogin();
require_once 'includes/usuarios_helper.php';

$usuario = usuarioLogado();
$titulo = 'Meu perfil';
$subtitulo = 'Sua conta no MecStock';
$msg = '';
$tipoMsg = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'senha') {
    $atual = $_POST['senha_atual'] ?? '';
    $nova = $_POST['senha_nova'] ?? '';
    $conf = $_POST['senha_conf'] ?? '';

    if ($nova !== $conf) {
        $msg = 'A confirmação da nova senha não confere.';
        $tipoMsg = 'error';
    } elseif (strlen($nova) < 4) {
        $msg = 'A nova senha deve ter pelo menos 4 caracteres.';
        $tipoMsg = 'error';
    } else {
        $check = autenticarUsuario($usuario['email'], $atual);
        if (!$check) {
            $msg = 'Senha atual incorreta.';
            $tipoMsg = 'error';
        } else {
            if (atualizarSenhaUsuario((int)$usuario['id'], $nova)) {
                $msg = 'Senha alterada com sucesso.';
            } else {
                $msg = 'Não foi possível alterar a senha.';
                $tipoMsg = 'error';
            }
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<?php if ($msg): ?>
  <div class="alert alert-<?= $tipoMsg === 'error' ? 'error' : 'success' ?>" data-toast="1" style="margin-bottom:20px;">
    <?= htmlspecialchars($msg) ?>
  </div>
<?php endif; ?>

<div class="card" style="max-width:560px;margin-bottom:20px;">
  <div class="card-header"><h3>Dados do usuário</h3></div>
  <div class="card-body">
    <div class="form-group">
      <label>Nome</label>
      <input type="text" value="<?= htmlspecialchars($usuario['nome'] ?? '') ?>" disabled>
    </div>
    <div class="form-group">
      <label>E-mail</label>
      <input type="text" value="<?= htmlspecialchars($usuario['email'] ?? '') ?>" disabled>
    </div>
    <div class="form-group">
      <label>Cargo</label>
      <input type="text" value="<?= htmlspecialchars($usuario['cargo'] ?? '') ?>" disabled>
    </div>
  </div>
</div>

<div class="card" style="max-width:560px;">
  <div class="card-header"><h3>Alterar senha</h3></div>
  <div class="card-body">
    <form method="POST" action="perfil.php">
      <input type="hidden" name="acao" value="senha">
      <div class="form-group">
        <label>Senha atual</label>
        <input type="password" name="senha_atual" required autocomplete="current-password">
      </div>
      <div class="form-group">
        <label>Nova senha</label>
        <input type="password" name="senha_nova" required minlength="4" autocomplete="new-password">
      </div>
      <div class="form-group">
        <label>Confirmar nova senha</label>
        <input type="password" name="senha_conf" required minlength="4" autocomplete="new-password">
      </div>
      <button type="submit" class="btn btn-primary">Salvar nova senha</button>
    </form>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
