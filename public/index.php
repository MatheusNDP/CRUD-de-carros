<?php
declare(strict_types=1);
require_once __DIR__ . '/../core/auth.php';

/* se já estou logado, envio para a listagem */
if (!empty($_SESSION['user'])) {
    header('Location: /carros.php');
    exit;
}

/* senão, envio para o login */
header('Location: /login.php');
exit;
