<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= e($title) ?> · NeuroLink AI</title>
    <link rel="stylesheet" href="assets/css/site.css">
    <script type="module" src="assets/js/navigation.js"></script>
</head>
<body>
<header>
    <nav class="wrap">
        <a class="brand" href="index.php"><span class="mark" aria-hidden="true"></span>NeuroLink AI</a>
        <div class="links">
            <?php
            $pages = ['index' => 'Overview', 'research' => 'Research', 'performance' => 'Performance'];
            foreach ($pages as $page => $label):
                $active = basename($_SERVER['SCRIPT_NAME']) === $page . '.php';
            ?>
                <a href="<?= $page ?>.php" <?= $active ? 'aria-current="page"' : '' ?>><?= $label ?></a>
            <?php endforeach; ?>
            <?php if (user()): ?>
                <a href="history.php">History</a>
                <span class="user-greeting" title="Signed in">Hi, <?= e(user()['name']) ?></span>
                <form class="logout-form" action="logout.php" method="post"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><button type="submit">Sign out</button></form>
            <?php else: ?>
                <a href="login.php">Sign in</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </div>
        <button class="icon" id="theme" aria-label="Switch colour theme">☼</button>
        <a class="btn" href="scan.php">Scanner ↗</a>
    </nav>
</header>
<main class="wrap">
