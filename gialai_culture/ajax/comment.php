<?php
session_start();
include '../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Chưa đăng nhập']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$post_id = $data['post_id'] ?? 0;
$content = trim($data['content'] ?? '');

if (!$post_id || empty($content)) {
    echo json_encode(['success' => false, 'message' => 'Dữ liệu không hợp lệ']);
    exit();
}

$stmt = $pdo->prepare("INSERT INTO comments (post_id, user_id, content) VALUES (?, ?, ?)");
$success = $stmt->execute([$post_id, $_SESSION['user_id'], $content]);

echo json_encode([
    'success' => $success,
    'message' => $success ? 'Bình luận thành công' : 'Lỗi khi đăng bình luận'
]);
?>