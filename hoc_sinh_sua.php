<?php 
session_start();
include 'db.php'; 

// 1. Kiểm tra quyền Admin/Giáo viên
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'giaovien' && $_SESSION['role'] !== 'admin')) {
    header("Location: login.php"); exit();
}

// 2. Lấy mã học sinh cần sửa từ URL (?ma_hs=...)
if (!isset($_GET['ma_hs'])) {
    header("Location: hoc_sinh_danhsach.php"); exit();
}
$ma_cu = mysqli_real_escape_string($conn, $_GET['ma_hs']);

// 3. Truy vấn lấy thông tin hiện tại của học sinh đó
$sql_check = "SELECT * FROM hoc_sinh WHERE ma_hs = '$ma_cu'";
$res_check = mysqli_query($conn, $sql_check);
$data = mysqli_fetch_assoc($res_check);

if (!$data) {
    echo "<script>alert('Không tìm thấy học sinh này!'); window.location='hoc_sinh_danhsach.php';</script>";
    exit();
}

// 4. Xử lý khi nhấn nút Cập Nhật
if (isset($_POST['btnCapNhat'])) {
    $ho_ten = mysqli_real_escape_string($conn, $_POST['ho_ten']);
    $ngay_sinh = $_POST['ngay_sinh'];
    $gioi_tinh = $_POST['gioi_tinh'];
    $ma_lop = $_POST['ma_lop'];

    // Dùng Transaction để cập nhật cả 2 bảng
    mysqli_begin_transaction($conn);
    try {
        // Cập nhật bảng học sinh
        $sql_update_hs = "UPDATE hoc_sinh SET 
                            ho_ten = '$ho_ten', 
                            ngay_sinh = '$ngay_sinh', 
                            gioi_tinh = '$gioi_tinh', 
                            ma_lop = '$ma_lop' 
                          WHERE ma_hs = '$ma_cu'";
        mysqli_query($conn, $sql_update_hs);

        // Cập nhật họ tên ở bảng users để đồng bộ (username không đổi)
        $sql_update_user = "UPDATE users SET ho_ten = '$ho_ten' WHERE username = '$ma_cu'";
        mysqli_query($conn, $sql_update_user);

        mysqli_commit($conn);
        echo "<script>alert('Cập nhật thông tin thành công!'); window.location='hoc_sinh_danhsach.php';</script>";
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $error = "Lỗi hệ thống: " . $e->getMessage();
    }
}

include 'header.php'; 
?>

<div class="main-content" style="margin-left: 260px; padding: 30px; background: #f8f9fa; min-height: 100vh;">
    <div class="container" style="max-width: 800px;">
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-header bg-white py-3 border-0">
                <h4 class="fw-bold text-warning m-0"><i class="fas fa-user-edit me-2"></i>Chỉnh Sửa Hồ Sơ Học Sinh</h4>
            </div>
            <div class="card-body p-4">
                
                <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Mã Học Sinh</label>
                            <input type="text" class="form-control bg-light" value="<?= $data['ma_hs'] ?>" readonly>
                            <small class="text-muted">Mã học sinh không được phép thay đổi.</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Họ và Tên <span class="text-danger">*</span></label>
                            <input type="text" name="ho_ten" class="form-control" value="<?= htmlspecialchars($data['ho_ten']) ?>" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Ngày Sinh</label>
                            <input type="date" name="ngay_sinh" class="form-control" value="<?= $data['ngay_sinh'] ?>" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Giới Tính</label>
                            <div class="mt-2">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gioi_tinh" value="Nam" <?= $data['gioi_tinh'] == 'Nam' ? 'checked' : '' ?>>
                                    <label class="form-check-label">Nam</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gioi_tinh" value="Nữ" <?= $data['gioi_tinh'] == 'Nữ' ? 'checked' : '' ?>>
                                    <label class="form-check-label">Nữ</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12 mb-4">
                            <label class="form-label fw-bold">Lớp Hiện Tại</label>
                            <select name="ma_lop" class="form-select" required>
                                <?php 
                                $lops = mysqli_query($conn, "SELECT * FROM lop_hoc");
                                while($l = mysqli_fetch_assoc($lops)) {
                                    $selected = ($l['ma_lop'] == $data['ma_lop']) ? 'selected' : '';
                                    echo "<option value='{$l['ma_lop']}' $selected>{$l['ten_lop']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <hr>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="hoc_sinh_danhsach.php" class="btn btn-light px-4">Hủy bỏ</a>
                        <button type="submit" name="btnCapNhat" class="btn btn-warning px-5 fw-bold">
                            <i class="fas fa-check-circle me-2"></i>Cập Nhật Ngay
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>