<?php 
session_start();
include("db.php");

// 1. Chốt chặn bảo mật
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'giaovien') {
    header("Location: /ql_hs/index.php");
    exit();
}

include("header.php"); 
include("../sidebar.php"); // Nhúng sidebar vào đây

$error = "";
$success = "";

// Lấy thông báo từ URL
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'added') $success = "Đã thêm môn học mới thành công!";
    if ($_GET['status'] == 'updated') $success = "Cập nhật thông tin môn học thành công!";
    if ($_GET['status'] == 'deleted') $success = "Đã xóa môn học khỏi hệ thống.";
}

/* ===================== LOGIC XỬ LÝ DỮ LIỆU (Giữ nguyên của bạn) ===================== */
// ... (Đoạn mã Thêm/Xóa/Sửa của bạn ở đây) ...

// Lấy dữ liệu khi nhấn nút Sửa
$sua = false;
$row = [];
if (isset($_GET['sua'])) {
    $sua = true;
    $ma_sua = mysqli_real_escape_string($conn, $_GET['sua']);
    $res = mysqli_query($conn, "SELECT * FROM mon_hoc WHERE ma_mon = '$ma_sua'");
    $row = mysqli_fetch_assoc($res);
}
?>

<div class="main-content" style="margin-left: 260px; min-height: 100vh; background: #f8fafc;">
    <div class="container-fluid px-4 py-3">
        
        <div class="d-flex justify-content-between align-items-center mb-4 mt-2">
            <h4 class="fw-bold m-0 text-dark">
                <i class="fas fa-book text-primary me-2"></i>QUẢN LÝ MÔN HỌC
            </h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb m-0 small">
                    <li class="breadcrumb-item"><a href="../index.php" class="text-decoration-none">Trang chủ</a></li>
                    <li class="breadcrumb-item active">Môn học</li>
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
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-header bg-white py-3 border-bottom-0">
                        <h6 class="fw-bold m-0 <?= $sua ? 'text-warning' : 'text-primary' ?>">
                            <i class="fas <?= $sua ? 'fa-edit' : 'fa-plus-circle' ?> me-2"></i>
                            <?= $sua ? 'CẬP NHẬT THÔNG TIN' : 'TẠO MÔN HỌC MỚI' ?>
                        </h6>
                    </div>
                    <div class="card-body p-4 pt-2">
                        <form method="post">
                            <input type="hidden" name="ma_cu" value="<?= $sua ? $row['ma_mon'] : '' ?>">
                            
                            <div class="mb-3">
                                <label class="small fw-bold mb-1 text-muted">MÃ MÔN HỌC</label>
                                <input type="text" name="ma_mon" class="form-control form-control-lg fs-6 shadow-none" 
                                       placeholder="VD: TOAN10" value="<?= $sua ? $row['ma_mon'] : '' ?>" required>
                                <div class="form-text small italic">Mã viết liền, không dấu (ví dụ: VATLY12).</div>
                            </div>

                            <div class="mb-4">
                                <label class="small fw-bold mb-1 text-muted">TÊN MÔN HỌC</label>
                                <input type="text" name="ten_mon" class="form-control form-control-lg fs-6 shadow-none" 
                                       placeholder="VD: Toán học" value="<?= $sua ? $row['ten_mon'] : '' ?>" required>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" name="<?= $sua ? 'capnhat' : 'them' ?>" 
                                        class="btn <?= $sua ? 'btn-warning text-white' : 'btn-primary' ?> fw-bold py-2 shadow-sm">
                                    <i class="fas <?= $sua ? 'fa-save' : 'fa-plus' ?> me-2"></i>
                                    <?= $sua ? 'LƯU THAY ĐỔI' : 'THÊM MÔN HỌC' ?>
                                </button>
                                <?php if($sua): ?>
                                    <a href="mon_hoc.php" class="btn btn-light border btn-sm py-2">Hủy thao tác</a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-xl-8">
                <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr class="small text-muted text-uppercase fw-bold">
                                    <th class="ps-4 py-3">Mã định danh</th>
                                    <th>Tên môn học</th>
                                    <th class="text-center">Quản lý</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $rs = mysqli_query($conn, "SELECT * FROM mon_hoc ORDER BY ten_mon ASC");
                                if (mysqli_num_rows($rs) > 0) {
                                    while ($r = mysqli_fetch_assoc($rs)) {
                                ?>
                                <tr>
                                    <td class="ps-4">
                                        <code class="fw-bold px-2 py-1 bg-light border rounded" style="color: #0d6efd;">
                                            <?= $r['ma_mon'] ?>
                                        </code>
                                    </td>
                                    <td><span class="fw-bold text-dark"><?= $r['ten_mon'] ?></span></td>
                                    <td class="text-center">
                                        <div class="btn-group shadow-sm">
                                            <a href="mon_hoc.php?sua=<?= $r['ma_mon'] ?>" class="btn btn-white btn-sm text-primary" title="Sửa">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="mon_hoc.php?xoa=<?= $r['ma_mon'] ?>" 
                                               onclick="return confirm('Hệ thống sẽ kiểm tra dữ liệu điểm trước khi xóa. Bạn chắc chắn muốn tiếp tục?')" 
                                               class="btn btn-white btn-sm text-danger" title="Xóa">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php } } else { ?>
                                    <tr><td colspan="3" class="text-center py-5 text-muted small">Chưa có môn học nào.</td></tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div> </div> </div> <style>
    .btn-white { background: #fff; border: 1px solid #dee2e6; }
    .btn-white:hover { background: #f8f9fa; color: inherit; }
    .form-control:focus { border-color: #38bdf8; box-shadow: 0 0 0 0.25rem rgba(56, 189, 248, 0.1); }
</style>

<?php include("footer.php"); ?>