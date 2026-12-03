<?php
require_once 'config.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php');
verify_csrf();
$id = filter_input(INPUT_POST, 'issue_id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) redirect('index.php');
$check = $pdo->prepare('SELECT id FROM issues WHERE id=?');
$check->execute([$id]);
if (!$check->fetch()) { flash('Issue not found.','error'); redirect('index.php'); }
$existing = $pdo->prepare('SELECT id FROM votes WHERE issue_id=? AND user_id=?');
$existing->execute([$id,$_SESSION['user']['id']]);
if ($existing->fetch()) {
    $del = $pdo->prepare('DELETE FROM votes WHERE issue_id=? AND user_id=?');
    $del->execute([$id,$_SESSION['user']['id']]);
    flash('Your vote has been removed.');
} else {
    $ins = $pdo->prepare('INSERT INTO votes (issue_id,user_id) VALUES (?,?)');
    $ins->execute([$id,$_SESSION['user']['id']]);
    flash('Your vote has been added. Thanks for supporting this issue.');
}
redirect('issue.php?id=' . $id);
