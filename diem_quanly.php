<?php 
session_start();
include 'db.php';
include 'header.php';

if (file_exists('menu.php')) { include 'menu.php'; } else { include '../menu.php'; }

if (!isset($_SESSION['role'])) { header("Location: login.php"); exit(); }

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];
$filter_lop = $_GET['lop'] ?? '';
$filter_hk = $_GET['hoc_ky'] ?? '';

// SQL MỚI: Bỏ qua bảng phan_cong, lấy trực tiếp từ bảng bang_diem
// LEFT JOIN để nếu học sinh chưa có điểm thì vẫn hiện tên trong danh sách
$sql_list = "SELECT hs.ho_ten, hs.ma_hs, l.ten_lop, m.ten_mon, d.hoc_ky, 
                    d.id_diem, d.diem_mieng, d.diem_15p, d.diem_1tiet, d.diem_thi_hk, d.diem_trung_binh, d.xep_loai
             FROM hoc_sinh hs
             JOIN lop_hoc l ON hs.ma_lop = l.ma_lop
             LEFT JOIN bang_diem d ON hs.ma_hs = d.ma_hs
             LEFT JOIN mon_hoc m ON d.ma_mon = m.ma_mon
             WHERE 1=1";

if ($filter_lop != '') $sql_list .= " AND l.ma_lop = '" . mysqli_real_escape_string($conn, $filter_lop) . "'";
if ($filter_hk != '') $sql_list .= " AND d.hoc_ky = '" . mysqli_real_escape_string($conn, $filter_hk) . "'";

// Nếu là giáo viên, bạn cần một cách khác để lọc (ví dụ lọc theo lớp chủ nhiệm hoặc cột ma_gv trong bang_diem)
// Ở đây tôi tạm đóng lại để Admin thấy hết dữ liệu
// if ($role == 'giaovien') $sql_list .= " AND d.ma_gv = '$user_id'";

$sql_list .= " ORDER BY l.ten_lop ASC, hs.ho_ten ASC";
$res_list = mysqli_query($conn, $sql_list);
?>

<div class="main-content" style="margin-left: 260px; padding: 20px; background: #f8f9fa; min-height: 100vh;">
    <div class="container-fluid">
        <h4 class="fw-bold mb-4"><i class="fas fa-star text-warning me-2"></i>QUẢN LÝ ĐIỂM SỐ</h4>
        
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">LỌC THEO LỚP</label>
                        <select name="lop" class="form-select border-0 bg-light">
                            <option value="">-- Tất cả các lớp --</option>
                            <?php 
                            $lops = mysqli_query($conn, "SELECT * FROM lop_hoc ORDER BY ten_lop ASC");
                            while($l = mysqli_fetch_assoc($lops)) {
                                echo "<option value='{$l['ma_lop']}' ".($filter_lop==$l['ma_lop']?'selected':'').">{$l['ten_lop']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">HỌC KỲ</label>
                        <select name="hoc_ky" class="form-select border-0 bg-light">
                            <option value="">-- Tất cả --</option>
                            <option value="Học kỳ 1" <?= $filter_hk == 'Học kỳ 1' ? 'selected' : '' ?>>Học kỳ 1</option>
                            <option value="Học kỳ 2" <?= $filter_hk == 'Học kỳ 2' ? 'selected' : '' ?>>Học kỳ 2</option>
                        </select>
                    </div>
                    <div class="col-md-5 d-flex gap-2">
                        <button type="submit" class="btn btn-dark"><i class="fas fa-filter me-2"></i>Lọc</button>
                        <a href="diem_quanly.php" class="btn btn-outline-secondary">Làm mới</a>
                        <a href="them_diem_le.php" class="btn btn-primary ml-auto">+ Nhập lẻ</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-dark text-white text-center">
                        <tr>
                            <th>Học sinh</th><th>Lớp</th><th>Môn</th><th>Kỳ</th><th>Miệng</th><th>15p</th><th>1 Tiết</th><th>Thi HK</th><th class="bg-primary">ĐTB</th><th>Xếp loại</th><th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($res_list) > 0): while($row = mysqli_fetch_assoc($res_list)): ?>
                        <?php if($row['ten_mon'] || $filter_lop != ''): ?>
                        <tr class="text-center">
                            <td class="text-start"><b><?= $row['ho_ten'] ?></b><br><small><?= $row['ma_hs'] ?></small></td>
                            <td><?= $row['ten_lop'] ?></td>
                            <td><?= $row['ten_mon'] ?? '<span class="text-muted">Chưa có điểm</span>' ?></td>
                            <td><?= $row['hoc_ky'] ?? '-' ?></td>
                            <td><?= $row['diem_mieng'] ?? '-' ?></td>
                            <td><?= $row['diem_15p'] ?? '-' ?></td>
                            <td><?= $row['diem_1tiet'] ?? '-' ?></td>
                            <td><?= $row['diem_thi_hk'] ?? '-' ?></td>
                            <td class="fw-bold text-primary"><?= $row['diem_trung_binh'] ?? '-' ?></td>
                            <td>
                                <span class="badge <?= $row['id_diem'] ? 'bg-info text-dark' : 'bg-light text-muted' ?>">
                                    <?= $row['xep_loai'] ?? 'Trống' ?>
                                </span>
                            </td>
                            <td>
                                <?php if($row['id_diem']): ?>
                                    <a href="sua_diem.php?id=<?= $row['id_diem'] ?>" class="btn btn-sm btn-outline-warning"><i class="fas fa-edit"></i></a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endif; ?>
                        <?php endwhile; else: ?>
                        <tr><td colspan="11" class="text-center py-4">Không tìm thấy dữ liệu phù hợp.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>