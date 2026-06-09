<?php 
session_start();
include 'db.php'; 

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'giaovien') {
    header("Location: /ql_hs/index.php");
    exit();
}

include 'header.php'; 
include '../sidebar.php'; // Nhúng sidebar chung của hệ thống
?>

<div class="main-content" style="margin-left: 260px; min-height: 100vh; background: #f4f7fe;">
    <div class="container-fluid px-4">
        
        <div class="d-flex justify-content-between align-items-center mb-4 mt-4 pt-2">
            <div>
                <h4 class="fw-bold m-0 text-dark">
                    <i class="fas fa-layer-group text-primary me-2"></i>CHƯƠNG TRÌNH ĐÀO TẠO
                </h4>
                <p class="text-muted small m-0 mt-1">Cấu hình hệ số tính điểm và cấp độ học thuật cho từng môn học</p>
            </div>
            <div class="d-flex gap-2">
                <a href="mon_hoc.php" class="btn btn-primary shadow-sm px-3">
                    <i class="fas fa-plus-circle me-1"></i> Thiết lập môn
                </a>
                <button onclick="window.print()" class="btn btn-white bg-white border shadow-sm">
                    <i class="fas fa-print"></i>
                </button>
            </div>
        </div>

        <div class="row">
            <?php 
            // Truy vấn lấy dữ liệu môn học
            $sql = "SELECT * FROM mon_hoc ORDER BY ten_mon ASC";
            $res = mysqli_query($conn, $sql);
            
            if ($res && mysqli_num_rows($res) > 0) {
                while($r = mysqli_fetch_assoc($res)) {
                    // Xử lý logic hiển thị
                    $trinh_do = $r['trinh_do'] ?? 'Cơ bản';
                    $he_so = $r['he_so_mon'] ?? 1;
                    $is_pro = ($trinh_do == 'Nâng cao');
                    
                    $color = $is_pro ? '#ef4444' : '#3b82f6'; // Màu sắc hiện đại
                    $bg_soft = $is_pro ? 'rgba(239, 68, 68, 0.1)' : 'rgba(59, 130, 246, 0.1)';
            ?>
            <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                <div class="card border-0 shadow-sm h-100 card-hover-effect" style="border-radius: 15px; overflow: hidden;">
                    <div style="height: 4px; background: <?= $color ?>;"></div>
                    
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="p-3 rounded-3" style="background: <?= $bg_soft ?>; color: <?= $color ?>;">
                                <i class="fas <?= $is_pro ? 'fa-rocket' : 'fa-book' ?> fa-lg"></i>
                            </div>
                            <span class="badge" style="background: <?= $bg_soft ?>; color: <?= $color ?>; border: 1px solid <?= $color ?>33;">
                                <?= strtoupper($trinh_do) ?>
                            </span>
                        </div>

                        <h5 class="fw-bold text-dark mb-1"><?= $r['ten_mon'] ?></h5>
                        <p class="text-muted small mb-4">Mã định danh: <code class="text-primary fw-bold"><?= $r['ma_mon'] ?></code></p>
                        
                        <div class="row g-0 py-3 border-top border-bottom mb-3" style="border-style: dashed !important;">
                            <div class="col-6 border-end">
                                <span class="d-block text-uppercase text-muted" style="font-size: 10px; font-weight: 700;">Hệ số tính điểm</span>
                                <span class="fs-4 fw-bold text-dark">x<?= $he_so ?></span>
                            </div>
                            <div class="col-6 ps-3">
                                <span class="d-block text-uppercase text-muted" style="font-size: 10px; font-weight: 700;">Tình trạng</span>
                                <span class="small fw-bold text-success d-flex align-items-center mt-1">
                                    <span class="p-1 bg-success rounded-circle me-1" style="width: 6px; height: 6px;"></span> Hoạt động
                                </span>
                            </div>
                        </div>

                        <a href="monhoc_chitiet.php?id=<?= $r['ma_mon'] ?>" class="btn btn-light w-100 btn-sm fw-bold py-2">
                            <i class="fas fa-search-plus me-1 opacity-50"></i> Xem phân công
                        </a>
                    </div>
                </div>
            </div>
            <?php 
                } 
            } else {
                echo "<div class='col-12 text-center py-5 bg-white rounded-3 shadow-sm'>
                        <img src='https://cdn-icons-png.flaticon.com/512/7486/7486744.png' width='80' class='mb-3 opacity-25'>
                        <h5 class='text-muted'>Chưa có môn học nào được thiết lập</h5>
                        <a href='mon_hoc.php' class='btn btn-primary btn-sm mt-2 px-4'>Tạo ngay</a>
                      </div>";
            }
            ?>
        </div>
    </div>
</div>

<style>
.card-hover-effect {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.card-hover-effect:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important;
}
@media print {
    .sidebar, .btn, .breadcrumb, .main-content { margin-left: 0 !important; }
    .card-hover-effect { border: 1px solid #ccc !important; box-shadow: none !important; }
}
</style>

<?php include 'footer.php'; ?>