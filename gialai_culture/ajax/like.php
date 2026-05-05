<?php
session_start();
include '../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Chưa đăng nhập']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$post_id = $data['post_id'] ?? 0;
$user_id = $_SESSION['user_id'];

if (!$post_id) {
    echo json_encode(['error' => 'Thiếu dữ liệu']);
    exit();
}

// Kiểm tra đã like chưa
$stmt = $pdo->prepare("SELECT id FROM post_likes WHERE post_id = ? AND user_id = ?");
$stmt->execute([$post_id, $user_id]);
$liked = $stmt->rowCount() > 0;

if ($liked) {
    // Bỏ like
    $pdo->prepare("DELETE FROM post_likes WHERE post_id = ? AND user_id = ?")->execute([$post_id, $user_id]);
} else {
    // Thêm like
    $pdo->prepare("INSERT INTO post_likes (post_id, user_id) VALUES (?, ?)")->execute([$post_id, $user_id]);
}

// Đếm tổng like
$stmt = $pdo->prepare("SELECT COUNT(*) FROM post_likes WHERE post_id = ?");
$stmt->execute([$post_id]);
$likes = $stmt->fetchColumn();

echo json_encode([
    'likes' => $likes,
    'liked' => !$liked
]);
?>