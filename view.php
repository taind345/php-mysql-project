<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? 0;
$user_id = $_SESSION['user_id'];

// Lấy thông tin ghi chú
$stmt = $pdo->prepare("SELECT * FROM notes WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $user_id]);
$note = $stmt->fetch();

if (!$note) {
    die("Ghi chú không tồn tại hoặc bạn không có quyền truy cập.");
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết ghi chú</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2><?php echo htmlspecialchars($note['title']); ?></h2>
        <p style="color: #888; font-size: 0.9em;">Ngày cập nhật: <?php echo date('d/m/Y H:i', strtotime($note['updated_at'])); ?></p>
        
        <div style="background: #f9f9f9; padding: 15px; border: 1px solid #ddd; margin-top: 20px; min-height: 100px; white-space: pre-wrap;"><?php echo htmlspecialchars($note['content']); ?></div>
        
        <div style="margin-top: 20px;">
            <a href="edit.php?id=<?php echo $note['id']; ?>" class="btn">Sửa ghi chú</a>
            <a href="index.php" class="btn btn-secondary">Quay lại danh sách</a>
        </div>
    </div>
</body>
</html>
