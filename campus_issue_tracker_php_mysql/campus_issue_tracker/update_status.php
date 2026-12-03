<?php
require_once 'config.php';
require_login();
if (!is_admin()) { http_response_code(403); exit('Forbidden: administrator access required.'); }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php');
verify_csrf();
$id = filter_input(INPUT_POST, 'issue_id', FILTER_VALIDATE_INT);
$status = $_POST['status'] ?? '';
$allowed = ['Open','In Progress','Resolved'];
if (!$id || $id < 1 || !in_array($status, $allowed, true)) {
    flash('Invalid issue or status.','error');
    redirect('index.php');
}
$stmt = $pdo->prepare('UPDATE issues SET status=? WHERE id=?');
$stmt->execute([$status,$id]);
flash('Issue status updated.');
redirect('issue.php?id=' . $id);
