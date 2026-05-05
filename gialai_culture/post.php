<?php 
session_start();
include 'config/db.php';

if(!isset($_GET['slug'])) die("Không tìm thấy bài viết");

$slug = $_GET['slug'];
$stmt = $pdo->prepare("SELECT * FROM posts WHERE slug = ?");
$stmt->execute([$slug]);
$post = $stmt->fetch();

if(!$post) die("Bài viết không tồn tại");

// Tăng lượt xem
$pdo->prepare("UPDATE posts SET views = views + 1 WHERE id = ?")->execute([$post['id']]);

$page_title = $post['title'];
include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <article class="card shadow-sm border-0">
                <?php if($post['image']): ?>
                    <img src="<?= htmlspecialchars($post['image']) ?>" class="card-img-top" style="max-height: 500px; object-fit: cover;" alt="">
                <?php endif; ?>
                
                <div class="card-body p-4">
                    <h1 class="fs-2 fw-bold"><?= htmlspecialchars($post['title']) ?></h1>
                    <small class="text-muted">
                        Ngày đăng: <?= date('d/m/Y H:i', strtotime($post['created_at'])) ?> • 
                        <?= number_format($post['views']) ?> lượt xem
                    </small>

                    <div class="content my-4 fs-5 lh-lg">
                        <?= $post['content'] ?>
                    </div>

                    <!-- Phần Reaction - Giống Facebook -->
                    <div class="border-top border-bottom py-2 mb-3 d-flex align-items-center" style="font-size: 1.1rem;">
                        <button onclick="likePost(<?= $post['id'] ?>)" id="like-btn" 
                                class="btn btn-light d-flex align-items-center gap-2 flex-grow-1 justify-content-center">
                            <span id="like-icon">❤️</span> 
                            <span id="like-count">0</span> Thích
                        </button>
                        
                        <button onclick="sharePost()" 
                                class="btn btn-light d-flex align-items-center gap-2 flex-grow-1 justify-content-center">
                            📤 Chia sẻ
                        </button>
                    </div>

                    <!-- Comment Section -->
                    <h5 class="mb-3">💬 Bình luận <span id="comment-count" class="text-muted">(0)</span></h5>
                    
                    <!-- Danh sách comment -->
                    <div id="comments-list" class="mb-4"></div>

                    <!-- Form comment -->
                    <?php if(isset($_SESSION['user'])): ?>
                    <div class="d-flex gap-3">
                        <div class="flex-shrink-0">
                            <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                                👤
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <textarea id="comment-text" class="form-control" rows="2" 
                                placeholder="Viết bình luận công khai..." style="resize: none;"></textarea>
                            <div class="text-end mt-2">
                                <button onclick="postComment(<?= $post['id'] ?>)" 
                                        class="btn btn-primary px-4">Đăng</button>
                            </div>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-warning text-center">
                        Vui lòng <a href="login.php" class="text-decoration-underline">đăng nhập</a> để bình luận.
                    </div>
                    <?php endif; ?>
                </div>
            </article>
        </div>
    </div>
</div>

<script>
// Like Post
async function likePost(postId) {
    const res = await fetch('ajax/like.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ post_id: postId })
    });
    const data = await res.json();
    
    document.getElementById('like-count').textContent = data.likes;
    const icon = document.getElementById('like-icon');
    icon.textContent = data.liked ? '❤️' : '♡';
}

// Post Comment
async function postComment(postId) {
    const text = document.getElementById('comment-text').value.trim();
    if (!text) return alert("Vui lòng nhập bình luận!");

    const res = await fetch('ajax/comment.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ post_id: postId, content: text })
    });
    const data = await res.json();
    
    if (data.success) {
        loadComments(postId);
        document.getElementById('comment-text').value = '';
    } else {
        alert(data.message || "Có lỗi xảy ra");
    }
}

// Load Comments
async function loadComments(postId) {
    const res = await fetch(`ajax/get_comments.php?post_id=${postId}`);
    const comments = await res.json();
    
    let html = '';
    comments.forEach(c => {
        html += `
            <div class="d-flex gap-3 mb-4">
                <div class="flex-shrink-0">
                    <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                        👤
                    </div>
                </div>
                <div class="flex-grow-1">
                    <div class="bg-light rounded-3 p-3">
                        <strong>${c.username}</strong><br>
                        <span>${c.content}</span>
                    </div>
                    <small class="text-muted ms-3">${c.created_at}</small>
                </div>
            </div>`;
    });
    
    document.getElementById('comments-list').innerHTML = html || '<p class="text-muted">Chưa có bình luận nào. Hãy là người đầu tiên!</p>';
    document.getElementById('comment-count').textContent = `(${comments.length})`;
}

// Load khi vào trang
loadComments(<?= $post['id'] ?>);
</script>

<?php include 'includes/footer.php'; ?>