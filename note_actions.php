<?php
session_start();

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?msg=" . urlencode("Vui lòng đăng nhập để thực hiện tác vụ.") . "&type=error");
    exit;
}

require_once 'db.php';

$user_id = $_SESSION['user_id'];
$allowed_colors = ['default', 'red', 'orange', 'yellow', 'green', 'blue', 'purple', 'pink'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // ==========================================
    // CREATE NOTE
    // ==========================================
    if ($action === 'create') {
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $color = trim($_POST['color'] ?? 'default');

        if (!in_array($color, $allowed_colors)) {
            $color = 'default';
        }

        if (empty($title)) {
            header("Location: index.php?msg=" . urlencode("Tiêu đề ghi chú không được để trống!") . "&type=error");
            exit;
        }

        try {
            $stmt = $pdo->prepare("INSERT INTO notes (user_id, title, content, color) VALUES (:user_id, :title, :content, :color)");
            $stmt->execute([
                'user_id' => $user_id,
                'title' => $title,
                'content' => $content,
                'color' => $color
            ]);

            header("Location: index.php?msg=" . urlencode("Đã thêm ghi chú mới!") . "&type=success");
            exit;
        } catch (PDOException $e) {
            header("Location: index.php?msg=" . urlencode("Lỗi hệ thống: " . $e->getMessage()) . "&type=error");
            exit;
        }
    }

    // ==========================================
    // UPDATE NOTE
    // ==========================================
    elseif ($action === 'update') {
        $note_id = intval($_POST['id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $color = trim($_POST['color'] ?? 'default');

        if (!in_array($color, $allowed_colors)) {
            $color = 'default';
        }

        if (empty($title)) {
            header("Location: index.php?msg=" . urlencode("Tiêu đề ghi chú không được để trống!") . "&type=error");
            exit;
        }

        if ($note_id <= 0) {
            header("Location: index.php?msg=" . urlencode("Ghi chú không hợp lệ!") . "&type=error");
            exit;
        }

        try {
            // Verify ownership
            $stmt = $pdo->prepare("SELECT id FROM notes WHERE id = :id AND user_id = :user_id");
            $stmt->execute(['id' => $note_id, 'user_id' => $user_id]);
            if (!$stmt->fetch()) {
                header("Location: index.php?msg=" . urlencode("Bạn không có quyền chỉnh sửa ghi chú này!") . "&type=error");
                exit;
            }

            // Perform update
            $stmt = $pdo->prepare("UPDATE notes SET title = :title, content = :content, color = :color WHERE id = :id");
            $stmt->execute([
                'title' => $title,
                'content' => $content,
                'color' => $color,
                'id' => $note_id
            ]);

            header("Location: index.php?msg=" . urlencode("Đã cập nhật ghi chú!") . "&type=success");
            exit;
        } catch (PDOException $e) {
            header("Location: index.php?msg=" . urlencode("Lỗi hệ thống: " . $e->getMessage()) . "&type=error");
            exit;
        }
    }

    // ==========================================
    // DELETE NOTE
    // ==========================================
    elseif ($action === 'delete') {
        $note_id = intval($_POST['id'] ?? 0);

        if ($note_id <= 0) {
            header("Location: index.php?msg=" . urlencode("Ghi chú không hợp lệ!") . "&type=error");
            exit;
        }

        try {
            // Verify ownership
            $stmt = $pdo->prepare("SELECT id FROM notes WHERE id = :id AND user_id = :user_id");
            $stmt->execute(['id' => $note_id, 'user_id' => $user_id]);
            if (!$stmt->fetch()) {
                header("Location: index.php?msg=" . urlencode("Bạn không có quyền xóa ghi chú này!") . "&type=error");
                exit;
            }

            // Perform delete
            $stmt = $pdo->prepare("DELETE FROM notes WHERE id = :id");
            $stmt->execute(['id' => $note_id]);

            header("Location: index.php?msg=" . urlencode("Đã xóa ghi chú!") . "&type=success");
            exit;
        } catch (PDOException $e) {
            header("Location: index.php?msg=" . urlencode("Lỗi hệ thống: " . $e->getMessage()) . "&type=error");
            exit;
        }
    }
}

// Redirect back if accessed directly or invalid action
header("Location: index.php");
exit;
?>
