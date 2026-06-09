<?php 
session_start();
include 'db.php'; 

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'giaovien') {
    header("Location: index.php");
    exit();
}

include 'header.php'; 

/* ===================== LOGIC XỬ LÝ DỮ LIỆU ===================== */
$error = "";
$success = "";

// Hiển thị thông báo từ URL status
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'added') $success = "Đã thêm lớp học mới thành công!";
    if ($_GET['status'] == 'updated') $success = "Cập nhật thông tin lớp thành công!";
    if ($_GET['status'] == 'deleted') $success = "Đã xóa lớp học khỏi hệ thống.";
}

// (Giữ nguyên Logic Thêm/Xóa/Sửa của bạn ở đây...)

// Lấy dữ liệu sửa
$sua = false;
$row = [];
if (isset($_GET['sua'])) {
    $sua = true;
    $ma_sua = mysqli_real_escape_string($conn, $_GET['sua']);
    $res_sua = mysqli_query($conn, "SELECT * FROM lop_hoc WHERE ma_lop = '$ma_sua'");
    $row = mysqli_fetch_assoc($res_sua);
}

// Xử lý bộ lọc
$filter_nam = isset($_GET['f_nam']) ? (int)$_GET['f_nam'] : '';
$filter_khoi = isset($_GET['f_khoi']) ? (int)$_GET['f_khoi'] : '';
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-dark m-0">
            <i class="fas fa-school text-primary me-2"></i>
            <?= $sua ? 'CẬP NHẬT THÔNG TIN LỚP' : 'QUẢN LÝ LỚP HỌC' ?>
        </h4>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex gap-2">
                <select name="f_nam" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- Tất cả năm học --</option>
                    <?php 
                    $nams = mysqli_query($conn, "SELECT * FROM nam_hoc ORDER BY ten_nam_hoc DESC");
                    while($n = mysqli_fetch_assoc($nams)) {
                        $sel = ($filter_nam == $n['id_nam']) ? 'selected' : '';
                        echo "<option value='{$n['id_nam']}' $sel>{$n['ten_nam_hoc']}</option>";
                    }
                    ?>
                </select>
                <select name="f_khoi" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- Tất cả khối --</option>
                    <option value="10" <?= $filter_khoi == 10 ? 'selected' : '' ?>>Khối 10</option>
                    <option value="11" <?= $filter_khoi == 11 ? 'selected' : '' ?>>Khối 11</option>
                    <option value="12" <?= $filter_khoi == 12 ? 'selected' : '' ?>>Khối 12</option>
                </select>
                <?php if($filter_nam || $filter_khoi): ?>
                    <a href="lop.php" class="btn btn-sm btn-secondary"><i class="fas fa-times"></i></a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger border-0 shadow-sm"><i class="fas fa-exclamation-circle me-2"></i><?= $error ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success border-0 shadow-sm"><i class="fas fa-check-circle me-2"></i><?= $success ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-xl-4">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 text-secondary"><?= $sua ? 'Sửa thông tin' : 'Tạo lớp học mới' ?></h6>
                    <form method="post">
                        <input type="hidden" name="ma_lop_cu" value="<?= $sua ? $row['ma_lop'] : '' ?>">
                        <div class="mb-3">
                            <label class="small fw-bold">Mã lớp</label>
                            <input type="text" name="ma_lop" class="form-control bg-light" value="<?= $sua ? $row['ma_lop'] : '' ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="small fw-bold">Tên lớp</label>
                            <input type="text" name="ten_lop" class="form-control bg-light" value="<?= $sua ? $row['ten_lop'] : '' ?>" required>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="small fw-bold">Khối</label>
                                <select name="khoi_lop" class="form-select bg-light">
                                    <?php for($i=10; $i<=12; $i++): ?>
                                        <option value="<?= $i ?>" <?= ($sua && $row['khoi_lop'] == $i) ? 'selected' : '' ?>>Khối <?= $i ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="small fw-bold">Năm học</label>
                                <select name="id_nam" class="form-select bg-light" required>
                                    <?php
                                    mysqli_data_seek($nams, 0);
                                    while ($n = mysqli_fetch_assoc($nams)) {
                                        $selected = ($sua && $row['id_nam'] == $n['id_nam']) ? "selected" : "";
                                        echo "<option value='{$n['id_nam']}' $selected>{$n['ten_nam_hoc']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="d-grid gap-2 mt-3">
                            <button type="submit" name="<?= $sua ? 'capnhat' : 'them' ?>" class="btn <?= $sua ? 'btn-warning' : 'btn-primary' ?> fw-bold py-2">
                                <i class="fas <?= $sua ? 'fa-save' : 'fa-plus-circle' ?> me-1"></i> <?= $sua ? 'LƯU THAY ĐỔI' : 'THÊM VÀO DANH SÁCH' ?>
                            </button>
                            <?php if($sua): ?> <a href="lop.php" class="btn btn-light border">Hủy bỏ</a> <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-xl-8">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small text-uppercase fw-bold">
                            <tr>
                                <th class="ps-4 py-3">Thông tin lớp</th>
                                <th>Năm học</th>
                                <th class="text-center">Sĩ số</th>
                                <th class="text-center">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $where = "WHERE 1=1";
                            if($filter_nam) $where .= " AND l.id_nam = $filter_nam";
                            if($filter_khoi) $where .= " AND l.khoi_lop = $filter_khoi";

                            $sql_list = "SELECT l.*, n.ten_nam_hoc, 
                                        (SELECT COUNT(*) FROM hoc_sinh WHERE ma_lop = l.ma_lop) as si_so
                                        FROM lop_hoc l
                                        JOIN nam_hoc n ON l.id_nam = n.id_nam
                                        $where
                                        ORDER BY n.ten_nam_hoc DESC, l.khoi_lop ASC, l.ten_lop ASC";
                            
                            $rs = mysqli_query($conn, $sql_list);
                            if (mysqli_num_rows($rs) > 0) {
                                while ($r = mysqli_fetch_assoc($rs)) {
                            ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark"><?= $r['ten_lop'] ?></div>
                                    <div class="small text-muted">Mã: <code><?= $r['ma_lop'] ?></code> | Khối <?= $r['khoi_lop'] ?></div>
                                </td>
                                <td><span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3"><?= $r['ten_nam_hoc'] ?></span></td>
                                <td class="text-center">
                                    <a href="hoc_sinh.php?ma_lop=<?= $r['ma_lop'] ?>" class="text-decoration-none fw-bold text-info">
                                        <i class="fas fa-users me-1"></i> <?= $r['si_so'] ?>
                                    </a>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group shadow-sm">
                                        <a href="lop.php?sua=<?= $r['ma_lop'] ?>" class="btn btn-white btn-sm text-primary border-end" title="Sửa"><i class="fas fa-edit"></i></a>
                                        <a href="lop.php?xoa=<?= $r['ma_lop'] ?>" onclick="return confirm('Lưu ý: Chỉ xóa được lớp trống. Tiếp tục?')" class="btn btn-white btn-sm text-danger" title="Xóa"><i class="fas fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php } } else { ?>
                                <tr><td colspan="4" class="text-center py-5 text-muted small">Không tìm thấy lớp học phù hợp.</td></tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .btn-white { background: #fff; border: 1px solid #dee2e6; }
    .btn-white:hover { background: #f8f9fa; }
    code { font-size: 0.85rem; color: #e83e8c; }
</style>

<?php include 'footer.php'; ?>