<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? 0;
$user_id = $_SESSION['user_id'];

if ($id > 0) {
    // Chỉ xóa nếu đúng user_id
    $stmt = $pdo->prepare("DELETE FROM notes WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $user_id]);
}

header("Location: index.php?msg=deleted");
exit;
?>
