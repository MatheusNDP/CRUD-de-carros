<?php
declare(strict_types=1);
/* exijo login */
require_once __DIR__ . '/../core/auth.php'; require_login();
/* pego a conexão */
require_once __DIR__ . '/../config/database.php';

/* valido o id vindo por GET */
$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { $_SESSION['flash'] = 'ID inválido.'; header('Location: /carros.php'); exit; }

/* busco o registro */
$pdo = Database::getInstance()->getConnection();
$st  = $pdo->prepare("SELECT * FROM carros WHERE id = ? LIMIT 1");
$st->execute([$id]);
$c = $st->fetch();

/* redireciono se não existir */
if (!$c) { $_SESSION['flash'] = 'Registro não encontrado.'; header('Location: /carros.php'); exit; }

/* preparo o título e renderizo o header */
$page_title = 'Editar Carro';
require __DIR__ . '/partials/header.php';
?>
<div class="card">
  <!-- mostro flash de erro se houver -->
  <?php if (!empty($_SESSION['flash'])): ?>
    <div class="alert alert-error"><?= htmlspecialchars($_SESSION['flash']) ?></div>
    <?php $_SESSION['flash'] = null; ?>
  <?php endif; ?>

  <div class="flex">
    <h1><?= htmlspecialchars($page_title) ?></h1>
  </div>

  <!-- envio alterações via POST -->
  <form method="post" action="/carro_update.php" class="mt-3">
    <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">

    <div class="form-grid">
      <div>
        <label>Marca</label>
        <input type="text" name="marca" required value="<?= htmlspecialchars($c['marca']) ?>" placeholder="Ex.: Chevrolet">
      </div>

      <div>
        <label>Modelo</label>
        <input type="text" name="modelo" required value="<?= htmlspecialchars($c['modelo']) ?>" placeholder="Ex.: Onix">
      </div>

      <div>
        <label>Ano</label>
        <input type="number" name="ano" min="1900" max="<?= (int)date('Y') + 1 ?>" required
               value="<?= (int)$c['ano'] ?>" placeholder="<?= (int)date('Y') ?>">
      </div>

      <div>
        <label>Placa</label>
        <input type="text" name="placa" maxlength="10" required
               value="<?= htmlspecialchars($c['placa']) ?>"
               placeholder="ABC1D23"
               pattern="[A-Za-z0-9\-]{5,10}"
               title="Use 5 a 10 caracteres (letras, números e hífen)"
               style="text-transform:uppercase">
      </div>

      <div class="full">
        <label>Cor</label>
        <input type="text" name="cor" required value="<?= htmlspecialchars($c['cor']) ?>" placeholder="Ex.: Branco">
      </div>
    </div>

    <div class="actions">
      <button class="btn btn-primary">Salvar alterações</button>
      <a class="btn btn-outline" href="/carros.php">Cancelar</a>
    </div>
  </form>
</div>
<?php
/* fecho com o footer */
require __DIR__ . '/partials/footer.php';
?>
