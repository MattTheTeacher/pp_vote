<?php
// Layout header
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($config['app_name']) ?><?= isset($title) ? ' - ' . e($title) : '' ?></title>
</head>
<body>
<header class="topbar">
    <div class="container">
        <div class="brand">
            <a href="index.php?page=home"><?= e($config['app_name']) ?></a>
        </div>

        <nav class="nav">
            <a href="index.php?page=home">Home</a>
            <a href="index.php?page=proposals">Proposals</a>

            <?php if (is_logged_in()): ?>
                <a href="index.php?page=proposals-create">Create</a>
                <span class="nav-user">Signed in as <?= e($_SESSION['user']['name']) ?></span>
                <a href="index.php?page=logout">Logout</a>
            <?php else: ?>
                <a href="index.php?page=login">Login</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="container">
    <?php if (!empty($flash)): ?>
        <div class="flash"><?= e($flash) ?></div>
    <?php endif; ?>
