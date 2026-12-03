<?php
require_once 'config.php';
$page_title = 'Campus issues';
$sql = "SELECT i.*, u.name AS reporter,
        (SELECT COUNT(*) FROM votes v WHERE v.issue_id = i.id) AS vote_count
        FROM issues i JOIN users u ON u.id = i.reported_by
        ORDER BY CASE i.status WHEN 'Open' THEN 1 WHEN 'In Progress' THEN 2 ELSE 3 END,
                 i.created_at DESC";
$issues = $pdo->query($sql)->fetchAll();
require 'partials/header.php';
?>
<section class="hero">
  <div>
    <p class="eyebrow">YOUR CAMPUS, YOUR VOICE</p>
    <h1>Make campus life <span>better.</span></h1>
    <p class="hero-copy">Report problems, support issues raised by others, and follow their progress.</p>
  </div>
  <?php if (is_logged_in()): ?>
    <a class="button primary" href="create_issue.php">＋ Report an issue</a>
  <?php else: ?>
    <a class="button primary" href="register.php">Join and report an issue</a>
  <?php endif; ?>
</section>

<div class="section-heading">
  <div><p class="eyebrow">CAMPUS COMMUNITY</p><h2>Reported issues</h2></div>
  <span class="count-pill"><?= count($issues) ?> total</span>
</div>

<?php if (!$issues): ?>
  <section class="empty-state">
    <div class="empty-icon">✦</div>
    <h3>No issues reported yet</h3>
    <p>Be the first to report something that needs attention on campus.</p>
    <?php if (is_logged_in()): ?><a class="button primary" href="create_issue.php">Report the first issue</a><?php endif; ?>
  </section>
<?php else: ?>
  <div class="issue-grid">
    <?php foreach ($issues as $issue): ?>
      <a class="issue-card" href="issue.php?id=<?= (int)$issue['id'] ?>">
        <div class="card-top">
          <span class="category"><?= e($issue['category']) ?></span>
          <span class="status status-<?= strtolower(str_replace(' ', '-', $issue['status'])) ?>"><?= e($issue['status']) ?></span>
        </div>
        <h3><?= e($issue['title']) ?></h3>
        <p class="card-description"><?= e(mb_strimwidth($issue['description'], 0, 145, '…')) ?></p>
        <div class="card-bottom">
          <span>By <?= e($issue['reporter']) ?></span>
          <span>▲ <?= (int)$issue['vote_count'] ?> votes</span>
        </div>
      </a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
<?php require 'partials/footer.php'; ?>
