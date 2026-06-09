<?php 
session_start();
include("db.php");

// 1. Kiểm tra quyền truy cập
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'giaovien') {
    header("Location: /ql_hs/index.php");
    exit();
}

include("header.php"); 
include("../sidebar.php"); // Đảm bảo nhúng sidebar để giao diện khớp

/* ===================== LOGIC XỬ LÝ (Giữ nguyên của bạn) ===================== */
// ... (Phần code PHP xử lý Thêm/Xóa/Sửa của bạn giữ nguyên) ...

// Lấy thông báo trạng thái từ URL
$success = "";
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'added') $success = "Đã kích hoạt niên khóa mới thành công!";
    if ($_GET['status'] == 'updated') $success = "Cập nhật thông tin niên khóa thành công!";
    if ($_GET['status'] == 'deleted') $success = "Đã gỡ bỏ niên khóa khỏi hệ thống.";
}
?>

<div class="main-content" style="margin-left: 260px; min-height: 100vh; background: #f8fafc;">
    <div class="container-fluid px-4 py-3">
        
        <div class="d-flex justify-content-between align-items-center mb-4 mt-2">
            <div>
                <h4 class="fw-bold m-0 text-dark">
                    <i class="fas fa-calendar-check text-success me-2"></i>QUẢN LÝ NIÊN KHÓA
                </h4>
                <p class="text-muted small m-0 mt-1">Thiết lập dòng thời gian học thuật cho toàn hệ thống</p>
            </div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb m-0 small">
                    <li class="breadcrumb-item"><a href="../index.php" class="text-decoration-none">Trang chủ</a></li>
                    <li class="breadcrumb-item active">Năm học</li>
                </ol>
            </nav>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show">
                <i class="fas fa-exclamation-triangle me-2"></i> <?= $error ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i> <?= $success ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-xl-4">
                <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
                    <div class="card-header bg-white py-3 border-bottom-0">
                        <h6 class="fw-bold m-0 <?= $sua ? 'text-warning' : 'text-success' ?>">
                            <i class="fas <?= $sua ? 'fa-edit' : 'fa-plus-circle' ?> me-2"></i>
                            <?= $sua ? 'CẬP NHẬT NIÊN KHÓA' : 'TẠO NIÊN KHÓA MỚI' ?>
                        </h6>
                    </div>
                    <div class="card-body p-4 pt-2">
                        <form method="post">
                            <input type="hidden" name="id_nam" value="<?= $sua ? $row['id_nam'] : '' ?>">
                            
                            <div class="mb-4">
                                <label class="small fw-bold mb-2 text-muted">TÊN NĂM HỌC</label>
                                <input type="text" name="ten_nam_hoc" class="form-control form-control-lg fs-6 shadow-none" 
                                       placeholder="Ví dụ: 2025-2026" 
                                       value="<?= $sua ? $row['ten_nam_hoc'] : '' ?>" required>
                                <div class="form-text mt-2 small">
                                    <i class="fas fa-info-circle me-1"></i> Định dạng chuẩn: <b>YYYY-YYYY</b>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" name="<?= $sua ? 'capnhat' : 'them' ?>" 
                                        class="btn <?= $sua ? 'btn-warning text-white' : 'btn-success' ?> fw-bold py-2 shadow-sm">
                                    <i class="fas <?= $sua ? 'fa-save' : 'fa-check' ?> me-2"></i>
                                    <?= $sua ? 'LƯU THÔNG TIN' : 'KÍCH HOẠT NGAY' ?>
                                </button>
                                <?php if($sua): ?>
                                    <a href="nam_hoc.php" class="btn btn-light border btn-sm py-2">Hủy thao tác</a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-xl-8">
                <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 text-nowrap">
                            <thead class="bg-light">
                                <tr class="small text-muted text-uppercase fw-bold">
                                    <th class="ps-4 py-3">ID Hệ thống</th>
                                    <th>Niên khóa</th>
                                    <th class="text-center">Quản lý</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $rs = mysqli_query($conn, "SELECT * FROM nam_hoc ORDER BY ten_nam_hoc DESC");
                                if ($rs && mysqli_num_rows($rs) > 0) {
                                    while ($r = mysqli_fetch_assoc($rs)) {
                                ?>
                                <tr>
                                    <td class="ps-4">
                                        <span class="badge bg-light text-secondary border">#<?= $r['id_nam'] ?></span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-success-subtle text-success rounded-3 p-2 me-3">
                                                <i class="fas fa-calendar-alt"></i>
                                            </div>
                                            <span class="fw-bold text-dark fs-6"><?= $r['ten_nam_hoc'] ?></span>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group shadow-sm">
                                            <a href="nam_hoc.php?sua=<?= $r['id_nam'] ?>" class="btn btn-white btn-sm text-primary" title="Sửa">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="nam_hoc.php?xoa=<?= $r['id_nam'] ?>" 
                                               onclick="return confirm('Cảnh báo: Việc xóa niên khóa có thể làm ảnh hưởng đến các lớp học liên quan. Tiếp tục?')" 
                                               class="btn btn-white btn-sm text-danger" title="Xóa">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php } } else { ?>
                                    <tr><td colspan="3" class="text-center py-5 text-muted small">Chưa có niên khóa nào.</td></tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .btn-white { background: #fff; border: 1px solid #dee2e6; }
    .btn-white:hover { background: #f8f9fa; }
    .form-control:focus { border-color: #198754; box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.1); }
</style>

<?php include("footer.php"); ?>