<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$keyword = $_GET['keyword'] ?? '';

// Lấy danh sách ghi chú
if (!empty($keyword)) {
    $stmt = $pdo->prepare("SELECT * FROM notes WHERE user_id = ? AND (title LIKE ? OR content LIKE ?) ORDER BY updated_at DESC");
    $searchTerm = "%" . $keyword . "%";
    $stmt->execute([$user_id, $searchTerm, $searchTerm]);
} else {
    $stmt = $pdo->prepare("SELECT * FROM notes WHERE user_id = ? ORDER BY updated_at DESC");
    $stmt->execute([$user_id]);
}
$notes = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang chủ - Ghi chú</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header-actions">
            <h2>Xin chào, <?php echo htmlspecialchars($_SESSION['username']); ?></h2>
            <a href="logout.php" class="btn btn-secondary">Đăng xuất</a>
        </div>

        <div class="search-box">
            <form method="GET" action="index.php">
                <input type="text" name="keyword" placeholder="Nhập từ khóa tìm kiếm..." value="<?php echo htmlspecialchars($keyword); ?>">
                <button type="submit">Tìm kiếm</button>
                <?php if (!empty($keyword)): ?>
                    <a href="index.php" class="btn btn-secondary">Xóa tìm kiếm</a>
                <?php endif; ?>
            </form>
        </div>

        <a href="create.php" class="btn">Thêm ghi chú mới</a>

        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'created'): ?>
            <div class="alert alert-success" style="margin-top: 15px;">Đã thêm ghi chú thành công.</div>
        <?php endif; ?>
        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'updated'): ?>
            <div class="alert alert-success" style="margin-top: 15px;">Đã cập nhật ghi chú thành công.</div>
        <?php endif; ?>
        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
            <div class="alert alert-success" style="margin-top: 15px;">Đã xóa ghi chú thành công.</div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Tiêu đề</th>
                    <th>Ngày cập nhật</th>
                    <th width="200">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($notes) > 0): ?>
                    <?php $stt = 1; foreach ($notes as $note): ?>
                        <tr>
                            <td><?php echo $stt++; ?></td>
                            <td><?php echo htmlspecialchars($note['title']); ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($note['updated_at'])); ?></td>
                            <td>
                                <a href="view.php?id=<?php echo $note['id']; ?>">Xem</a> | 
                                <a href="edit.php?id=<?php echo $note['id']; ?>">Sửa</a> | 
                                <a href="delete.php?id=<?php echo $note['id']; ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa?');">Xóa</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align: center;">Chưa có ghi chú nào.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
