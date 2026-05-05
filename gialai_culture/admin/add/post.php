<?php 
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit(); }
include '../config/db.php';

if ($_POST) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $category = $_POST['category'];
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));

    // Xử lý upload ảnh
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target = "../uploads/" . time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        $image = $target;
    }

    $stmt = $pdo->prepare("INSERT INTO posts (title, slug, content, image, category) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$title, $slug, $content, $image, $category]);

    header("Location: posts.php?success=1");
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm bài viết</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        tinymce.init({ selector: '#content', height: 500 });
    </script>
</head>
<body>
<div class="container mt-4">
    <h2>Thêm bài viết mới</h2>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Tiêu đề</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Danh mục</label>
            <select name="category" class="form-control">
                <option value="Lễ hội">Lễ hội</option>
                <option value="Dân tộc">Dân tộc</option>
                <option value="Ẩm thực">Ẩm thực</option>
                <option value="Di sản">Di sản</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Ảnh đại diện</label>
            <input type="file" name="image" class="form-control">
        </div>
        <div class="mb-3">
            <label>Nội dung</label>
            <textarea name="content" id="content"></textarea>
        </div>
        <button type="submit" class="btn btn-success">Đăng bài</button>
    </form>
</div>
</body>
</html>