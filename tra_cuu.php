<?php 
session_start();
include("db.php");
include("header.php"); 
include("../sidebar.php"); // Nhúng sidebar NEWM

$role = $_SESSION['role'] ?? '';
$user_id = $_SESSION['user_id'] ?? ''; 

if (!$role) { header("Location: login.php"); exit(); }

// Xác định mã học sinh cần xem
$ma = ($role == 'hocsinh') ? $user_id : (isset($_GET['ma_hs']) ? mysqli_real_escape_string($conn, trim($_GET['ma_hs'])) : '');
?>

<div class="main-content">
    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center mb-4 mt-2">
            <div>
                <h4 class="fw-bold m-0 text-dark text-uppercase">
                    <i class="fas fa-chart-line text-warning me-2"></i>
                    <?= $role == 'giaovien' ? 'Quản lý bảng điểm' : 'Kết quả học tập cá nhân' ?>
                </h4>
            </div>
            <?php if ($ma != ''): ?>
                <button class="btn btn-dark shadow-sm btn-sm px-3" onclick="window.print()">
                    <i class="fas fa-print me-2"></i>In phiếu điểm
                </button>
            <?php endif; ?>
        </div>

        <?php if ($role == 'giaovien'): ?>
        <div class="card shadow-sm border-0 mb-4 rounded-3 overflow-hidden">
            <div class="card-body p-3 bg-white">
                <form method="get" class="row g-2 align-items-center">
                    <div class="col-md-5">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" name="ma_hs" class="form-control bg-light border-0 shadow-none" 
                                   placeholder="Nhập mã học sinh để tra cứu..."
                                   value="<?= htmlspecialchars($ma) ?>" required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary w-100 fw-bold shadow-sm" type="submit">TRA CỨU</button>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>

        <?php
        if ($ma != '') {
            $sql = "
                SELECT 
                    hs.ma_hs, hs.ho_ten, l.ten_lop, m.ten_mon, pc.hoc_ky,
                    bd.diem_mieng, bd.diem_15p, bd.diem_1tiet, bd.diem_thi_hk,
                    ROUND((bd.diem_mieng + bd.diem_15p + bd.diem_1tiet*2 + bd.diem_thi_hk*3)/7, 2) AS tb_mon
                FROM hoc_sinh hs
                JOIN lop_hoc l ON hs.ma_lop = l.ma_lop
                JOIN bang_diem bd ON bd.ma_hs = hs.ma_hs
                JOIN phan_cong pc ON bd.id_pc = pc.id_pc
                JOIN mon_hoc m ON pc.ma_mon = m.ma_mon
                WHERE hs.ma_hs = '$ma'
                ORDER BY pc.hoc_ky ASC, m.ten_mon ASC
            ";

            $rs = mysqli_query($conn, $sql);
            
            if ($rs && mysqli_num_rows($rs) > 0) {
                $data = mysqli_fetch_all($rs, MYSQLI_ASSOC);
                $info = $data[0];
                
                $tong_diem = 0;
                foreach($data as $item) { $tong_diem += $item['tb_mon']; }
                $dtb_hk = round($tong_diem / count($data), 2);
        ?>
                <div class="row mb-4 g-3">
                    <div class="col-md-8">
                        <div class="card border-0 shadow-sm bg-dark text-white p-4 rounded-4 position-relative overflow-hidden">
                            <div class="position-relative z-index-1 d-flex align-items-center">
                                <div class="bg-warning text-dark me-4 shadow-lg d-flex align-items-center justify-content-center" 
                                     style="width:70px; height:70px; border-radius:18px;">
                                    <i class="fas fa-user-graduate fa-2x"></i>
                                </div>
                                <div>
                                    <h3 class="mb-1 fw-bold"><?= $info['ho_ten'] ?></h3>
                                    <p class="mb-0 opacity-75 fs-6">
                                        <span class="me-3"><i class="fas fa-id-card me-1"></i> <?= $info['ma_hs'] ?></span>
                                        <span><i class="fas fa-door-open me-1"></i> Lớp: <?= $info['ten_lop'] ?></span>
                                    </p>
                                </div>
                            </div>
                            <i class="fas fa-shield-alt position-absolute" style="right: -20px; bottom: -20px; font-size: 150px; opacity: 0.1; color: #fff;"></i>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm p-4 rounded-4 h-100 text-center bg-white border-top border-warning border-5">
                            <p class="text-muted small mb-1 text-uppercase fw-800">Điểm trung bình học kỳ</p>
                            <h1 class="display-4 mb-0 fw-900 text-dark"><?= $dtb_hk ?></h1>
                            <div class="mt-2">
                                <?php 
                                    $rank = $dtb_hk >= 8 ? 'GIỎI' : ($dtb_hk >= 6.5 ? 'KHÁ' : ($dtb_hk >= 5 ? 'TB' : 'YẾU'));
                                    $color = $dtb_hk >= 8 ? 'bg-warning text-dark' : ($dtb_hk >= 6.5 ? 'bg-dark text-white' : 'bg-secondary text-white');
                                ?>
                                <span class="badge <?= $color ?> px-4 py-2 rounded-pill fs-6 fw-bold shadow-sm"><?= $rank ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 text-center">
                            <thead class="bg-dark text-white">
                                <tr class="small text-uppercase fw-bold">
                                    <th class="text-start ps-4 py-3">Môn học & Học kỳ</th>
                                    <th>Miệng</th>
                                    <th>15 Phút</th>
                                    <th>1 Tiết</th>
                                    <th>Thi HK</th>
                                    <th class="bg-warning text-dark">Trung bình</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white">
                                <?php foreach ($data as $r): ?>
                                <tr>
                                    <td class="text-start ps-4">
                                        <div class="fw-bold text-dark fs-6"><?= $r['ten_mon'] ?></div>
                                        <div class="small text-muted italic"><?= $r['hoc_ky'] ?></div>
                                    </td>
                                    <td><span class="badge bg-light text-dark fw-normal"><?= $r['diem_mieng'] ?></span></td>
                                    <td><span class="badge bg-light text-dark fw-normal"><?= $r['diem_15p'] ?></span></td>
                                    <td><span class="badge bg-light text-dark fw-normal"><?= $r['diem_1tiet'] ?></span></td>
                                    <td><span class="badge bg-light text-dark fw-normal"><?= $r['diem_thi_hk'] ?></span></td>
                                    <td class="fw-bold text-dark fs-6" style="background-color: rgba(255, 159, 28, 0.1);"><?= $r['tb_mon'] ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 bg-white border-start border-warning border-4 p-3">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-calculator text-warning me-3 fa-lg"></i>
                        <span class="text-muted small">
                            <b>Quy tắc tính điểm:</b> Điểm trung bình môn được tính theo trọng số: 
                            $TB = \frac{Miệng + 15p + (1 Tiết \times 2) + (Thi HK \times 3)}{7}$. Kết quả được làm tròn 2 chữ số thập phân.
                        </span>
                    </div>
                </div>
        <?php
            } else {
                echo '<div class="card border-0 shadow-sm p-5 text-center rounded-4 bg-white">
                        <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted fw-bold">Dữ liệu đang được cập nhật...</h5>
                        <p class="text-muted mb-0 small">Học sinh chưa có điểm trong hệ thống cho kỳ này.</p>
                      </div>';
            }
        }
        ?>
    </div>
</div>

<style>
    .fw-800 { font-weight: 800; }
    .fw-900 { font-weight: 900; }
    .italic { font-style: italic; }
    .btn-primary { background-color: var(--primary-color) !important; border: none; color: #000 !important; }
    .btn-primary:hover { background-color: #e68a00 !important; }
    
    @media print {
        .sidebar, .btn, .card-body form, .mt-4 { display: none !important; }
        .main-content { margin-left: 0 !important; padding: 0 !important; }
        .card { shadow: none !important; border: 1px solid #ddd !important; }
    }
</style>

<?php include("footer.php"); ?>