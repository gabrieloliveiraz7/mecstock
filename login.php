<?php
require_once 'includes/auth.php';

if (estaLogado()) {
    header('Location: dashboard.php');
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if (fazerLogin($email, $senha)) {
        header('Location: dashboard.php');
        exit;
    } else {
        $erro = 'E-mail ou senha incorretos. Verifique os dados e tente de novo.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — MecStock | Comercial EstoqueSimples</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="icon" href="assets/logo.png" type="image/png">
</head>
<body>
  <div class="login-page">
    <div class="login-wrapper">
      <div class="login-card">
        <div class="login-logo">
          <img src="assets/logo.png" alt="MecStock — Controle de estoque">
          <p class="slogan">Controle de estoque · Comercial EstoqueSimples</p>
        </div>

        <?php if ($erro): ?>
          <div class="alert alert-error" style="margin-bottom:16px;"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php" class="login-form">
          <div class="form-group">
            <label for="email">E-mail corporativo</label>
            <input type="email" id="email" name="email" placeholder="seuemail@estoquesimples.com.br" required autofocus autocomplete="username">
          </div>
          <div class="form-group">
            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" placeholder="••••••••" required autocomplete="current-password">
          </div>
          <button type="submit" class="btn btn-primary btn-block" style="margin-top:4px;">Entrar no sistema</button>
        </form>

        <div class="login-footer">
          <p>Uso da equipe da Comercial EstoqueSimples.</p>
        </div>
      </div>

      <div class="login-back">
        <a href="index.php">← Voltar para a página inicial</a>
      </div>
    </div>
  </div>
</body>
</html>
