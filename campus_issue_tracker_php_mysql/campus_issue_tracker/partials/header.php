<?php
require_once __DIR__ . '/../config.php';
$page_title = $page_title ?? 'Campus Issue Tracker';
$notice = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($page_title) ?> | Campus Issue Tracker</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="index.php"><span class="brand-mark">C</span> Campus Issue Tracker</a>
  <nav>
    <a href="index.php">Issues</a>
    <?php if (is_logged_in()): ?>
      <a href="create_issue.php">Report an issue</a>
      <span class="nav-user"><?= e($_SESSION['user']['name']) ?><?= is_admin() ? ' · Admin' : '' ?></span>
      <form class="nav-form" method="post" action="logout.php">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <button class="link-button" type="submit">Log out</button>
      </form>
    <?php else: ?>
      <a href="login.php">Log in</a>
      <a class="nav-cta" href="register.php">Create account</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">
<?php if ($notice): ?>
  <div class="alert <?= e($notice['type']) ?>"><?= e($notice['message']) ?></div>
<?php endif; ?>
