<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../core/auth.php';

/* se já estou logado, vou para a lista */
if (!empty($_SESSION['user'])) { header('Location: /carros.php'); exit; }

$erros = [];

/* processo o POST do login */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = trim($_POST['senha'] ?? '');

    /* valido entrada */
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erros[] = 'E-mail inválido.';
    if ($senha === '') $erros[] = 'Informe a senha.';

    /* tento autenticar */
    if (!$erros) {
        $pdo = Database::getInstance()->getConnection();
        $st  = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $st->execute([$email]);
        $u = $st->fetch();

        if (!$u || !password_verify($senha, $u['senha'])) {
            $erros[] = 'Credenciais inválidas.';
        } else {
            /* renovo a sessão e salvo dados mínimos */
            session_regenerate_id(true);
            $_SESSION['user'] = ['id'=>$u['id'], 'nome'=>$u['nome'], 'email'=>$u['email']];
            $_SESSION['flash'] = 'Bem-vindo, ' . ($u['nome'] ?? 'usuário') . '!';
            header('Location: /carros.php'); exit;
        }
    }
}

/* defino título e escondo navbar (login) */
$page_title = 'Login';
$hide_nav = true;
require __DIR__ . '/partials/header.php';
?>
<div class="card">
  <h1>Entrar</h1>

  <!-- aviso de cadastro OK -->
  <?php if (isset($_GET['ok'])): ?>
    <div class="mt-2" style="background:#0c1a12;border:1px solid #164e3f;color:#86efac;padding:10px 12px;border-radius:10px;">
      Cadastro realizado! Faça login.
    </div>
  <?php endif; ?>

  <!-- flash geral -->
  <?php if (!empty($_SESSION['flash'])): ?>
    <div class="mt-2" style="background:#0c1a12;border:1px solid #164e3f;color:#86efac;padding:10px 12px;border-radius:10px;">
      <?= htmlspecialchars($_SESSION['flash']) ?>
    </div>
    <?php $_SESSION['flash'] = null; ?>
  <?php endif; ?>

  <!-- erros de validação/autenticação -->
  <?php foreach ($erros as $e): ?>
    <div class="mt-2" style="background:#1a0f10;border:1px solid #7f1d1d;color:#fecaca;padding:10px 12px;border-radius:10px;">
      <?= htmlspecialchars($e) ?>
    </div>
  <?php endforeach; ?>

  <!-- form de login -->
  <form method="post" class="mt-3">
    <div class="form-grid">
      <div class="full">
        <label>E-mail</label>
        <input type="email" name="email" required>
      </div>
      <div class="full">
        <label>Senha</label>
        <input type="password" name="senha" required>
      </div>
    </div>
    <div class="actions">
      <button class="btn btn-primary">Entrar</button>
      <a class="btn btn-outline" href="/register.php">Registrar</a>
    </div>
  </form>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
