<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

include_once("db.php"); 
$role = $_SESSION['role']; 
$user_name = $_SESSION['user_name'];
$current_page = basename($_SERVER['PHP_SELF']);

// Lấy thông tin năm học hiện tại
$ten_nam_hien_tai = "2025-2026";
$sql_nam = "SELECT ten_nam_hoc FROM nam_hoc ORDER BY id_nam DESC LIMIT 1";
$res_nam = mysqli_query($conn, $sql_nam);
if ($res_nam && mysqli_num_rows($res_nam) > 0) {
    $row_nam = mysqli_fetch_assoc($res_nam);
    $ten_nam_hien_tai = $row_nam['ten_nam_hoc'];
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ Thống NEWM.VN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@600&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=4.0">
</head>
<body>

<div class="sidebar shadow">
    <div class="brand-container">
        <a href="index.php" style="text-decoration: none;">
            <div class="logo-box">
                <img src="img/logo_newm.png" alt="NEWM LOGO" class="brand-logo">
            </div>
            <span class="brand-name">NEWM<span class="brand-dot">.</span>VN</span>
        </a>
    </div>

    <div class="user-info-card">
        <span class="user-name-label">
            <i class="fas <?= $role == 'admin' ? 'fa-user-cog' : ($role == 'giaovien' ? 'fa-chalkboard-teacher' : 'fa-user-graduate') ?> me-1"></i> 
            <?= htmlspecialchars($user_name) ?>
        </span>
        <span class="badge <?= $role == 'admin' ? 'bg-danger' : ($role == 'giaovien' ? 'bg-warning text-dark' : 'bg-info') ?> mb-2">
            <?= strtoupper($role) ?>
        </span>
        <span class="year-text">Niên khóa: <?= $ten_nam_hien_tai ?></span>
    </div>

    <nav>
        <a href="index.php" class="<?= $current_page == 'index.php' ? 'active' : '' ?>">
            <i class="fa fa-home"></i> Trang chủ
        </a>

        <?php if ($role == 'admin' || $role == 'giaovien'): ?>
            <div class="nav-label">Quản lý hệ thống</div>
            
            <a href="hoc_sinh.php" class="<?= $current_page == 'hoc_sinh.php' ? 'active' : '' ?>">
                <i class="fa fa-graduation-cap"></i> Hồ sơ học sinh
            </a>
            
            <a href="diem_quanly.php" class="<?= ($current_page == 'diem_quanly.php' || $current_page == 'diem.php') ? 'active' : '' ?>">
                <i class="fa fa-edit"></i> Quản lý điểm số
            </a>

            <a href="lop.php" class="<?= $current_page == 'lop.php' ? 'active' : '' ?>">
                <i class="fa fa-school"></i> Danh sách lớp
            </a>

            <?php if ($role == 'admin'): ?>
                <div class="nav-label">Quản trị</div>
                <a href="giao_vien.php" class="<?= $current_page == 'giao_vien.php' ? 'active' : '' ?>">
                    <i class="fa fa-users-cog"></i> Quản lý giáo viên
                </a>
                <a href="nam_hoc.php" class="<?= $current_page == 'nam_hoc.php' ? 'active' : '' ?>">
                    <i class="fa fa-calendar-check"></i> Cấu hình năm học
                </a>
            <?php endif; ?>

        <?php else: ?>
            <div class="nav-label">Học tập</div>
            <a href="tra_cuu.php" class="<?= $current_page == 'tra_cuu.php' ? 'active' : '' ?>">
                <i class="fa fa-search"></i> Tra cứu kết quả
            </a>
            <a href="thong_tin_ca_nhan.php" class="<?= $current_page == 'thong_tin_ca_nhan.php' ? 'active' : '' ?>">
                <i class="fa fa-user-cog"></i> Thông tin cá nhân
            </a>
        <?php endif; ?>

        <div class="mt-4 pt-3 border-top border-secondary">
            <a href="logout.php" class="text-danger">
                <i class="fa fa-sign-out-alt"></i> Đăng xuất
            </a>
        </div>
    </nav>
</div>

<div class="main-content">