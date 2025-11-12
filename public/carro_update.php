<?php
declare(strict_types=1);
/* exijo login */
require_once __DIR__ . '/../core/auth.php'; require_login();
/* pego a conexão depois */
require_once __DIR__ . '/../config/database.php';

/* leio e normalizo os campos */
$id     = (int)($_POST['id'] ?? 0);
$marca  = trim($_POST['marca'] ?? '');
$modelo = trim($_POST['modelo'] ?? '');
$ano    = (int)($_POST['ano'] ?? 0);
$placa  = strtoupper(trim($_POST['placa'] ?? ''));
$cor    = trim($_POST['cor'] ?? '');

$erros = [];

/* valido entradas básicas */
if ($id <= 0)              $erros[] = 'ID inválido.';
if ($marca === '')         $erros[] = 'Informe a marca.';
if ($modelo === '')        $erros[] = 'Informe o modelo.';
if ($cor === '')           $erros[] = 'Informe a cor.';
if ($ano < 1900 || $ano > (int)date('Y') + 1) $erros[] = 'Ano inválido.';
if ($placa === '') {
  $erros[] = 'Informe a placa.';
} elseif (!preg_match('/^[A-Z0-9\-]{5,10}$/', $placa)) {
  $erros[] = 'Placa em formato inválido.';
}

/* se houver erro, volto para o form de edição */
if ($erros) {
  $_SESSION['flash'] = implode(' ', $erros);
  header('Location: /carro_edit.php?id=' . $id); exit;
}

try {
  $pdo = Database::getInstance()->getConnection();

  /* checo duplicidade de placa (em outro registro) */
  $dup = $pdo->prepare("SELECT id FROM carros WHERE placa = ? AND id <> ? LIMIT 1");
  $dup->execute([$placa, $id]);
  if ($dup->fetch()) {
    $_SESSION['flash'] = 'Já existe um carro cadastrado com essa placa.';
    header('Location: /carro_edit.php?id=' . $id); exit;
  }

  /* atualizo o registro */
  $st = $pdo->prepare("
    UPDATE carros
       SET marca = ?, modelo = ?, ano = ?, placa = ?, cor = ?
     WHERE id = ?
  ");
  $st->execute([$marca, $modelo, $ano, $placa, $cor, $id]);

  /* sucesso → volto para a listagem */
  $_SESSION['flash'] = 'Carro atualizado com sucesso!';
  header('Location: /carros.php'); exit;

} catch (PDOException $e) {
  /* trato erro de UNIQUE/geral e retorno ao form */
  $msg = ($e->getCode() === '23000' || $e->getCode() === '19')
    ? 'Placa já cadastrada.'
    : 'Erro ao atualizar: ' . $e->getMessage();

  $_SESSION['flash'] = $msg;
  header('Location: /carro_edit.php?id=' . $id); exit;
}
