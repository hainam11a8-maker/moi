<?php 
session_start();
include 'db.php'; 

// 1. Bảo mật: Chỉ Giáo viên hoặc Admin được quản lý lớp
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'giaovien' && $_SESSION['role'] !== 'admin')) {
    header("Location: index.php"); 
    exit();
}

include 'header.php'; 

// 2. LOGIC THÊM LỚP (Đã bổ sung kiểm tra tránh trùng lặp mã)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btnLuuLop'])) {
    $ma_lop = mysqli_real_escape_string($conn, $_POST['ma_lop']);
    $ten_lop = mysqli_real_escape_string($conn, $_POST['ten_lop']);
    $ma_gv_cn = !empty($_POST['ma_gv_cn']) ? "'".mysqli_real_escape_string($conn, $_POST['ma_gv_cn'])."'" : "NULL";
    $id_nam = mysqli_real_escape_string($conn, $_POST['id_nam']);

    if (!empty($ma_lop) && !empty($ten_lop)) {
        $check = mysqli_query($conn, "SELECT ma_lop FROM lop_hoc WHERE ma_lop = '$ma_lop'");
        if (mysqli_num_rows($check) > 0) {
            $msg = ["type" => "danger", "text" => "Lỗi: Mã lớp này đã tồn tại!"];
        } else {
            $sql_insert = "INSERT INTO lop_hoc (ma_lop, ten_lop, ma_gv_cn, id_nam) VALUES ('$ma_lop', '$ten_lop', $ma_gv_cn, '$id_nam')";
            if (mysqli_query($conn, $sql_insert)) {
                $msg = ["type" => "success", "text" => "Thêm lớp $ten_lop thành công!"];
            }
        }
    }
}
?>

<div class="container-fluid py-4">
    <?php if(isset($msg)): ?>
        <div class="alert alert-<?= $msg['type'] ?> alert-dismissible fade show shadow-sm border-0" role="alert">
            <i class="fas <?= $msg['type'] == 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle' ?> me-2"></i>
            <?= $msg['text'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-xl-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-dark py-3 rounded-top-4">
                    <h6 class="fw-bold m-0 text-white"><i class="fas fa-folder-plus text-warning me-2"></i>KHỞI TẠO LỚP HỌC</h6>
                </div>
                <div class="card-body p-4">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="small fw-bold text-muted mb-1 text-uppercase">Mã lớp định danh</label>
                            <input type="text" name="ma_lop" class="form-control bg-light border-0 shadow-none" placeholder="VD: 12A1_2025" required>
                        </div>
                        <div class="mb-3">
                            <label class="small fw-bold text-muted mb-1 text-uppercase">Tên hiển thị</label>
                            <input type="text" name="ten_lop" class="form-control bg-light border-0 shadow-none" placeholder="VD: Lớp 12A1" required>
                        </div>
                        <div class="mb-3">
                            <label class="small fw-bold text-muted mb-1 text-uppercase">Giáo viên chủ nhiệm</label>
                            <select name="ma_gv_cn" class="form-select bg-light border-0 shadow-none">
                                <option value="">-- Chưa phân công --</option>
                                <?php 
                                $gv = mysqli_query($conn, "SELECT ma_gv, ho_ten FROM giao_vien ORDER BY ho_ten ASC"); 
                                while($r = mysqli_fetch_assoc($gv)) echo "<option value='{$r['ma_gv']}'>{$r['ho_ten']}</option>"; 
                                ?>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="small fw-bold text-muted mb-1 text-uppercase">Năm học / Niên khóa</label>
                            <select name="id_nam" class="form-select bg-light border-0 shadow-none" required>
                                <option value="">-- Chọn năm học --</option>
                                <?php 
                                $nh = mysqli_query($conn, "SELECT id_nam, ten_nam_hoc FROM nam_hoc ORDER BY id_nam DESC"); 
                                while($r = mysqli_fetch_assoc($nh)) echo "<option value='{$r['id_nam']}'>{$r['ten_nam_hoc']}</option>"; 
                                ?>
                            </select>
                        </div>
                        <button type="submit" name="btnLuuLop" class="btn btn-primary w-100 fw-bold py-2 shadow-sm">
                            <i class="fas fa-save me-2"></i>XÁC NHẬN LƯU
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-xl-8">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold m-0 text-primary"><i class="fas fa-th-list me-2"></i>HỆ THỐNG LỚP HỌC</h6>
                    <span class="badge bg-secondary rounded-pill">Tổng: <?php echo mysqli_num_rows(mysqli_query($conn, "SELECT ma_lop FROM lop_hoc")); ?> lớp</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr class="small text-muted text-uppercase">
                                    <th class="ps-4">Mã</th>
                                    <th>Thông tin Lớp</th>
                                    <th>Chủ nhiệm</th>
                                    <th class="text-center">Sĩ số</th>
                                    <th class="text-end pe-4">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                // SQL Nâng cao: Đếm số học sinh trong mỗi lớp
                                $sql = "SELECT l.*, gv.ho_ten, nh.ten_nam_hoc,
                                        (SELECT COUNT(*) FROM hoc_sinh hs WHERE hs.ma_lop = l.ma_lop) as si_so
                                        FROM lop_hoc l 
                                        LEFT JOIN giao_vien gv ON l.ma_gv_cn = gv.ma_gv 
                                        LEFT JOIN nam_hoc nh ON l.id_nam = nh.id_nam
                                        ORDER BY nh.ten_nam_hoc DESC, l.ten_lop ASC";
                                $res = mysqli_query($conn, $sql);
                                
                                if ($res && mysqli_num_rows($res) > 0):
                                    while($r = mysqli_fetch_assoc($res)):
                                ?>
                                <tr>
                                    <td class="ps-4"><code><?= $r['ma_lop'] ?></code></td>
                                    <td>
                                        <div class="fw-bold"><?= $r['ten_lop'] ?></div>
                                        <div class="small text-muted"><?= $r['ten_nam_hoc'] ?></div>
                                    </td>
                                    <td>
                                        <div class="small"><i class="fa fa-user-tie text-secondary me-1"></i><?= $r['ho_ten'] ?? 'Trống' ?></div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-primary-subtle text-primary"><?= $r['si_so'] ?> HS</span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group">
                                            <a href="hoc_sinh_danhsach.php?filter_lop=<?= $r['ma_lop'] ?>" class="btn btn-sm btn-outline-info" title="Xem danh sách HS">
                                                <i class="fas fa-users"></i>
                                            </a>
                                            <a href="edit_lop.php?id=<?= $r['ma_lop'] ?>" class="btn btn-sm btn-outline-warning" title="Sửa">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="delete_lop.php?id=<?= $r['ma_lop'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Xóa lớp sẽ ảnh hưởng dữ liệu liên quan! Tiếp tục?')" title="Xóa">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; else: ?>
                                    <tr><td colspan="5" class="text-center py-5">Chưa có dữ liệu.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>