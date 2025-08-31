
<?php
include 'database.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
$stmt->execute([$id]);
header("Location: index.php?deleted=1&msg=Blog+post+deleted+successfully.");
exit;
?>