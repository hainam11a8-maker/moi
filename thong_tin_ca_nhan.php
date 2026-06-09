<?php 
session_start();
include 'db.php'; 
include 'header.php'; 
include '../sidebar.php'; // Nhúng sidebar NEWM

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];
$msg = "";

// 1. Xử lý Cập nhật
if (isset($_POST['btnUpdate'])) {
    $ho_ten = mysqli_real_escape_string($conn, $_POST['ho_ten']);
    $mat_khau_moi = $_POST['mat_khau'];
    
    if ($role == 'giaovien') {
        $sql_up = "UPDATE giao_vien SET ho_ten = '$ho_ten' ";
        if (!empty($mat_khau_moi)) {
            // Khuyên dùng: $pw = password_hash($mat_khau_moi, PASSWORD_DEFAULT);
            $sql_up .= ", password = '$mat_khau_moi' ";
        }
        $sql_up .= " WHERE ma_gv = '$user_id'";
    } else {
        $sql_up = "UPDATE hoc_sinh SET ho_ten = '$ho_ten' ";
        if (!empty($mat_khau_moi)) {
            $sql_up .= ", mat_khau = '$mat_khau_moi' ";
        }
        $sql_up .= " WHERE ma_hs = '$user_id'";
    }

    if (mysqli_query($conn, $sql_up)) {
        $_SESSION['user_name'] = $ho_ten;
        $msg = "<div class='alert alert-success border-0 shadow-sm'><i class='fas fa-check-circle me-2'></i>Cập nhật thành công!</div>";
    } else {
        $msg = "<div class='alert alert-danger border-0 shadow-sm'>Lỗi: " . mysqli_error($conn) . "</div>";
    }
}

// 2. Lấy dữ liệu hiển thị
if ($role == 'giaovien') {
    $info = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM giao_vien WHERE ma_gv = '$user_id'"));
    $display_id = $info['ma_gv'];
    $user_login = $info['username'];
} else {
    $info = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM hoc_sinh WHERE ma_hs = '$user_id'"));
    $display_id = $info['ma_hs'];
    $user_login = $info['ma_hs'];
}
?>

<div class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center mt-4">
            <div class="col-xl-5 col-lg-7">
                
                <div class="card card-custom border-left-primary shadow-lg">
                    <div class="card-body p-0">
                        <div class="text-center py-5 bg-dark rounded-top-4">
                            <div class="avatar-placeholder mx-auto mb-3 shadow">
                                <i class="fas fa-user-shield fa-3x text-white"></i>
                            </div>
                            <h4 class="text-white fw-bold mb-0 text-uppercase"><?= $info['ho_ten'] ?></h4>
                            <span class="badge bg-warning text-dark px-3 py-2 mt-2 rounded-pill small fw-bold">
                                <?= ($role == 'giaovien' ? 'GIÁO VIÊN' : 'HỌC SINH') ?>
                            </span>
                        </div>

                        <div class="p-4 p-lg-5 bg-white">
                            <?= $msg ?>
                            <form method="POST">
                                <div class="row g-3">
                                    <div class="col-md-6 mb-3">
                                        <label class="small fw-bold text-muted mb-1">MÃ ĐỊNH DANH</label>
                                        <input type="text" class="form-control form-control-lg border-0 bg-light fs-6 fw-bold" value="<?= $display_id ?>" readonly>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="small fw-bold text-muted mb-1">TÀI KHOẢN</label>
                                        <input type="text" class="form-control form-control-lg border-0 bg-light fs-6" value="<?= $user_login ?>" readonly>
                                    </div>
                                    
                                    <div class="col-12 mb-3">
                                        <label class="small fw-bold text-muted mb-1">HỌ VÀ TÊN ĐẦY ĐỦ</label>
                                        <div class="input-group">
                                            <span class="input-group-text border-0 bg-light"><i class="fas fa-signature text-muted"></i></span>
                                            <input type="text" name="ho_ten" class="form-control form-control-lg border-0 bg-light" value="<?= $info['ho_ten'] ?>" required>
                                        </div>
                                    </div>

                                    <div class="col-12 mb-4">
                                        <label class="small fw-bold text-muted mb-1">MẬT KHẨU MỚI</label>
                                        <div class="input-group">
                                            <span class="input-group-text border-0 bg-light"><i class="fas fa-key text-muted"></i></span>
                                            <input type="password" name="mat_khau" class="form-control form-control-lg border-0 bg-light" placeholder="Nhập nếu muốn đổi mật khẩu">
                                        </div>
                                        <small class="text-muted d-block mt-1 italic">Để trống nếu muốn giữ nguyên mật khẩu cũ.</small>
                                    </div>

                                    <div class="col-12">
                                        <button type="submit" name="btnUpdate" class="btn btn-primary btn-lg w-100 fw-bold shadow-sm py-3 mt-2 text-uppercase">
                                            Lưu thay đổi hồ sơ <i class="fas fa-save ms-2"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="card-footer bg-white border-0 text-center pb-4">
                            <p class="text-muted small mb-0">Hệ thống quản lý nội bộ <strong>NEWM.VN</strong></p>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</div>

<style>
    /* Bổ sung Style riêng cho Profile */
    .avatar-placeholder {
        width: 100px; height: 100px;
        background: var(--primary-color);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        border: 4px solid rgba(255,255,255,0.2);
    }
    .bg-dark { background-color: #000 !important; }
    .btn-primary { 
        background-color: var(--primary-color) !important; 
        border: none; 
        color: #000 !important;
    }
    .btn-primary:hover {
        background-color: #e68a00 !important;
        transform: translateY(-2px);
    }
    .input-group-text { border-radius: 0.5rem 0 0 0.5rem; }
    .form-control { border-radius: 0 0.5rem 0.5rem 0; }
    .italic { font-style: italic; font-size: 11px; }
</style>

<?php include 'footer.php'; ?>