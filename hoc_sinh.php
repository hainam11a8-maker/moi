<?php 
session_start();
include 'db.php'; 

// 1. Kiểm tra quyền Admin/Giáo viên
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'giaovien' && $_SESSION['role'] !== 'admin')) {
    header("Location: login.php"); 
    exit();
}

// 2. Xử lý khi nhấn nút Lưu
if (isset($_POST['btnLuu'])) {
    $ma_hs = mysqli_real_escape_string($conn, $_POST['ma_hs']);
    $ho_ten = mysqli_real_escape_string($conn, $_POST['ho_ten']);
    $ngay_sinh = $_POST['ngay_sinh'];
    $gioi_tinh = $_POST['gioi_tinh'];
    $ma_lop = $_POST['ma_lop'];

    // Bước A: Kiểm tra xem mã HS này đã có trong máy chưa
    $check = mysqli_query($conn, "SELECT ma_hs FROM hoc_sinh WHERE ma_hs = '$ma_hs'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Lỗi: Mã học sinh này đã tồn tại trên hệ thống!";
    } else {
        // Bước B: Dùng Transaction để đảm bảo an toàn dữ liệu 2 bảng
        mysqli_begin_transaction($conn);
        try {
            // Chèn vào bảng học sinh
            $sql_hs = "INSERT INTO hoc_sinh (ma_hs, ho_ten, ngay_sinh, gioi_tinh, ma_lop) 
                       VALUES ('$ma_hs', '$ho_ten', '$ngay_sinh', '$gioi_tinh', '$ma_lop')";
            mysqli_query($conn, $sql_hs);

            // Chèn vào bảng users (Tên đăng nhập = Mã HS, Mật khẩu mặc định = 123)
            // Password_hash giúp bảo mật mật khẩu
            $password_default = password_hash('123', PASSWORD_DEFAULT);
            $sql_user = "INSERT INTO users (username, password, ho_ten, role) 
                         VALUES ('$ma_hs', '$password_default', '$ho_ten', 'hocsinh')";
            mysqli_query($conn, $sql_user);

            mysqli_commit($conn);
            
            // CHÚ Ý: Sửa đường dẫn window.location cho đúng tên file của bạn
            echo "<script>
                    alert('Tiếp nhận học sinh mới thành công!'); 
                    window.location.href='hocsinh_danhsach.php';
                  </script>";
            exit();
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $error = "Lỗi hệ thống (Có thể do bảng users chưa tồn tại): " . $e->getMessage();
        }
    }
}

include 'header.php'; 
?>

<div class="main-content" style="margin-left: 260px; padding: 30px; background: #f8f9fa; min-height: 100vh;">
    <div class="container" style="max-width: 800px;">
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-header bg-white py-3 border-0">
                <h4 class="fw-bold text-primary m-0"><i class="fas fa-user-plus me-2"></i>Tiếp Nhận Học Sinh Mới</h4>
            </div>
            <div class="card-body p-4">
                
                <?php if(isset($error)): ?>
                    <div class="alert alert-danger shadow-sm">
                        <i class="fas fa-exclamation-triangle me-2"></i><?= $error ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Mã Học Sinh <span class="text-danger">*</span></label>
                            <input type="text" name="ma_hs" class="form-control" placeholder="Ví dụ: HS001" required>
                            <small class="text-muted">Dùng làm tên đăng nhập của học sinh.</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Họ và Tên <span class="text-danger">*</span></label>
                            <input type="text" name="ho_ten" class="form-control" placeholder="Nhập đầy đủ họ tên" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Ngày Sinh</label>
                            <input type="date" name="ngay_sinh" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Giới Tính</label>
                            <div class="mt-2">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gioi_tinh" value="Nam" checked>
                                    <label class="form-check-label">Nam</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gioi_tinh" value="Nữ">
                                    <label class="form-check-label">Nữ</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12 mb-4">
                            <label class="form-label fw-bold">Xếp Vào Lớp <span class="text-danger">*</span></label>
                            <select name="ma_lop" class="form-select" required>
                                <option value="">-- Chọn lớp học --</option>
                                <?php 
                                $lops = mysqli_query($conn, "SELECT * FROM lop_hoc");
                                while($l = mysqli_fetch_assoc($lops)) {
                                    echo "<option value='{$l['ma_lop']}'>{$l['ten_lop']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <hr>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="hocsinh_danhsach.php" class="btn btn-light px-4 border">Hủy bỏ</a>
                        <button type="submit" name="btnLuu" class="btn btn-primary px-5 fw-bold shadow-sm">
                            <i class="fas fa-save me-2"></i>LƯU HỒ SƠ
                        </button>
                    </div>
                </form>

            </div>
        </div>
        
        <div class="alert alert-info mt-4 border-0 shadow-sm">
            <i class="fas fa-info-circle me-2"></i> 
            <b>Ghi chú:</b> Mật khẩu mặc định sau khi tạo là <span class="badge bg-white text-dark">123</span>. Học sinh nên đổi mật khẩu sau lần đăng nhập đầu tiên.
        </div>
    </div>
</div>