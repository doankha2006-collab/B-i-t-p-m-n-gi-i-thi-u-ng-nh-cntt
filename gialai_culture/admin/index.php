<?php 
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit(); }
include '../config/db.php';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard - Gia Lai Culture</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 bg-dark text-white min-vh-100 p-3">
            <h4 class="text-center mb-4">🌿 ADMIN</h4>
            <ul class="nav flex-column">
                <li class="nav-item"><a href="index.php" class="nav-link text-white active"><i class="fas fa-home"></i> Dashboard</a></li>
                <li class="nav-item"><a href="posts.php" class="nav-link text-white"><i class="fas fa-newspaper"></i> Quản lý Bài viết</a></li>
                <li class="nav-item"><a href="gallery.php" class="nav-link text-white"><i class="fas fa-images"></i> Gallery</a></li>
                <li class="nav-item"><a href="../index.php" class="nav-link text-white" target="_blank"><i class="fas fa-eye"></i> Xem Website</a></li>
                <li class="nav-item"><a href="logout.php" class="nav-link text-danger"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-4">
            <h2>Dashboard</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h5>Tổng bài viết</h5>
                            <h2><?= $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn() ?></h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>