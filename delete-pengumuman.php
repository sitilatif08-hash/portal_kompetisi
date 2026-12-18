
<?php
require_once "../config.php";
wajibRole('admin');

if (!isset($_GET['id'])) {
    header("Location: index.php?page=form");
    exit;
}

$id = (int)$_GET['id'];

$stmt = $pdo->prepare("DELETE FROM competitions WHERE id = ?");
$stmt->execute([$id]);

header("Location: index.php?page=form");
exit;
?>
