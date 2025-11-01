<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Sistema de Usuários</title>
    <link rel="stylesheet" href="/styles.css">
</head>
<body>
<header class="site-header">
    <div class="container">
        <h1><a href="/"><?php echo isset($page_title) ? $page_title : 'Sistema de Usuários'; ?></a></h1>
        <nav>
            <?php if (isLoggedIn()): ?>
                <a href="/dashboard.php">Dashboard</a>
                <a href="/logout.php">Sair</a>
            <?php else: ?>
                <a href="/index.php">Entrar</a>
                <a href="/register.php">Registrar</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
