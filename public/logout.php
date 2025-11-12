<?php
declare(strict_types=1);

/* inicio a sessão se preciso */
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

/* limpo os dados da sessão */
$_SESSION = [];

/* apago o cookie da sessão (se existir) */
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}

/* destruo a sessão */
session_destroy();

/* redireciono para o login */
header('Location: /login.php');
exit;
