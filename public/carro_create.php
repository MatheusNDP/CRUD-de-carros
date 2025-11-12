<?php
declare(strict_types=1);
/* exijo login antes de exibir o form */
require_once __DIR__ . '/../core/auth.php'; require_login();

/* defino o título da página e chamo o header */
$page_title = 'Novo Carro';
require __DIR__ . '/partials/header.php';
?>
<div class="card">
  <!-- mostro flash (erro/aviso) se existir -->
  <?php if (!empty($_SESSION['flash'])): ?>
    <div class="mt-2" style="background:#1a0f10;border:1px solid #7f1d1d;color:#fecaca;padding:10px 12px;border-radius:10px;">
      <?= htmlspecialchars($_SESSION['flash']) ?>
    </div>
    <?php $_SESSION['flash'] = null; ?>
  <?php endif; ?>

  <div class="flex">
    <h1><?= htmlspecialchars($page_title) ?></h1>
  </div>

  <!-- envio os dados via POST para o handler -->
  <form method="post" action="/carro_store.php" class="mt-3">
    <div class="form-grid">
      <div>
        <label>Marca</label>
        <!-- deixo required e um placeholder de exemplo -->
        <input type="text" name="marca" required placeholder="Ex.: Chevrolet">
      </div>

      <div>
        <label>Modelo</label>
        <input type="text" name="modelo" required placeholder="Ex.: Onix">
      </div>

      <div>
        <label>Ano</label>
        <!-- mínimo 1900; validarei melhor no back-end -->
        <input type="number" name="ano" min="1900" required placeholder="Ex.: 2020">
      </div>

      <div>
        <label>Placa</label>
        <!-- deixo simples no front; o back-end normaliza/valida -->
        <input type="text" name="placa" required placeholder="Ex.: ABC1D23">
      </div>

      <div class="full">
        <label>Cor</label>
        <input type="text" name="cor" required placeholder="Ex.: Branco">
      </div>
    </div>

    <div class="actions">
      <!-- salvo ou volto para a listagem -->
      <button class="btn btn-primary">Salvar</button>
      <a class="btn btn-outline" href="/carros.php">Cancelar</a>
    </div>
  </form>
</div>
<?php
/* fecho com o footer */
require __DIR__ . '/partials/footer.php';
?>
