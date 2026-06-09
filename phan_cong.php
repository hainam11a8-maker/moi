<?php 
session_start();
include 'db.php';
include 'header.php';

// 1. KIỂM TRA FILE MENU & QUYỀN TRUY CẬP
if (file_exists('menu.php')) {
    include 'menu.php';
} else {
    include '../menu.php';
}

// Kiểm tra quyền (Chỉ Admin và Giáo viên mới được vào trang này)
$allowed_roles = ['admin', 'giaovien'];
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowed_roles)) {
    header("Location: login.php");
    exit();
}

$msg = ""; // Khởi tạo biến thông báo

// 2. XỬ LÝ LƯU PHÂN CÔNG
if (isset($_POST['btnSave'])) {
    $ma_gv = mysqli_real_escape_string($conn, $_POST['ma_gv']);
    $ma_lop = mysqli_real_escape_string($conn, $_POST['ma_lop']);
    $ma_mon = mysqli_real_escape_string($conn, $_POST['ma_mon']);
    $hoc_ky = mysqli_real_escape_string($conn, $_POST['hoc_ky']);

    // Kiểm tra trùng lặp
    $check_sql = "SELECT id_pc FROM phan_cong WHERE ma_lop = '$ma_lop' AND ma_mon = '$ma_mon' AND hoc_ky = '$hoc_ky'";
    $check_res = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check_res) > 0) {
        $msg = "<div class='alert alert-warning border-0 shadow-sm'><i class='fas fa-exclamation-triangle me-2'></i>Lớp và Môn học này đã có giáo viên phụ trách trong học kỳ này!</div>";
    } else {
        $sql = "INSERT INTO phan_cong (ma_gv, ma_lop, ma_mon, hoc_ky) VALUES ('$ma_gv', '$ma_lop', '$ma_mon', '$hoc_ky')";
        if (mysqli_query($conn, $sql)) {
            $msg = "<div class='alert alert-success border-0 shadow-sm'><i class='fas fa-check-circle me-2'></i>Đã phân công giảng dạy thành công!</div>";
        } else {
            $msg = "<div class='alert alert-danger border-0 shadow-sm'>Lỗi: " . mysqli_error($conn) . "</div>";
        }
    }
}

// 3. XỬ LÝ XÓA PHÂN CÔNG
if (isset($_GET['del'])) {
    $id = mysqli_real_escape_string($conn, $_GET['del']);
    $check_diem = mysqli_query($conn, "SELECT id_diem FROM bang_diem WHERE id_pc = '$id' LIMIT 1");
    
    if (mysqli_num_rows($check_diem) > 0) {
        echo "<script>alert('Không thể xóa! Phân công này đã có dữ liệu điểm số liên quan.'); window.location='phan_cong.php';</script>";
    } else {
        mysqli_query($conn, "DELETE FROM phan_cong WHERE id_pc = '$id'");
        header("Location: phan_cong.php");
    }
    exit();
}

// 4. TRUY VẤN DANH SÁCH
$sql_list = "SELECT pc.*, gv.ho_ten, l.ten_lop, m.ten_mon 
             FROM phan_cong pc
             JOIN giao_vien gv ON pc.ma_gv = gv.ma_gv
             JOIN lop_hoc l ON pc.ma_lop = l.ma_lop
             JOIN mon_hoc m ON pc.ma_mon = m.ma_mon
             ORDER BY pc.id_pc DESC";
$res = mysqli_query($conn, $sql_list);
?>

