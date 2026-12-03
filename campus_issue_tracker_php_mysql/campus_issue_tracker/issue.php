<?php
require_once 'config.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { http_response_code(404); exit('Issue not found.'); }
$stmt = $pdo->prepare("SELECT i.*,u.name AS reporter,
    (SELECT COUNT(*) FROM votes v WHERE v.issue_id=i.id) AS vote_count
    FROM issues i JOIN users u ON u.id=i.reported_by WHERE i.id=?");
$stmt->execute([$id]);
$issue = $stmt->fetch();
if (!$issue) { http_response_code(404); exit('Issue not found.'); }
$has_voted = false;
if (is_logged_in()) {
    $v = $pdo->prepare('SELECT id FROM votes WHERE issue_id=? AND user_id=?');
    $v->execute([$id,$_SESSION['user']['id']]);
    $has_voted = (bool)$v->fetch();
}
$page_title = $issue['title'];
require 'partials/header.php';
?>
<div class="detail-page">
  <a class="back-link" href="index.php">← All issues</a>
  <section class="detail-card">
    <div class="detail-top">
      <span class="category"><?= e($issue['category']) ?></span>
      <span class="status status-<?= strtolower(str_replace(' ', '-', $issue['status'])) ?>"><?= e($issue['status']) ?></span>
    </div>
    <p class="eyebrow">ISSUE #<?= (int)$issue['id'] ?></p>
    <h1><?= e($issue['title']) ?></h1>
    <div class="meta-row"><span>Reported by <strong><?= e($issue['reporter']) ?></strong></span><span><?= e(date('d M Y', strtotime($issue['created_at']))) ?></span></div>
    <div class="detail-divider"></div>
    <h3>Description</h3>
    <p class="issue-description"><?= nl2br(e($issue['description'])) ?></p>
    <div class="detail-divider"></div>
    <div class="vote-panel">
      <div><strong class="vote-number"><?= (int)$issue['vote_count'] ?></strong><span class="muted"> people support this issue</span></div>
      <?php if (is_logged_in()): ?>
        <form method="post" action="vote.php">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="issue_id" value="<?= (int)$id ?>">
          <button class="button <?= $has_voted ? 'secondary' : 'primary' ?>" type="submit"><?= $has_voted ? '✓ Voted' : '▲ Support this issue' ?></button>
        </form>
      <?php else: ?><a class="button primary" href="login.php">Log in to vote</a><?php endif; ?>
    </div>
  </section>

  <?php if (is_admin()): ?>
    <section class="admin-panel">
      <div><p class="eyebrow">STAFF CONTROLS</p><h2>Update issue status</h2><p class="muted">Only administrators can change the status.</p></div>
      <form method="post" action="update_status.php" class="status-form">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="issue_id" value="<?= (int)$id ?>">
        <select name="status" aria-label="Issue status">
          <?php foreach (['Open','In Progress','Resolved'] as $status): ?>
            <option value="<?= e($status) ?>" <?= $issue['status'] === $status ? 'selected' : '' ?>><?= e($status) ?></option>
          <?php endforeach; ?>
        </select>
        <button class="button primary" type="submit">Save status</button>
      </form>
    </section>
  <?php endif; ?>
</div>
<?php require 'partials/footer.php'; ?>
