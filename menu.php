<?php
$current_page = basename($_SERVER['PHP_SELF']);
$base_url = "/ql_hs"; 
?>

<div class="sidebar shadow">
    <div class="sidebar-user text-center py-4 px-3">
        <div class="position-relative d-inline-block mb-3">
            <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['user_name']) ?>&background=38bdf8&color=fff&size=128" 
                 class="rounded-circle shadow-sm border border-2 border-info" width="70" alt="Avatar">
            <span class="status-indicator"></span>
        </div>
        <h6 class="mb-0 fw-bold text-white small"><?= $_SESSION['user_name'] ?></h6>
        <p class="text-muted mb-0" style="font-size: 11px;"><?= strtoupper($_SESSION['role']) ?></p>
    </div>

    <div class="menu-container custom-scrollbar">
        <nav class="nav flex-column">
            
            <div class="menu-label">Hệ thống</div>
            <a class="nav-link <?= $current_page == 'index.php' ? 'active' : '' ?>" href="<?= $base_url ?>/index.php">
                <i class="fas fa-th-large"></i> Bảng điều khiển
            </a>

            <div class="menu-label">Quản lý đào tạo</div>
            
            <a class="nav-link <?= in_array($current_page, ['hoc_sinh.php', 'lop.php']) ? 'active' : '' ?>" 
               data-bs-toggle="collapse" href="#menuStudent" role="button">
                <i class="fas fa-graduation-cap"></i> Tổ chức lớp học
                <i class="fas fa-chevron-down ms-auto small opacity-50"></i>
            </a>
            <div class="collapse <?= in_array($current_page, ['hoc_sinh.php', 'lop.php']) ? 'show' : '' ?> ps-3" id="menuStudent">
                <a class="nav-link small py-2 <?= $current_page == 'hoc_sinh.php' ? 'text-info' : '' ?>" href="<?= $base_url ?>/pages/hoc_sinh.php">
                    <i class="fas fa-minus me-2 small opacity-50"></i> Hồ sơ học sinh
                </a>
                <a class="nav-link small py-2 <?= $current_page == 'lop.php' ? 'text-info' : '' ?>" href="<?= $base_url ?>/pages/lop.php">
                    <i class="fas fa-minus me-2 small opacity-50"></i> Danh mục lớp
                </a>
            </div>

            <a class="nav-link" data-bs-toggle="collapse" href="#menuConfig" role="button">
                <i class="fas fa-cog"></i> Cấu hình đào tạo
                <i class="fas fa-chevron-down ms-auto small opacity-50"></i>
            </a>
            <div class="collapse <?= in_array($current_page, ['nam_hoc.php', 'ky_hoc.php', 'mon_hoc.php']) ? 'show' : '' ?> ps-3" id="menuConfig">
                <a class="nav-link small py-2" href="<?= $base_url ?>/pages/nam_hoc.php"> Năm học</a>
                <a class="nav-link small py-2" href="<?= $base_url ?>/pages/ky_hoc.php"> Kỳ học</a>
                <a class="nav-link small py-2" href="<?= $base_url ?>/pages/mon_hoc.php"> Môn học</a>
            </div>

            <div class="menu-label">Khảo thí & Điểm</div>
            <a class="nav-link <?= $current_page == 'diem.php' ? 'active' : '' ?>" href="<?= $base_url ?>/pages/diem.php">
                <i class="fas fa-edit"></i> Sổ điểm điện tử
            </a>
            <a class="nav-link <?= $current_page == 'tra_cuu.php' ? 'active' : '' ?>" href="<?= $base_url ?>/pages/tra_cuu.php">
                <i class="fas fa-chart-line"></i> Thống kê kết quả
            </a>

            <div class="menu-label">Khác</div>
            <a class="nav-link" href="#"><i class="fas fa-bullhorn"></i> Thông báo</a>
            <a class="nav-link" href="#"><i class="fas fa-history"></i> Nhật ký hệ thống</a>
        </nav>
    </div>

    <div class="sidebar-footer mt-auto p-3">
        <a href="<?= $base_url ?>/logout.php" class="btn btn-outline-danger w-100 btn-sm rounded-pill">
            <i class="fas fa-power-off me-2"></i> Đăng xuất
        </a>
    </div>
</div>