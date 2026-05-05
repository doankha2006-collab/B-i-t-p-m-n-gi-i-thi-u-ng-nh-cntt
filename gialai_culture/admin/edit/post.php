<?php 
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit(); }
include '../config/db.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) die("Không tìm thấy bài viết");

if ($_POST) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $category = $_POST['category'];
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));

    $image = $post['image']; // Giữ ảnh cũ
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target = "../uploads/" . time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        $image = $target;
    }

    $stmt = $pdo->prepare("UPDATE posts SET title=?, slug=?, content=?, image=?, category=? WHERE id=?");
    $stmt->execute([$title, $slug, $content, $image, $category, $id]);

    header("Location: posts.php?updated=1");
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa bài viết</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js"></script>
    <script>tinymce.init({ selector: '#content', height: 500 });</script>
</head>
<body>
<div class="container mt-4">
    <h2>Sửa bài viết</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="title" value="<?= htmlspecialchars($post['title']) ?>" class="form-control mb-3" required>
        <select name="category" class="form-control mb-3">
            <option value="Lễ hội" <?= $post['category']=='Lễ hội'?'selected':'' ?>>Lễ hội</option>
            <option value="Dân tộc" <?= $post['category']=='Dân tộc'?'selected':'' ?>>Dân tộc</option>
            <option value="Ẩm thực" <?= $post['category']=='Ẩm thực'?'selected':'' ?>>Ẩm thực</option>
        </select>
        <input type="file" name="image" class="form-control mb-3">
        <?php if($post['image']): ?><img src="<?= $post['image'] ?>" width="200"><br><?php endif; ?>
        <textarea name="content" id="content"><?= htmlspecialchars($post['content']) ?></textarea>
        <button type="submit" class="btn btn-success mt-3">Cập nhật bài viết</button>
    </form>
</div>
</body>
</html>