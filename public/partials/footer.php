<?php
// footer.php — Rodapé simples
?>
    <div class="mt-4 center muted">Feito em PHP + SQLite</div>
  </div>

  <!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Intercepta submit dos forms de exclusão com a classe .js-delete
document.addEventListener('click', function (e) {
  const btn = e.target.closest('form.js-delete button[type="submit"]');
  if (!btn) return;

  e.preventDefault();
  const form = btn.closest('form');
  const msg  = form.dataset.msg || 'Excluir este carro?';

  Swal.fire({
    background: '#0b1220',
    color: '#e5e7eb',
    title: 'Tem certeza?',
    text: msg,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Sim, excluir',
    cancelButtonText: 'Cancelar',
    reverseButtons: true,
    confirmButtonColor: '#3b82f6',
    cancelButtonColor: '#374151',
    focusCancel: true
  }).then((res) => {
    if (res.isConfirmed) form.submit();
  });
});
</script>
 
</body>
</html>
