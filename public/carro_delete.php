<?php
declare(strict_types=1);
/* exijo login */
require_once __DIR__ . '/../core/auth.php'; require_login();
/* pego a conexão */
require_once __DIR__ . '/../config/database.php';

$id = (int)($_POST['id'] ?? 0);

/* valido o ID */
if ($id <= 0) {
  $_SESSION['flash'] = 'ID inválido para exclusão.';
  header('Location: /carros.php'); exit;
}

try {
  $pdo = Database::getInstance()->getConnection();

  /* checo se o registro existe */
  $chk = $pdo->prepare("SELECT id FROM carros WHERE id = ? LIMIT 1");
  $chk->execute([$id]);
  if (!$chk->fetch()) {
    $_SESSION['flash'] = 'Registro não encontrado.';
    header('Location: /carros.php'); exit;
  }

  /* excluo o registro */
  $st = $pdo->prepare("DELETE FROM carros WHERE id = ?");
  $st->execute([$id]);

  /* envio feedback */
  $_SESSION['flash'] = 'Carro excluído com sucesso!';
  header('Location: /carros.php'); exit;

} catch (PDOException $e) {
  /* trato erro e retorno à listagem */
  $_SESSION['flash'] = 'Erro ao excluir: ' . $e->getMessage();
  header('Location: /carros.php'); exit;
}
