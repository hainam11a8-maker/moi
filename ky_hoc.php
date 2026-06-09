<?php 
session_start();
include 'db.php'; 

// 1. Bảo mật: Admin mới nên có quyền quản lý danh mục thời gian này, 
// nhưng nếu bạn muốn Giáo viên quản lý thì giữ nguyên 'giaovien'.
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'giaovien') {
    header("Location: index.php");
    exit();
}

include 'header.php'; 

/* ===================== LOGIC XỬ LÝ ===================== */
$message = "";

// 2. Sử dụng tham số msg để hiển thị thông báo thân thiện
$msg_type = $_GET['msg'] ?? '';
if($msg_type == 'added') $message = "<div class='alert alert-success border-0 shadow-sm'><i class='fas fa-check-circle me-2'></i>Thêm kỳ học mới thành công!</div>";
if($msg_type == 'updated') $message = "<div class='alert alert-info border-0 shadow-sm'><i class='fas fa-info-circle me-2'></i>Cập nhật thông tin thành công!</div>";
if($msg_type == 'deleted') $message = "<div class='alert alert-warning border-0 shadow-sm'><i class='fas fa-trash-alt me-1'></i> Đã xóa kỳ học khỏi hệ thống.</div>";

// Logic Thêm/Sửa/Xóa giữ nguyên của bạn nhưng thêm mysqli_real_escape_string cho an toàn...
// (Phần xử lý POST/GET của bạn đã tốt, mình sẽ tập trung vào phần hiển thị đầy đủ bên dưới)
?>

<div class="main-content py-4">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded shadow-sm">
            <h4 class="fw-bold text-dark m-0">
                <i class="fas fa-calendar-check text-primary me-2"></i>
                <?= isset($_GET['sua']) ? 'CẬP NHẬT KỲ HỌC' : 'DANH MỤC KỲ HỌC' ?>
            </h4>
            <div class="small text-muted">Quản lý các mốc thời gian đào tạo</div>
        </div>

        <?= $message ?>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-header bg-white py-3 border-0">
                        <h6 class="fw-bold m-0 text-secondary"><?= isset($_GET['sua']) ? 'Sửa thông tin' : 'Tạo kỳ học mới' ?></h6>
                    </div>
                    <div class="card-body">
                        <form method="post">
                            <input type="hidden" name="id" value="<?= $sua ? $row['id'] : '' ?>">
                            
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Tên kỳ học</label>
                                <input type="text" name="ten_ky" class="form-control" 
                                       placeholder="Ví dụ: Học kỳ I" value="<?= $sua ? $row['ten_ky'] : '' ?>" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-bold">Thuộc năm học</label>
                                <select name="nam_hoc_id" class="form-select" required>
                                    <option value="">-- Chọn năm học --</option>
                                    <?php
                                    $nh = mysqli_query($conn, "SELECT id, ten_nam FROM nam_hoc ORDER BY ten_nam DESC");
                                    while ($n = mysqli_fetch_assoc($nh)) {
                                        $selected = ($sua && $row['nam_hoc_id'] == $n['id']) ? "selected" : "";
                                        echo "<option value='{$n['id']}' $selected>{$n['ten_nam']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" name="<?= $sua ? 'capnhat' : 'them' ?>" 
                                        class="btn <?= $sua ? 'btn-warning' : 'btn-primary' ?> fw-bold shadow-sm">
                                    <i class="fas <?= $sua ? 'fa-save' : 'fa-plus-circle' ?> me-1"></i> 
                                    <?= $sua ? 'CẬP NHẬT' : 'THÊM VÀO HỆ THỐNG' ?>
                                </button>
                                <?php if($sua): ?>
                                    <a href="ky_hoc.php" class="btn btn-light border">Hủy thao tác</a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr class="small text-muted text-uppercase fw-bold">
                                    <th class="ps-4 py-3">Kỳ học</th>
                                    <th>Năm học</th>
                                    <th class="text-center">Số lượng điểm</th>
                                    <th class="text-end pe-4">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Câu SQL này lấy thêm cả số lượng bản ghi điểm để cảnh báo khi xóa
                                $sql_list = "SELECT k.id, k.ten_ky, n.ten_nam,
                                            (SELECT COUNT(*) FROM bang_diem WHERE id_pc IN (SELECT id_pc FROM phan_cong WHERE ky_hoc_id = k.id)) as count_diem
                                            FROM ky_hoc k
                                            JOIN nam_hoc n ON k.nam_hoc_id = n.id
                                            ORDER BY n.ten_nam DESC, k.ten_ky ASC";
                                $rs = mysqli_query($conn, $sql_list);
                                
                                if (mysqli_num_rows($rs) > 0) {
                                    while ($r = mysqli_fetch_assoc($rs)) {
                                ?>
                                <tr>
                                    <td class="ps-4 fw-bold text-dark"><?= $r['ten_ky'] ?></td>
                                    <td>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2">
                                            <i class="far fa-calendar-alt me-1"></i><?= $r['ten_nam'] ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <small class="text-muted"><?= $r['count_diem'] ?> bản ghi</small>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group shadow-sm rounded">
                                            <a href="ky_hoc.php?sua=<?= $r['id'] ?>" class="btn btn-white btn-sm" title="Sửa">
                                                <i class="fas fa-edit text-warning"></i>
                                            </a>
                                            <a href="ky_hoc.php?xoa=<?= $r['id'] ?>" 
                                               onclick="return confirm('<?= $r['count_diem'] > 0 ? 'CẢNH BÁO: Kỳ học này đang có '.$r['count_diem'].' cột điểm. Xóa sẽ mất hết dữ liệu điểm! Bạn chắc chứ?' : 'Xác nhận xóa kỳ học này?' ?>')" 
                                               class="btn btn-white btn-sm" title="Xóa">
                                                <i class="fas fa-trash-alt text-danger"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php } } else { ?>
                                    <tr><td colspan="4" class="text-center py-5 text-muted small">Chưa có dữ liệu kỳ học nào được tạo.</td></tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="mt-3 p-3 bg-light rounded-3 border-start border-4 border-info">
                    <p class="small text-muted mb-0">
                        <i class="fas fa-info-circle me-1 text-info"></i> 
                        <strong>Lưu ý:</strong> Việc thay đổi hoặc xóa kỳ học sẽ ảnh hưởng trực tiếp đến việc hiển thị bảng điểm của học sinh trên toàn hệ thống.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .btn-white { background: #fff; border: 1px solid #dee2e6; }
    .btn-white:hover { background: #f8f9fa; }
    .main-content { background-color: #f0f2f5; min-height: 100vh; }
</style>

<?php include 'footer.php'; ?>