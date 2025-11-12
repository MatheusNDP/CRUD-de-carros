<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

$erros = [];

/* processo o POST do registro */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome  = trim($_POST['nome']  ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = trim($_POST['senha'] ?? '');

    /* valido entradas */
    if ($nome === '') $erros[] = 'Nome é obrigatório.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erros[] = 'E-mail inválido.';
    if (strlen($senha) < 4) $erros[] = 'Senha deve ter ao menos 4 caracteres.';

    /* salvo se estiver ok */
    if (!$erros) {
        try {
            $pdo = Database::getInstance()->getConnection();

            /* checo duplicidade de e-mail */
            $chk = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
            $chk->execute([$email]);
            if ($chk->fetch()) {
                $erros[] = 'Já existe uma conta com este e-mail.';
            } else {
                /* insiro usuário */
                $st = $pdo->prepare("INSERT INTO users (nome, email, senha) VALUES (?, ?, ?)");
                $st->execute([$nome, $email, password_hash($senha, PASSWORD_DEFAULT)]);

                /* sucesso → vou para login */
                $_SESSION['flash'] = 'Cadastro realizado com sucesso! Faça login.';
                header('Location: /login.php?ok=1'); exit;
            }
        } catch (PDOException $e) {
            /* trato UNIQUE/geral */
            $msg = ($e->getCode() === '19' || $e->getCode() === '23000')
                ? 'Já existe uma conta com este e-mail.'
                : 'Erro ao cadastrar: ' . $e->getMessage();
            $erros[] = $msg;
        } catch (Throwable $e) {
            $erros[] = 'Falha: ' . $e->getMessage();
        }
    }
}

/* configuro título e escondo navbar (opcional) */
$page_title = 'Registrar';
$hide_nav = true;
require __DIR__ . '/partials/header.php';
?>
<div class="card">
  <h1>Criar Conta</h1>

  <!-- mostro erros -->
  <?php foreach ($erros as $e): ?>
    <div class="mt-2" style="background:#1a0f10;border:1px solid #7f1d1d;color:#fecaca;padding:10px 12px;border-radius:10px;">
      <?= htmlspecialchars($e) ?>
    </div>
  <?php endforeach; ?>

  <!-- form de registro -->
  <form method="post" class="mt-3">
    <div class="form-grid">
      <div class="full">
        <label>Nome</label>
        <input type="text" name="nome" required placeholder="Seu nome completo" value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>">
      </div>
      <div class="full">
        <label>E-mail</label>
        <input type="email" name="email" required placeholder="voce@exemplo.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
      </div>
      <div class="full">
        <label>Senha</label>
        <input type="password" name="senha" required placeholder="Mínimo 4 caracteres">
      </div>
    </div>

    <div class="actions">
      <button class="btn btn-primary">Criar conta</button>
      <a class="btn btn-outline" href="/login.php">Já tenho conta</a>
    </div>
  </form>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