<div class="main-content" style="margin-left: 260px; background: #f4f6f9; min-height: 100vh;">
    <div class="container-fluid px-4 py-3">
        
        <div class="d-flex justify-content-between align-items-center mb-4 mt-2">
            <div>
                <h4 class="fw-bold m-0 text-dark text-uppercase">
                    <i class="fas fa-project-diagram text-warning me-2"></i>Phân công giảng dạy
                </h4>
                <p class="text-muted small m-0 mt-1 italic">Thiết lập giáo viên phụ trách môn học theo từng lớp và học kỳ</p>
            </div>
            <button class="btn btn-white shadow-sm btn-sm px-3 border" onclick="window.location.reload()">
                <i class="fas fa-sync-alt me-1"></i> Làm mới
            </button>
        </div>

        <div class="row g-4">
            <div class="col-xl-4">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-dark text-white py-3">
                        <h6 class="fw-bold m-0 text-uppercase small">Tạo phân công mới</h6>
                    </div>
                    <div class="card-body p-4 bg-white">
                        <?= $msg ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="small fw-bold text-muted mb-1">GIÁO VIÊN</label>
                                <select name="ma_gv" class="form-select border-0 bg-light py-2" required>
                                    <option value="">-- Chọn giáo viên --</option>
                                    <?php 
                                    $gvs = mysqli_query($conn, "SELECT ma_gv, ho_ten FROM giao_vien ORDER BY ho_ten ASC");
                                    while($gv = mysqli_fetch_assoc($gvs)) echo "<option value='{$gv['ma_gv']}'>{$gv['ho_ten']}</option>";
                                    ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="small fw-bold text-muted mb-1">LỚP HỌC</label>
                                <select name="ma_lop" class="form-select border-0 bg-light py-2" required>
                                    <option value="">-- Chọn lớp học --</option>
                                    <?php 
                                    $lops = mysqli_query($conn, "SELECT ma_lop, ten_lop FROM lop_hoc ORDER BY ten_lop ASC");
                                    while($l = mysqli_fetch_assoc($lops)) echo "<option value='{$l['ma_lop']}'>{$l['ten_lop']}</option>";
                                    ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="small fw-bold text-muted mb-1">MÔN HỌC</label>
                                <select name="ma_mon" class="form-select border-0 bg-light py-2" required>
                                    <option value="">-- Chọn môn học --</option>
                                    <?php 
                                    $mons = mysqli_query($conn, "SELECT ma_mon, ten_mon FROM mon_hoc ORDER BY ten_mon ASC");
                                    while($m = mysqli_fetch_assoc($mons)) echo "<option value='{$m['ma_mon']}'>{$m['ten_mon']}</option>";
                                    ?>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="small fw-bold text-muted mb-1">HỌC KỲ</label>
                                <select name="hoc_ky" class="form-select border-0 bg-light py-2" required>
                                    <option value="">-- Chọn mốc thời gian --</option>
                                    <?php 
                                    $nams = mysqli_query($conn, "SELECT * FROM nam_hoc ORDER BY id_nam DESC");
                                    while($n = mysqli_fetch_assoc($nams)) {
                                        $t = $n['ten_nam_hoc'];
                                        echo "<option value='HK1 ($t)'>Học kỳ 1 ($t)</option>";
                                        echo "<option value='HK2 ($t)'>Học kỳ 2 ($t)</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <button type="submit" name="btnSave" class="btn btn-warning w-100 fw-bold py-2 shadow-sm text-white">LƯU PHÂN CÔNG</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-xl-8">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr class="small fw-bold text-muted text-uppercase">
                                    <th class="ps-4">Giáo viên</th>
                                    <th>Lớp & Môn</th>
                                    <th class="text-center">Học kỳ</th>
                                    <th class="text-center">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(mysqli_num_rows($res) > 0): while($r = mysqli_fetch_assoc($res)): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary-subtle text-primary rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                <i class="fas fa-user-tie"></i>
                                            </div>
                                            <span class="fw-bold"><?= $r['ho_ten'] ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info text-dark rounded-pill px-3 py-1 mb-1">Lớp <?= $r['ten_lop'] ?></span>
                                        <div class="small fw-bold text-muted"><?= $r['ten_mon'] ?></div>
                                    </td>
                                    <td class="text-center">
                                        <span class="small font-monospace bg-light px-2 py-1 rounded border"><?= $r['hoc_ky'] ?></span>
                                    </td>
                                    <td class="text-center">
                                        <a href="?del=<?= $r['id_pc'] ?>" class="btn btn-outline-danger btn-sm border-0" onclick="return confirm('Xóa phân công này?')">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; else: ?>
                                <tr><td colspan="4" class="py-5 text-center text-muted">Chưa có dữ liệu phân công.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .italic { font-style: italic; }
    .btn-warning { background-color: #ff9f1c !important; }
</style>

<?php include 'footer.php'; ?>