<?php 
session_start(); 
include 'db.php'; 
include 'header.php'; 

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
?>

<div class="main-content py-4">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded shadow-sm">
            <div>
                <h4 class="fw-bold text-dark m-0">Chào <?= $role == 'admin' ? 'Quản trị viên' : ($role == 'giaovien' ? 'Thầy/Cô' : 'Em') ?>, <?= htmlspecialchars($user_name) ?>!</h4>
                <small class="text-muted">Hệ thống quản lý giáo dục NEWM.VN</small>
            </div>
            <div class="text-end">
                <span class="badge <?= $role == 'admin' ? 'bg-danger' : ($role == 'giaovien' ? 'bg-warning text-dark' : 'bg-info') ?> px-3 py-2 rounded-pill shadow-sm">
                    <i class="fas fa-user-shield me-1"></i> <?= strtoupper($role) ?>
                </span>
            </div>
        </div>

        <?php if ($role == 'admin'): ?>
            <div class="row g-3 mb-4">
                <?php 
                $stats = [
                    ['GV', 'giao_vien', 'fa-user-tie', 'bg-danger'],
                    ['HS', 'hoc_sinh', 'fa-user-graduate', 'bg-primary'],
                    ['Lớp', 'lop_hoc', 'fa-school', 'bg-success'],
                    ['Môn', 'mon_hoc', 'fa-book', 'bg-info']
                ];
                foreach($stats as $s): 
                    $count = mysqli_num_rows(mysqli_query($conn, "SELECT 1 FROM $s[1]"));
                ?>
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="<?= $s[3] ?> text-white p-3 rounded-3 me-3">
                                <i class="fas <?= $s[2] ?> fa-lg"></i>
                            </div>
                            <div>
                                <small class="text-muted fw-bold"><?= $s[0] ?></small>
                                <h4 class="fw-bold mb-0"><?= $count ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <h6 class="fw-bold text-uppercase text-muted mb-3"><i class="fas fa-tools me-2"></i>Thao tác nhanh</h6>
            <div class="row g-3">
                <div class="col-6 col-md-2 text-center">
                    <a href="giao_vien.php" class="card p-3 text-decoration-none text-dark shadow-sm border-0 action-card">
                        <i class="fas fa-users-cog fa-2x text-danger mb-2"></i>
                        <div class="small fw-bold">Quản lý GV</div>
                    </a>
                </div>
                <div class="col-6 col-md-2 text-center">
                    <a href="nam_hoc.php" class="card p-3 text-decoration-none text-dark shadow-sm border-0 action-card">
                        <i class="fas fa-calendar-alt fa-2x text-dark mb-2"></i>
                        <div class="small fw-bold">Niên khóa</div>
                    </a>
                </div>
            </div>

        <?php elseif ($role == 'giaovien'): ?>
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card bg-primary text-white border-0 shadow-sm p-3">
                        <small class="opacity-75">SỐ LỚP ĐANG DẠY</small>
                        <h2 class="fw-bold"><?= mysqli_num_rows(mysqli_query($conn, "SELECT DISTINCT ma_lop FROM phan_cong WHERE ma_gv = '$user_id'")) ?></h2>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-success text-white border-0 shadow-sm p-3">
                        <small class="opacity-75">TỔNG HỌC SINH QUẢN LÝ</small>
                        <h2 class="fw-bold"><?= mysqli_num_rows(mysqli_query($conn, "SELECT ma_hs FROM hoc_sinh")) ?></h2>
                    </div>
                </div>
            </div>

            <h6 class="fw-bold text-uppercase text-muted mb-3"><i class="fas fa-edit me-2"></i>Nghiệp vụ sư phạm</h6>
            <div class="row g-3">
                <div class="col-6 col-md-3">
                    <a href="diem_quanly.php" class="card p-4 text-center text-decoration-none text-dark shadow-sm border-0 action-card">
                        <i class="fas fa-pen-nib fa-2x text-warning mb-2"></i>
                        <div class="fw-bold">Nhập/Sửa điểm</div>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="hoc_sinh.php" class="card p-4 text-center text-decoration-none text-dark shadow-sm border-0 action-card">
                        <i class="fas fa-id-card fa-2x text-primary mb-2"></i>
                        <div class="fw-bold">Hồ sơ học sinh</div>
                    </a>
                </div>
            </div>

        <?php else: ?>
            <div class="row g-3">
                <div class="col-md-8">
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-body">
                            <h6 class="fw-bold"><i class="fas fa-chart-line me-2 text-info"></i>Tóm tắt kết quả mới nhất</h6>
                            <div class="table-responsive mt-3">
                                <table class="table table-sm align-middle">
                                    <thead>
                                        <tr class="text-muted small">
                                            <th>Môn học</th>
                                            <th class="text-center">Trung bình</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $sql_hs = "SELECT m.ten_mon, b.* FROM bang_diem b 
                                                   JOIN phan_cong p ON b.id_pc = p.id_pc
                                                   JOIN mon_hoc m ON p.ma_mon = m.ma_mon
                                                   WHERE b.ma_hs = '$user_id' LIMIT 5";
                                        $res_hs = mysqli_query($conn, $sql_hs);
                                        while($d = mysqli_fetch_assoc($res_hs)):
                                            $tb = ($d['diem_mieng'] + $d['diem_15p'] + $d['diem_1tiet']*2 + $d['diem_thi_hk']*3) / 7;
                                        ?>
                                        <tr>
                                            <td class="fw-bold"><?= $d['ten_mon'] ?></td>
                                            <td class="text-center"><span class="badge bg-info-subtle text-info"><?= round($tb, 1) ?></span></td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                            <a href="tra_cuu.php" class="btn btn-sm btn-outline-info w-100">Xem toàn bộ học bạ</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <div class="card border-0 shadow-sm p-4 bg-light">
                        <i class="fas fa-user-circle fa-4x text-secondary mb-3"></i>
                        <h5 class="fw-bold mb-0"><?= $user_name ?></h5>
                        <p class="text-muted small">Mã số: <?= $user_id ?></p>
                        <a href="thong_tin_ca_nhan.php" class="btn btn-dark btn-sm rounded-pill px-4">Thông tin cá nhân</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    body { background-color: #f0f2f5; }
    .action-card { transition: all 0.3s; border-radius: 15px !important; }
    .action-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; background-color: #fff !important; }
    .badge-success-subtle { background: #d1e7dd; color: #0f5132; }
</style>

<?php include 'footer.php'; ?>