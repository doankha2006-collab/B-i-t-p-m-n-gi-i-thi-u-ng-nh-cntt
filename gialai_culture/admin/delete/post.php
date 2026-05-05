<?php 
session_start();
if (!isset($_SESSION['admin'])) exit();
include '../config/db.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
$stmt->execute([$id]);

header("Location: posts.php?deleted=1");
?>