<?php
require_once 'includes/auth.php';
exigirLogin();
require_once 'config/database.php';

$titulo = 'Contato';
$subtitulo = 'Dúvidas e suporte do MecStock';
$enviado = false;
$erro = '';

$assuntosLabels = [
    'duvida' => 'Dúvida sobre o sistema',
    'problema' => 'Problema técnico',
    'sugestao' => 'Sugestão de melhoria',
    'acesso' => 'Solicitação de acesso',
    'outro' => 'Outro',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $assunto = trim($_POST['assunto'] ?? '');
    $mensagem = trim($_POST['mensagem'] ?? '');

    if ($assunto === '' || $mensagem === '') {
        $erro = 'Preencha o assunto e a mensagem.';
    } elseif (!isset($assuntosLabels[$assunto])) {
        $erro = 'Assunto inválido.';
    } elseif (mb_strlen($mensagem) < 10) {
        $erro = 'A mensagem precisa ter pelo menos 10 caracteres.';
    } else {
        try {
            $db = getDB();
            $stmt = $db->prepare(
                "INSERT INTO mensagens_contato (usuario_id, assunto, mensagem)
                 VALUES (?, ?, ?)"
            );
            $usuarioId = $_SESSION['usuario_id'] ?? null;
            $ok = $stmt->execute([
                $usuarioId ? (int)$usuarioId : null,
                $assuntosLabels[$assunto],
                $mensagem,
            ]);
            if ($ok) {
                $enviado = true;
            } else {
                $erro = 'Não foi possível registrar a mensagem. Tente novamente.';
            }
        } catch (Throwable $e) {
            $erro = 'Não foi possível registrar a mensagem. Verifique se a tabela mensagens_contato existe no banco.';
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="page-header">
  <h2>Contato</h2>
  <p>Fale com a equipe da Comercial EstoqueSimples sobre o uso do estoque.</p>
</div>

<?php if ($enviado): ?>
  <div class="alert alert-success" style="margin-bottom: 24px;">
    Mensagem registrada com sucesso. A equipe da Comercial EstoqueSimples responde em horário comercial.
  </div>
<?php elseif ($erro): ?>
  <div class="alert alert-error" style="margin-bottom: 24px;">
    <?= htmlspecialchars($erro) ?>
  </div>
<?php endif; ?>

<!-- Canais de contato -->
<div class="contact-channels" style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px;">
  <a href="https://wa.me/5512999999999" target="_blank" rel="noopener" class="channel-card whatsapp">
    <div class="channel-icon">
      <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.435 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
    </div>
    <div>
      <strong>WhatsApp</strong>
      <span>(12) 99999-9999</span>
    </div>
  </a>

  <a href="mailto:contato@estoquesimples.com.br" class="channel-card email">
    <div class="channel-icon">
      <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
    </div>
    <div>
      <strong>E-mail</strong>
      <span>contato@estoquesimples.com.br</span>
    </div>
  </a>
</div>

<div class="grid-2">
  <div class="card">
    <div class="card-header">
      <h3>Enviar mensagem</h3>
    </div>
    <div class="card-body">
      <?php if (!$enviado): ?>
      <form method="POST" action="contato.php">
        <div class="form-group">
          <label for="assunto">Assunto</label>
          <select id="assunto" name="assunto" required>
            <option value="">Selecione...</option>
            <option value="duvida" <?= ($_POST['assunto'] ?? '') === 'duvida' ? 'selected' : '' ?>>Dúvida sobre o sistema</option>
            <option value="problema" <?= ($_POST['assunto'] ?? '') === 'problema' ? 'selected' : '' ?>>Problema técnico</option>
            <option value="sugestao" <?= ($_POST['assunto'] ?? '') === 'sugestao' ? 'selected' : '' ?>>Sugestão de melhoria</option>
            <option value="acesso" <?= ($_POST['assunto'] ?? '') === 'acesso' ? 'selected' : '' ?>>Solicitação de acesso</option>
            <option value="outro" <?= ($_POST['assunto'] ?? '') === 'outro' ? 'selected' : '' ?>>Outro</option>
          </select>
        </div>
        <div class="form-group">
          <label for="mensagem">Mensagem</label>
          <textarea id="mensagem" name="mensagem" rows="5" placeholder="Descreva sua solicitação..." required><?= htmlspecialchars($_POST['mensagem'] ?? '') ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Enviar mensagem</button>
      </form>
      <?php else: ?>
        <p style="color:var(--gray-600);font-size:14px;margin:0;">
          Sua mensagem foi salva no sistema. Se precisar, envie outra mensagem abaixo.
        </p>
        <p style="margin-top:16px;">
          <a href="contato.php" class="btn btn-outline">Nova mensagem</a>
        </p>
      <?php endif; ?>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <h3>Informações da empresa</h3>
    </div>
    <div class="card-body">
      <div class="info-list">
        <div class="info-item">
          <strong>Empresa</strong>
          <span>Comercial EstoqueSimples</span>
        </div>
        <div class="info-item">
          <strong>Proprietário</strong>
          <span>Marcos Vinícius Teixeira</span>
        </div>
        <div class="info-item">
          <strong>WhatsApp</strong>
          <span>(12) 99999-9999</span>
        </div>
        <div class="info-item">
          <strong>E-mail</strong>
          <span>contato@estoquesimples.com.br</span>
        </div>
        <div class="info-item">
          <strong>Sistema</strong>
          <span>MecStock — controle de estoque</span>
        </div>
        <div class="info-item">
          <strong>Cidade</strong>
          <span>São José dos Campos — SP</span>
        </div>
        <div class="info-item">
          <strong>Horário de suporte</strong>
          <span>Segunda a sexta, 8h às 18h</span>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
  .contact-channels { margin-bottom: 24px; }
  .channel-card {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 18px 20px;
    border-radius: 12px;
    text-decoration: none;
    color: inherit;
    border: 1px solid var(--gray-200);
    background: var(--white);
    transition: transform .15s ease, box-shadow .15s ease;
  }
  .channel-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,.08);
  }
  .channel-card.whatsapp { border-color: #A7F3D0; background: #ECFDF5; }
  .channel-card.email { border-color: #BFDBFE; background: #EFF6FF; }
  .channel-icon {
    width: 48px; height: 48px; border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
  }
  .whatsapp .channel-icon { background: #D1FAE5; color: #059669; }
  .email .channel-icon { background: #DBEAFE; color: #2563EB; }
  .channel-card strong { display: block; font-size: 14px; margin-bottom: 2px; }
  .channel-card span { font-size: 13px; color: var(--gray-600); }
  .info-list { display: flex; flex-direction: column; gap: 14px; }
  .info-item strong { display: block; font-size: 12px; color: var(--gray-500); margin-bottom: 2px; }
  .info-item span { font-size: 14px; color: var(--gray-800); }
  .alert-error {
    background:#FEF2F2; color:#B91C1C; border:1px solid #FECACA;
    padding:12px 14px; border-radius:8px; font-size:13px;
  }
  .alert-success {
    background:#ECFDF5; color:#047857; border:1px solid #A7F3D0;
    padding:12px 14px; border-radius:8px; font-size:13px;
  }
  @media (max-width: 700px) {
    .contact-channels { grid-template-columns: 1fr !important; }
  }
</style>

<?php include 'includes/footer.php'; ?>
