<?php 
include 'config/db.php';
$page_title = "Trang chủ - Văn Hóa Gia Lai";

// Thông báo chào mừng khi đăng nhập thành công
$welcome = '';
if (isset($_GET['login']) && $_GET['login'] == 'success') {
    $welcome = "🎉 Đăng nhập thành công! Chào mừng <strong>" . htmlspecialchars($_SESSION['user'] ?? 'Bạn') . "</strong>";
}
?>

<?php include 'includes/header.php'; ?>

<!-- Thông báo chào mừng -->
<?php if($welcome): ?>
    <div class="alert alert-success text-center mx-3 mt-3">
        <?= $welcome ?>
    </div>
<?php endif; ?>

<!-- Hero Banner -->
<div class="hero text-white text-center d-flex align-items-center" 
     style="height: 85vh; background: linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)), url('assets/images/banner-gialai.jpg') center/cover no-repeat;">
    <div class="container">
        <h1 class="display-3 fw-bold">Khám Phá Văn Hóa Gia Lai</h1>
        <p class="lead fs-4 mb-4">Sắc màu Tây Nguyên - Di sản Bahnar & Jrai</p>
        <a href="about.php" class="btn btn-warning btn-lg px-5 py-3">Khám phá ngay</a>
    </div>
</div>

<div class="container my-5">
    <h2 class="text-center mb-5">Đặc Sắc Văn Hóa Gia Lai</h2>
    <div class="row g-4">
        <!-- Có thể thêm các card sau -->
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <h5>Nhà Rông</h5>
                    <p>Biểu tượng văn hóa Tây Nguyên</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <h5>Cồng Chiêng</h5>
                    <p>Di sản văn hóa phi vật thể của nhân loại</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <h5>Lễ Hội Đâm Trâu</h5>
                    <p>Lễ hội lớn nhất của người Jrai - Bahnar</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>