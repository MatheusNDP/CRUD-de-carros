<?php
declare(strict_types=1);
/* exijo login */
require_once __DIR__ . '/../core/auth.php'; require_login();
/* pego a conexão */
require_once __DIR__ . '/../config/database.php';

$pdo = Database::getInstance()->getConnection();

/* leio o termo de busca (GET) */
$q = trim($_GET['q'] ?? '');

/* monto a query com filtro opcional */
$sql = "SELECT * FROM carros";
$params = [];
if ($q !== '') {
  $sql .= " WHERE marca LIKE :q OR modelo LIKE :q OR placa LIKE :q OR cor LIKE :q";
  $params[':q'] = "%{$q}%";
}
$sql .= " ORDER BY created_at DESC";

/* executo a consulta */
$st = $pdo->prepare($sql);
$st->execute($params);
$rows = $st->fetchAll();

/* preparo título e header */
$page_title = 'Carros';
require __DIR__ . '/partials/header.php';
?>
<div class="card">
  <!-- mostro flash se existir -->
  <?php if (!empty($_SESSION['flash'])): ?>
    <div class="mt-2" style="background:#0c1a12;border:1px solid #164e3f;color:#86efac;padding:10px 12px;border-radius:10px;">
      <?= htmlspecialchars($_SESSION['flash']) ?>
    </div>
    <?php $_SESSION['flash'] = null; ?>
  <?php endif; ?>

  <div class="flex">
    <h1><?= htmlspecialchars($page_title) ?></h1>
    <!-- atalho para criar novo registro -->
    <a class="btn btn-primary right" href="/carro_create.php">+ Novo</a>
  </div>

  <!-- form de busca por GET -->
  <form method="get" class="mt-3 flex">
    <input type="search" name="q" placeholder="Buscar por marca, modelo, placa ou cor" value="<?= htmlspecialchars($q) ?>">
    <button class="btn btn-outline">Buscar</button>
    <a class="btn btn-outline" href="/carros.php">Limpar</a>
  </form>

  <!-- tabela de resultados -->
  <div class="table-wrap mt-3">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Marca</th>
          <th>Modelo</th>
          <th>Ano</th>
          <th>Placa</th>
          <th>Cor</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
      <?php if (!$rows): ?>
        <!-- mostro vazio amigável -->
        <tr>
          <td colspan="7" class="muted">
            Nenhum carro encontrado<?= $q ? " para “".htmlspecialchars($q)."”" : "" ?>.
          </td>
        </tr>
      <?php else: ?>
        <?php foreach ($rows as $c): ?>
          <tr>
            <td><?= $c['id'] ?></td>
            <td><?= htmlspecialchars($c['marca']) ?></td>
            <td><?= htmlspecialchars($c['modelo']) ?></td>
            <td><?= htmlspecialchars((string)$c['ano']) ?></td>
            <td><?= htmlspecialchars($c['placa']) ?></td>
            <td><?= htmlspecialchars($c['cor']) ?></td>
            <td class="flex">
              <!-- link de edição -->
              <a class="btn btn-outline" href="/carro_edit.php?id=<?= $c['id'] ?>">Editar</a>
              <!-- exclusão com confirmação -->
              <form action="/carro_delete.php" method="post" class="js-delete" data-msg="Esta ação não pode ser desfeita.">
                <input type="hidden" name="id" value="<?= $c['id'] ?>">
                <button class="btn btn-danger" type="submit">Excluir</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php
/* fecho com o footer */
require __DIR__ . '/partials/footer.php';
?>
