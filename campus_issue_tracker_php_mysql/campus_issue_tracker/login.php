<?php
require_once 'config.php';
if (is_logged_in()) redirect('index.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $stmt = $pdo->prepare('SELECT id,name,email,password_hash,role FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($_POST['password'] ?? '', $user['password_hash'])) {
        session_regenerate_id(true);
        unset($user['password_hash']);
        $_SESSION['user'] = $user;
        flash('Welcome back, ' . $user['name'] . '.');
        redirect('index.php');
    }
    $error = 'Email or password is incorrect.';
}
$page_title = 'Log in';
require 'partials/header.php';
?>
<div class="auth-wrap"><section class="form-panel">
  <p class="eyebrow">WELCOME BACK</p><h1>Log in</h1>
  <p class="muted">Continue following campus issues.</p>
  <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
  <form method="post" class="stack-form">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <label>Email address<input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></label>
    <label>Password<input type="password" name="password" required></label>
    <button class="button primary full" type="submit">Log in</button>
  </form>
  <p class="form-foot">New here? <a href="register.php">Create an account</a></p>
</section></div>
<?php require 'partials/footer.php'; ?>
