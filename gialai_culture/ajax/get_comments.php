<?php
include '../config/db.php';

header('Content-Type: application/json');

$post_id = $_GET['post_id'] ?? 0;

if (!$post_id) {
    echo json_encode([]);
    exit();
}

$stmt = $pdo->prepare("
    SELECT c.*, u.username 
    FROM comments c 
    JOIN users u ON c.user_id = u.id 
    WHERE c.post_id = ? 
    ORDER BY c.created_at DESC
");
$stmt->execute([$post_id]);
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($comments);
?>