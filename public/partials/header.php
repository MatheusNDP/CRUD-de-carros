<?php
// header.php — Cabeçalho padrão + Navbar + link do CSS
// Uso: defina $page_title na página antes de incluir este arquivo.
// Ex.: $page_title = 'Login';

if (session_status() !== PHP_SESSION_ACTIVE) session_start();

$is_logged = !empty($_SESSION['user']);
$user_name = $is_logged ? ($_SESSION['user']['nome'] ?? 'Usuário') : null;

// (Opcional) se quiser esconder a navbar em alguma página, defina $hide_nav = true antes de incluir o header.
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= isset($page_title) ? htmlspecialchars($page_title) : 'Aplicação' ?></title>

  <!-- CSS global (fica em /public/assets/css/styles.css) -->
  <link rel="stylesheet" href="/assets/css/styles.css">
</head>
<body>
  <div class="app">
    <?php if (empty($hide_nav)): ?>
      <div class="nav">
        <div class="brand">CRUD de Carros</div>
        <div class="right">
          <?php if ($is_logged): ?>
            <span class="badge">Logado: <?= htmlspecialchars($user_name) ?></span>
            <a href="/logout.php">Sair</a>
          <?php else: ?>
            <a href="/login.php">Login</a>
            <a href="/register.php">Registrar</a>
          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>
