<?php 
session_start();
include 'config/db.php';

$page_title = "Văn Hóa Gia Lai - Sắc Màu Tây Nguyên";
$fixed_post_id = 999; // ID đặc biệt cho trang About
?>

<?php include 'includes/header.php'; ?>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <article class="card shadow-sm border-0">
                
                <img src="assets/images/banner-gialai.jpg" class="card-img-top" style="max-height: 450px; object-fit: cover;" alt="Văn Hóa Gia Lai">

                <div class="card-body p-4">
                    <h1 class="fs-2 fw-bold text-center mb-4">Văn Hóa Gia Lai - Sắc Màu Tây Nguyên</h1>
                    <p class="text-center text-muted mb-5">Di sản Bahnar - Jrai | Plei Kou Der</p>

                    <!-- Nội dung chính -->
                    <div class="content my-5 fs-5 lh-lg">
                        <h3>Lịch sử &amp; Con người</h3>
                        <p>Gia Lai là vùng đất của các dân tộc Bahnar, Jrai, Ê Đê, M’Nông... Nơi đây từng mang tên <strong>Plei Kou Der</strong> thời Bình Định cũ.</p>
                        <p>Người dân Gia Lai nổi tiếng với tinh thần đoàn kết, văn hóa cộng đồng và hệ thống <strong>Nhà Rông</strong> – biểu tượng quyền lực và tinh thần làng.</p>

                        <h3 class="mt-5">🎉 Các Lễ Hội Nổi Bật</h3>
                        <ul>
                            <li><strong>Lễ hội Đâm Trâu</strong> - Lễ hội lớn nhất và thiêng liêng của người Jrai và Bahnar.</li>
                            <li><strong>Lễ hội Cơm Mới</strong> - Tết Nguyên Đán của người Bahnar.</li>
                            <li><strong>Lễ Bỏ Mả</strong> - Nghi lễ tiễn đưa người đã khuất.</li>
                        </ul>

                        <h3 class="mt-5">🎵 Nghệ Thuật Cồng Chiêng</h3>
                        <p>Gia Lai là một trong những cái nôi của văn hóa cồng chiêng Tây Nguyên. Năm 2005, Không gian văn hóa cồng chiêng Tây Nguyên được UNESCO công nhận là Di sản Văn hóa Phi vật thể của Nhân loại.</p>

                        <h3 class="mt-5">🍲 Ẩm Thực Đặc Sắc</h3>
                        <p>Cơm lam, Gà nướng cơm lam, Thịt nai khô, Cà đắng, Rượu Cần...</p>
                    </div>

                    <!-- Like & Share -->
                    <div class="d-flex justify-content-between border-top border-bottom py-3 my-4" style="font-size: 1.1rem;">
                        <button onclick="likePost(<?= $fixed_post_id ?>)" id="like-btn" 
                                class="btn btn-light d-flex align-items-center gap-2 flex-grow-1 justify-content-center">
                            <span id="like-icon">❤️</span> 
                            <span id="like-count">0</span> Thích
                        </button>
                        
                        <button onclick="sharePost()" 
                                class="btn btn-light d-flex align-items-center gap-2 flex-grow-1 justify-content-center">
                            📤 Chia sẻ
                        </button>
                    </div>

                    <!-- Comment -->
                    <h5 class="mb-3">💬 Bình luận <span id="comment-count" class="text-muted">(0)</span></h5>
                    <div id="comments-list" class="mb-4"></div>

                    <?php if(isset($_SESSION['user'])): ?>
                    <div class="d-flex gap-3">
                        <div class="flex-shrink-0">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:45px;height:45px;">👤</div>
                        </div>
                        <div class="flex-grow-1">
                            <textarea id="comment-text" class="form-control" rows="3" placeholder="Viết bình luận của bạn..."></textarea>
                            <div class="text-end mt-2">
                                <button onclick="postComment(<?= $fixed_post_id ?>)" class="btn btn-primary px-5">Đăng</button>
                            </div>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-info text-center">
                        Vui lòng <a href="login.php">đăng nhập</a> để bình luận.
                    </div>
                    <?php endif; ?>
                </div>
            </article>
        </div>
    </div>
</div>

<script>
// Like, Comment, Load Comments (giống như trước)
async function likePost(postId) {
    const res = await fetch('ajax/like.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ post_id: postId })
    });
    const data = await res.json();
    document.getElementById('like-count').textContent = data.likes;
    document.getElementById('like-icon').textContent = data.liked ? '❤️' : '♡';
}

async function postComment(postId) {
    const text = document.getElementById('comment-text').value.trim();
    if (!text) return;
    const res = await fetch('ajax/comment.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ post_id: postId, content: text })
    });
    const data = await res.json();
    if (data.success) {
        loadComments(postId);
        document.getElementById('comment-text').value = '';
    }
}

async function loadComments(postId) {
    const res = await fetch(`ajax/get_comments.php?post_id=${postId}`);
    const comments = await res.json();
    let html = '';
    comments.forEach(c => {
        html += `
            <div class="d-flex gap-3 mb-3">
                <div class="flex-shrink-0">
                    <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;">👤</div>
                </div>
                <div class="flex-grow-1">
                    <div class="bg-light rounded-3 p-3">
                        <strong>${c.username}</strong><br>
                        ${c.content}
                    </div>
                    <small class="text-muted">${c.created_at}</small>
                </div>
            </div>`;
    });
    document.getElementById('comments-list').innerHTML = html || '<p class="text-muted text-center">Chưa có bình luận nào. Hãy là người đầu tiên!</p>';
    document.getElementById('comment-count').textContent = `(${comments.length})`;
}

loadComments(<?= $fixed_post_id ?>);
</script>

<?php include 'includes/footer.php'; ?>