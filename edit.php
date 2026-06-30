<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? 0;
$user_id = $_SESSION['user_id'];
$error = '';

// Lấy thông tin ghi chú
$stmt = $pdo->prepare("SELECT * FROM notes WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $user_id]);
$note = $stmt->fetch();

if (!$note) {
    die("Ghi chú không tồn tại hoặc bạn không có quyền truy cập.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if (empty($title)) {
        $error = "Vui lòng nhập tiêu đề ghi chú.";
    } else {
        $stmt = $pdo->prepare("UPDATE notes SET title = ?, content = ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$title, $content, $id, $user_id]);
        header("Location: index.php?msg=updated");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa ghi chú</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Sửa ghi chú</h2>
        
        <?php if (!empty($error)): ?>
            <div class="alert"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Tiêu đề:</label>
                <input type="text" name="title" value="<?php echo htmlspecialchars($note['title']); ?>" required>
            </div>
            <div class="form-group">
                <label>Nội dung:</label>
                <textarea name="content" rows="10"><?php echo htmlspecialchars($note['content']); ?></textarea>
            </div>
            <button type="submit">Cập nhật</button>
            <a href="index.php" class="btn btn-secondary">Hủy</a>
        </form>
    </div>
</body>
</html>
