<?php
require_once 'config.php';
if (is_logged_in()) redirect('index.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    if ($name === '' || mb_strlen($name) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid name and email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } else {
        try {
            $stmt = $pdo->prepare('INSERT INTO users (name,email,password_hash) VALUES (?,?,?)');
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            session_regenerate_id(true);
            $_SESSION['user'] = ['id' => (int)$pdo->lastInsertId(), 'name' => $name, 'email' => $email, 'role' => 'student'];
            flash('Your account has been created.');
            redirect('index.php');
        } catch (PDOException $ex) {
            $error = $ex->getCode() === '23000' ? 'That email address is already registered.' : 'Could not create your account.';
        }
    }
}
$page_title = 'Create account';
require 'partials/header.php';
?>
<div class="auth-wrap"><section class="form-panel">
  <p class="eyebrow">GET INVOLVED</p><h1>Create your account</h1>
  <p class="muted">Join your campus community and raise an issue.</p>
  <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
  <form method="post" class="stack-form">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <label>Full name<input name="name" maxlength="100" required value="<?= e($_POST['name'] ?? '') ?>"></label>
    <label>Email address<input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></label>
    <label>Password<input type="password" name="password" minlength="8" required></label>
    <button class="button primary full" type="submit">Create account</button>
  </form>
  <p class="form-foot">Already registered? <a href="login.php">Log in</a></p>
</section></div>
<?php require 'partials/footer.php'; ?>
