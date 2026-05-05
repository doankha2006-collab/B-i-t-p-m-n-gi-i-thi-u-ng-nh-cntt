<?php 
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit(); }
include '../config/db.php';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Bài viết</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 bg-dark text-white min-vh-100 p-3">
            <?php include 'sidebar.php'; ?> <!-- Bạn có thể tách sidebar riêng -->
        </div>
        <div class="col-md-10 p-4">
            <h2>Quản lý Bài viết <a href="add-post.php" class="btn btn-success float-end">+ Thêm bài mới</a></h2>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tiêu đề</th>
                        <th>Danh mục</th>
                        <th>Ngày đăng</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                $stmt = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC");
                while($row = $stmt->fetch()): 
                ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['title']) ?></td>
                        <td><?= $row['category'] ?></td>
                        <td><?= $row['created_at'] ?></td>
                        <td>
                            <a href="edit-post.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Sửa</a>
                            <a href="delete-post.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Xóa bài này?')">Xóa</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>