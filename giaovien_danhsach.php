<?php 
session_start();
include 'db.php'; 

// 1. CHỐT CHẶN BẢO MẬT: Chỉ giáo viên/quản trị viên mới được vào trang này
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'giaovien') {
    header("Location: index.php"); 
    exit();
}

include 'header.php'; 

// 2. XỬ LÝ THÊM GIÁO VIÊN
if (isset($_POST['btnLuuGV'])) {
    $ma_gv = mysqli_real_escape_string($conn, $_POST['ma_gv']);
    $ho_ten = mysqli_real_escape_string($conn, $_POST['ho_ten']);
    $chuyen_mon = mysqli_real_escape_string($conn, $_POST['chuyen_mon']);
    $so_dt = mysqli_real_escape_string($conn, $_POST['so_dt']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Kiểm tra mã GV đã tồn tại chưa để tránh lỗi trùng khóa chính
    $check = mysqli_query($conn, "SELECT ma_gv FROM giao_vien WHERE ma_gv = '$ma_gv'");
    if (mysqli_num_rows($check) > 0) {
        echo "<script>alert('Lỗi: Mã giáo viên này đã tồn tại!');</script>";
    } else {
        $sql = "INSERT INTO giao_vien (ma_gv, ho_ten, chuyen_mon, so_dt, email) 
                VALUES ('$ma_gv', '$ho_ten', '$chuyen_mon', '$so_dt', '$email')";
        
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Thêm giáo viên thành công!'); window.location='giaovien.php';</script>";
        } else {
            echo "<script>alert('Lỗi: " . mysqli_error($conn) . "');</script>";
        }
    }
}
?>

<div class="main-content">
    <div class="container-fluid">
        
        <div class="d-flex justify-content-between mb-4 align-items-center">
            <h4 class="fw-bold text-dark m-0">
                <i class="fas fa-chalkboard-teacher me-2 text-primary"></i>QUẢN LÝ GIÁO VIÊN
            </h4>
            <button class="btn btn-success btn-sm px-3 shadow-sm fw-bold" data-bs-toggle="modal" data-bs-target="#addGV">
                <i class="fas fa-plus me-2"></i>THÊM GIÁO VIÊN
            </button>
        </div>

        <div class="card shadow-sm border-0 rounded-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr class="small text-uppercase fw-bold text-muted">
                            <th class="ps-4 py-3">Mã GV</th>
                            <th>Họ và Tên</th>
                            <th>Chuyên môn</th>
                            <th>Liên hệ</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $res = mysqli_query($conn, "SELECT * FROM giao_vien ORDER BY ma_gv ASC");
                        
                        if ($res && mysqli_num_rows($res) > 0) {
                            while($r = mysqli_fetch_assoc($res)) {
                                ?>
                                <tr>
                                    <td class="ps-4 fw-bold text-primary"><?= $r['ma_gv'] ?></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= $r['ho_ten'] ?></div>
                                        <div class="small text-muted"><?= $r['email'] ?></div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info-subtle text-info border border-info-subtle px-3">
                                            <?= $r['chuyen_mon'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="small"><i class="fas fa-phone-alt me-1 text-muted"></i> <?= $r['so_dt'] ?></div>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group shadow-sm">
                                            <a href="edit_gv.php?id=<?= $r['ma_gv'] ?>" class="btn btn-white btn-sm" title="Sửa">
                                                <i class="fas fa-edit text-primary"></i>
                                            </a>
                                            <a href="delete_gv.php?id=<?= $r['ma_gv'] ?>" 
                                               class="btn btn-white btn-sm" 
                                               onclick="return confirm('Bạn có chắc chắn muốn xóa giáo viên <?= $r['ho_ten'] ?> không?')" 
                                               title="Xóa">
                                                <i class="fas fa-trash text-danger"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo "<tr><td colspan='5' class='text-center py-5 text-muted'>Chưa có dữ liệu giáo viên nào được tìm thấy.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div> 
</div>

<div class="modal fade" id="addGV" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold"><i class="fas fa-user-plus me-2"></i>Thêm Giáo viên mới</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Mã Giáo viên</label>
                            <input type="text" name="ma_gv" class="form-control" placeholder="Ví dụ: GV001" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Họ và Tên</label>
                            <input type="text" name="ho_ten" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Chuyên môn (Bộ môn giảng dạy)</label>
                            <input type="text" name="chuyen_mon" class="form-control" placeholder="Toán, Lý, Hóa...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Số điện thoại</label>
                            <input type="text" name="so_dt" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Email</label>
                            <input type="email" name="email" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" name="btnLuuGV" class="btn btn-success px-4">Lưu thông tin</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>