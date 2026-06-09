<?php 
include 'header.php'; 

// Chốt chặn bảo mật nếu chưa đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold m-0"><i class="fas fa-calendar-alt text-primary me-2"></i> KẾ HOẠCH ĐÀO TẠO</h4>
            <small class="text-muted">Hệ thống NEWM.VN - Năm học 2025-2026</small>
        </div>
        <div class="text-end">
            <span class="badge bg-primary px-3 py-2 shadow-sm">
                <i class="fas fa-user-circle me-1"></i> <?= $_SESSION['ho_ten'] ?> (<?= ucfirst($role) ?>)
            </span>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-header bg-white py-3">
            <h6 class="m-0 fw-bold text-secondary text-uppercase" style="font-size: 0.8rem; letter-spacing: 1px;">
                <i class="fas fa-list-ul me-2"></i> 
                <?= $role == 'giaovien' ? "Danh sách lớp dạy & Quản lý điểm" : "Thời khóa biểu & Chương trình học" ?>
            </h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr class="small text-muted">
                            <th class="ps-4 py-3">Môn học</th>
                            <th><?= $role == 'giaovien' ? "Lớp đảm nhận" : "Giảng viên" ?></th>
                            <th class="text-center">Kỳ học</th>
                            <th class="text-center">Số tiết/Tín chỉ</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // CÂU LỆNH SQL TỐI ƯU JOIN VỚI KY_HOC
                        if ($role == 'giaovien') {
                            $sql = "SELECT pc.*, l.ten_lop, m.ten_mon, m.so_tiet, gv.ho_ten, k.ten_ky 
                                    FROM phan_cong pc
                                    JOIN lop l ON pc.ma_lop = l.ma_lop
                                    JOIN mon_hoc m ON pc.ma_mon = m.ma_mon
                                    JOIN giao_vien gv ON pc.ma_gv = gv.ma_gv
                                    LEFT JOIN ky_hoc k ON pc.ky_hoc_id = k.id
                                    WHERE pc.ma_gv = '$user_id'
                                    ORDER BY k.id DESC";
                        } else {
                            // Xử lý an toàn cho học sinh
                            $sql = "SELECT pc.*, l.ten_lop, m.ten_mon, m.so_tiet, gv.ho_ten, k.ten_ky 
                                    FROM phan_cong pc
                                    JOIN lop l ON pc.ma_lop = l.ma_lop
                                    JOIN mon_hoc m ON pc.ma_mon = m.ma_mon
                                    JOIN giao_vien gv ON pc.ma_gv = gv.ma_gv
                                    LEFT JOIN ky_hoc k ON pc.ky_hoc_id = k.id
                                    JOIN hoc_sinh hs ON hs.ma_lop = l.ma_lop
                                    WHERE hs.ma_hs = '$user_id'
                                    ORDER BY k.id DESC";
                        }

                        $result = mysqli_query($conn, $sql);
                        if ($result && mysqli_num_rows($result) > 0):
                            while ($row = mysqli_fetch_assoc($result)):
                        ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark"><?= $row['ten_mon'] ?></div>
                                <div style="font-size: 11px;" class="text-primary fw-bold">ID: <?= $row['ma_mon'] ?></div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-blue-light rounded-circle p-2 me-2 text-primary" style="width:32px; height:32px; display:flex; align-items:center; justify-content:center; background: #eef2ff;">
                                        <i class="fas <?= $role == 'giaovien' ? 'fa-users' : 'fa-user-tie' ?> small"></i>
                                    </div>
                                    <div>
                                        <div class="small fw-bold"><?= $role == 'giaovien' ? $row['ten_lop'] : $row['ho_ten'] ?></div>
                                        <?php if($role != 'giaovien'): ?>
                                            <div style="font-size: 10px;" class="text-muted">Giảng viên bộ môn</div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border px-3"><?= $row['ten_ky'] ?? 'Chưa rõ' ?></span>
                            </td>
                            <td class="text-center small fw-bold text-secondary">
                                <?= $row['so_tiet'] ?? '45' ?> tiết
                            </td>
                            <td class="text-center">
                                <?php if($role == 'giaovien'): ?>
                                    <a href="nhap_diem.php?id_pc=<?= $row['id_pc'] ?>" class="btn btn-sm btn-primary shadow-sm px-3">
                                        <i class="fas fa-pen-nib me-1"></i> Nhập điểm
                                    </a>
                                <?php else: ?>
                                    <a href="xem_diem_mon.php?ma_mon=<?= $row['ma_mon'] ?>" class="btn btn-sm btn-outline-info px-3">
                                        <i class="fas fa-eye me-1"></i> Kết quả
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-calendar-times fa-3x mb-3" style="opacity: 0.2;"></i><br>
                                    Chưa có kế hoạch giảng dạy hoặc học tập nào được phân công.
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card bg-primary text-white border-0 rounded-4 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-info-circle fa-2x me-3" style="opacity: 0.5;"></i>
                    <small>Mọi thay đổi về lịch dạy và học vui lòng liên hệ phòng Đào tạo trước ít nhất 24h.</small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>