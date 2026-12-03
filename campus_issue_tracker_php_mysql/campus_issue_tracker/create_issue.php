<?php
require_once 'config.php';
require_login();
$error = '';
$categories = ['Facilities','IT & Wi-Fi','Cleanliness','Library','Cafeteria','Safety','Other'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $title = trim($_POST['title'] ?? '');
    $category = $_POST['category'] ?? '';
    $description = trim($_POST['description'] ?? '');
    if ($title === '' || mb_strlen($title) > 180 || !in_array($category, $categories, true) || $description === '') {
        $error = 'Complete all fields using a valid category.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO issues (title,category,description,reported_by) VALUES (?,?,?,?)');
        $stmt->execute([$title,$category,$description,$_SESSION['user']['id']]);
        flash('Your issue has been reported.');
        redirect('issue.php?id=' . $pdo->lastInsertId());
    }
}
$page_title = 'Report an issue';
require 'partials/header.php';
?>
<div class="form-page">
  <a class="back-link" href="index.php">← Back to issues</a>
  <section class="form-panel wide">
    <p class="eyebrow">HELP IMPROVE YOUR CAMPUS</p><h1>Report an issue</h1>
    <p class="muted">Share clear details so the right people can take action.</p>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="stack-form">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <label>Issue title<input name="title" maxlength="180" required placeholder="e.g. Wi-Fi not working in the library"></label>
      <label>Category<select name="category" required><option value="">Choose a category</option><?php foreach ($categories as $cat): ?><option value="<?= e($cat) ?>" <?= (($_POST['category'] ?? '') === $cat) ? 'selected' : '' ?>><?= e($cat) ?></option><?php endforeach; ?></select></label>
      <label>Description<textarea name="description" rows="6" required placeholder="Explain where it is happening and what needs attention..."><?= e($_POST['description'] ?? '') ?></textarea></label>
      <button class="button primary" type="submit">Submit issue</button>
    </form>
  </section>
</div>
<?php require 'partials/footer.php'; ?>
