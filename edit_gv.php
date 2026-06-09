<?php
session_start();
include 'db.php';
include 'header.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'giaovien') {
    header("Location: index.php");
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$res = mysqli_query($conn, "SELECT * FROM giao_vien WHERE ma_gv = '$id'");
$data = mysqli_fetch_assoc($res);

if (isset($_POST['btnUpdate'])) {
    $ho_ten = mysqli_real_escape_string($conn, $_POST['ho_ten']);
    $chuyen_mon = mysqli_real_escape_string($conn, $_POST['chuyen_mon']);
    $so_dt = mysqli_real_escape_string($conn, $_POST['so_dt']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $sql = "UPDATE giao_vien SET ho_ten='$ho_ten', chuyen_mon='$chuyen_mon', so_dt='$so_dt', email='$email' WHERE ma_gv='$id'";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Cập nhật thành công!'); window.location='giaovien.php';</script>";
    } else {
        $error = mysqli_error($conn);
    }
}
?>

<div class="main-content mt-4">
    <div class="container">
        <div class="card shadow border-0 p-4">
            <h4 class="fw-bold mb-4 text-primary"><i class="fas fa-user-edit me-2"></i>CẬP NHẬT THÔNG TIN GIÁO VIÊN</h4>
            <form method="POST">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Mã Giáo viên (Không thể sửa)</label>
                        <input type="text" class="form-control bg-light" value="<?= $data['ma_gv'] ?>" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Họ và Tên</label>
                        <input type="text" name="ho_ten" class="form-control" value="<?= $data['ho_ten'] ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">Chuyên môn</label>
                        <input type="text" name="chuyen_mon" class="form-control" value="<?= $data['chuyen_mon'] ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Số điện thoại</label>
                        <input type="text" name="so_dt" class="form-control" value="<?= $data['so_dt'] ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= $data['email'] ?>">
                    </div>
                    <div class="col-12 mt-4">
                        <button type="submit" name="btnUpdate" class="btn btn-primary px-5">CẬP NHẬT</button>
                        <a href="giaovien.php" class="btn btn-secondary px-4">HỦY</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>