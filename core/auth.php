<?php
declare(strict_types=1);

/* inicio a sessão se ainda não estiver ativa */
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

/* exijo login para acessar páginas internas */
function require_login(): void {
    if (empty($_SESSION['user'])) {
        header('Location: /login.php');
        exit;
    }
}
