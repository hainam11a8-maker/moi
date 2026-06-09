<?php 
session_start();
include 'db.php'; 

// 1. CHỐT CHẶN BẢO MẬT
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'giaovien' && $_SESSION['role'] !== 'admin')) {
    header("Location: login.php"); 
    exit();
}

// 2. XỬ LÝ KHI NHẤN NÚT LƯU (THÊM MỚI)
if (isset($_POST['btnLuu'])) {
    $ma_hs = mysqli_real_escape_string($conn, $_POST['ma_hs']);
    $ho_ten = mysqli_real_escape_string($conn, $_POST['ho_ten']);
    $ngay_sinh = $_POST['ngay_sinh'];
    $gioi_tinh = $_POST['gioi_tinh'];
    $ma_lop = $_POST['ma_lop'];

    // Kiểm tra trùng mã
    $check = mysqli_query($conn, "SELECT ma_hs FROM hoc_sinh WHERE ma_hs = '$ma_hs'");
    if (mysqli_num_rows($check) > 0) {
        echo "<script>alert('Lỗi: Mã học sinh này đã tồn tại!');</script>";
    } else {
        mysqli_begin_transaction($conn);
        try {
            // Thêm vào bảng học sinh
            mysqli_query($conn, "INSERT INTO hoc_sinh (ma_hs, ho_ten, ngay_sinh, gioi_tinh, ma_lop) VALUES ('$ma_hs', '$ho_ten', '$ngay_sinh', '$gioi_tinh', '$ma_lop')");
            
            // Thêm vào bảng users (nếu bảng này tồn tại)
            $pass = password_hash('123', PASSWORD_DEFAULT);
            mysqli_query($conn, "INSERT INTO users (username, password, ho_ten, role) VALUES ('$ma_hs', '$pass', '$ho_ten', 'hocsinh')");
            
            mysqli_commit($conn);
            echo "<script>alert('Đã lưu thành công!'); window.location='hocsinh_danhsach.php';</script>";
        } catch (Exception $e) {
            mysqli_rollback($conn);
            echo "<script>alert('Lỗi hệ thống: " . $e->getMessage() . "');</script>";
        }
    }
}

// 3. XỬ LÝ XÓA
if (isset($_GET['xoa'])) {
    $id = $_GET['xoa'];
    mysqli_query($conn, "DELETE FROM users WHERE username = '$id'");
    mysqli_query($conn, "DELETE FROM hoc_sinh WHERE ma_hs = '$id'");
    header("Location: hocsinh_danhsach.php");
    exit();
}

include 'header.php'; 
?>

<div class="main-content" style="margin-left: 260px; padding: 20px; background: #f4f7f6; min-height: 100vh;">
    
    <div class="card shadow-sm border-0 mb-4" style="border-radius: 10px;">
        <div class="card-body">
            <h5 class="fw-bold mb-3 text-primary"><i class="fas fa-user-plus me-2"></i>TIẾP NHẬN HỌC SINH MỚI</h5>
            <form method="POST" class="row g-2">
                <div class="col-md-2">
                    <input type="text" name="ma_hs" class="form-control" placeholder="Mã HS" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="ho_ten" class="form-control" placeholder="Họ và tên" required>
                </div>
                <div class="col-md-2">
                    <input type="date" name="ngay_sinh" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <select name="gioi_tinh" class="form-select">
                        <option value="Nam">Nam</option>
                        <option value="Nữ">Nữ</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="ma_lop" class="form-select" required>
                        <option value="">-- Chọn lớp --</option>
                        <?php 
                        $lops = mysqli_query($conn, "SELECT * FROM lop_hoc");
                        while($l = mysqli_fetch_assoc($lops)) echo "<option value='{$l['ma_lop']}'>{$l['ten_lop']}</option>";
                        ?>
                    </select>
                </div>
                <div class="col-md-1">
                    <button name="btnLuu" class="btn btn-primary w-100 fw-bold">LƯU</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0" style="border-radius: 10px; overflow: hidden;">
        <div class="card-header bg-dark text-white fw-bold">
            <i class="fas fa-list me-2"></i>DANH SÁCH HỌC SINH ĐÃ LƯU
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Mã HS</th>
                        <th>Họ và Tên</th>
                        <th>Ngày sinh</th>
                        <th>Giới tính</th>
                        <th>Lớp học</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sql = "SELECT hs.*, l.ten_lop FROM hoc_sinh hs 
                            LEFT JOIN lop_hoc l ON hs.ma_lop = l.ma_lop 
                            ORDER BY hs.ma_hs DESC";
                    $result = mysqli_query($conn, $sql);
                    while($row = mysqli_fetch_assoc($result)): 
                    ?>
                    <tr>
                        <td class="fw-bold text-primary"><?= $row['ma_hs'] ?></td>
                        <td><?= htmlspecialchars($row['ho_ten']) ?></td>
                        <td><?= date('d/m/Y', strtotime($row['ngay_sinh'])) ?></td>
                        <td><?= $row['gioi_tinh'] ?></td>
                        <td><span class="badge bg-info text-dark"><?= $row['ten_lop'] ?></span></td>
                        <td class="text-center">
                            <a href="hoc_sinh_sua.php?ma_hs=<?= $row['ma_hs'] ?>" class="btn btn-sm btn-outline-warning">Sửa</a>
                            <a href="hocsinh_danhsach.php?xoa=<?= $row['ma_hs'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Xóa?')">Xóa</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>