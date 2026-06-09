<?php 
session_start();
include 'db.php'; 

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'giaovien') {
    header("Location: /ql_hs/index.php");
    exit();
}

// Giữ nguyên toàn bộ logic xử lý PHP của bạn ở đây...

include 'header.php'; 
include '../sidebar.php'; // Nhúng sidebar để đồng bộ giao diện
?>

<div class="main-content" style="margin-left: 260px; min-height: 100vh; background: #f4f7fe;">
    <div class="container-fluid px-4 py-4">
        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-10">
                
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb small">
                        <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-muted">Hệ thống</a></li>
                        <li class="breadcrumb-item active fw-bold">Thiết lập niên khóa</li>
                    </ol>
                </nav>

                <div class="card card-custom shadow-sm border-0 rounded-4 overflow-hidden bg-white">
                    <div class="card-body p-0">
                        <div class="text-center py-5 border-bottom">
                            <div class="icon-circle bg-light-primary text-primary mb-3 mx-auto shadow-sm">
                                <i class="fas fa-calendar-check fa-2x"></i>
                            </div>
                            <h4 class="fw-bold text-dark mb-1 text-uppercase">Cấu hình thời gian học tập</h4>
                            <p class="text-muted small px-4">Đảm bảo định dạng niên khóa (VD: 2025-2026) chính xác để đồng bộ hóa học bạ điện tử.</p>
                        </div>

                        <div class="p-4 p-lg-5">
                            <?php if($error): ?>
                                <div class="alert alert-danger border-0 shadow-sm mb-4 d-flex align-items-center">
                                    <i class="fas fa-exclamation-circle me-3 fa-lg"></i> <?=$error?>
                                </div>
                            <?php endif; ?>
                            <?php if($success): ?>
                                <div class="alert alert-success border-0 shadow-sm mb-4 d-flex align-items-center">
                                    <i class="fas fa-check-circle me-3 fa-lg"></i> <?=$success?>
                                </div>
                            <?php endif; ?>

                            <form method="POST" action="nam_hoc.php" class="row g-3 p-4 rounded-4 mb-5 border shadow-none <?= $row_edit ? 'bg-light-warning' : 'bg-light' ?>">
                                <input type="hidden" name="id_update" value="<?=$row_edit ? $row_edit['id_nam'] : ''?>">
                                <div class="col-md-8">
                                    <label class="small fw-bold text-secondary mb-1">TÊN NIÊN KHÓA <span class="text-danger">*</span></label>
                                    <input type="text" name="ten_nam" class="form-control form-control-lg border-0 shadow-sm fs-6" 
                                           placeholder="Nhập theo định dạng YYYY-YYYY" required 
                                           value="<?=$row_edit ? $row_edit['ten_nam_hoc'] : ''?>">
                                </div>
                                <div class="col-md-4 d-flex align-items-end">
                                    <button type="submit" class="btn <?= $row_edit ? 'btn-warning text-white' : 'btn-primary' ?> btn-lg w-100 fw-bold shadow-sm">
                                        <i class="fas <?=$row_edit ? 'fa-save' : 'fa-plus'?> me-2"></i>
                                        <?=$row_edit ? 'CẬP NHẬT' : 'KHỞI TẠO'?>
                                    </button>
                                </div>
                                <?php if($row_edit): ?>
                                    <div class="col-12 text-center mt-2">
                                        <a href="nam_hoc.php" class="btn btn-sm btn-link text-muted text-decoration-none">
                                            <i class="fas fa-times me-1"></i> Hủy bỏ và quay lại thêm mới
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </form>

                            <div class="d-flex align-items-center mb-4">
                                <h6 class="text-dark text-uppercase small fw-bold m-0 flex-grow-1">
                                    <i class="fas fa-list-ul me-2 text-primary"></i>Lịch sử niên khóa
                                </h6>
                                <span class="badge bg-light text-primary border px-3">Tổng số: <?= mysqli_num_rows($res) ?></span>
                            </div>

                            <div class="table-responsive rounded-3 border">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light text-uppercase" style="font-size: 0.7rem;">
                                        <tr>
                                            <th class="ps-3 py-3">Mã ID</th>
                                            <th>Tên Niên Khóa</th>
                                            <th class="text-center">Trạng Thái</th>
                                            <th class="text-end pe-3">Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.bg-light-primary { background-color: #eef2ff; }
.bg-light-warning { background-color: #fffaf0; border: 1px dashed #ffc107 !important; }
.icon-circle { width: 70px; height: 70px; border-radius: 22px; display: flex; align-items: center; justify-content: center; }
.card-custom { transition: all 0.3s ease; }
.table thead th { font-weight: 800; color: #64748b; border-bottom: 2px solid #f1f5f9; }
.badge.bg-soft-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
</style>

<?php include 'footer.php'; ?>