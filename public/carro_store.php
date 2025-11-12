<?php
declare(strict_types=1);
require_once __DIR__ . '/../core/auth.php'; require_login();
require_once __DIR__ . '/../config/database.php';

$marca = trim($_POST['marca'] ?? '');
$modelo = trim($_POST['modelo'] ?? '');
$ano    = (int)($_POST['ano'] ?? 0);
$placa  = strtoupper(trim($_POST['placa'] ?? ''));
$cor    = trim($_POST['cor'] ?? '');

$erros = [];

// Validações básicas
if ($marca === '')  $erros[] = 'Informe a marca.';
if ($modelo === '') $erros[] = 'Informe o modelo.';
if ($cor === '')    $erros[] = 'Informe a cor.';
if ($ano < 1900 || $ano > (int)date('Y') + 1) $erros[] = 'Ano inválido.';

if ($placa === '') {
  $erros[] = 'Informe a placa.';
} else {
  // Validação simples de placa (7+ caracteres alfanuméricos). Ajuste se quiser regex mais rígida.
  if (!preg_match('/^[A-Z0-9\-]{5,10}$/', $placa)) {
    $erros[] = 'Placa em formato inválido.';
  }
}

if ($erros) {
  $_SESSION['flash'] = implode(' ', $erros);
  header('Location: /carro_create.php'); exit;
}

try {
  $pdo = Database::getInstance()->getConnection();

  // Opcional: verificação prévia de duplicidade de placa (evita cair no catch)
  $chk = $pdo->prepare("SELECT id FROM carros WHERE placa = ? LIMIT 1");
  $chk->execute([$placa]);
  if ($chk->fetch()) {
    $_SESSION['flash'] = 'Já existe um carro cadastrado com essa placa.';
    header('Location: /carro_create.php'); exit;
  }

  $st = $pdo->prepare("INSERT INTO carros (marca, modelo, ano, placa, cor) VALUES (?, ?, ?, ?, ?)");
  $st->execute([$marca, $modelo, $ano, $placa, $cor]);

  $_SESSION['flash'] = 'Carro cadastrado com sucesso!';
  header('Location: /carros.php'); exit;

} catch (PDOException $e) {
  // SQLite UNIQUE constraint → código 19 normalmente
  $msg = $e->getCode() === '23000' || $e->getCode() === '19'
    ? 'Placa já cadastrada.'
    : 'Erro ao salvar: ' . $e->getMessage();

  $_SESSION['flash'] = $msg;
  header('Location: /carro_create.php'); exit;
}
