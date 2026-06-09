<?php
session_start();
include 'db.php';

// Kiểm tra quyền (chỉ giáo viên/admin mới được xóa)
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'giaovien') {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id'])) {
    $ma_gv = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Thực hiện xóa
    $sql = "DELETE FROM giao_vien WHERE ma_gv = '$ma_gv'";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Đã xóa giáo viên thành công!'); window.location='giaovien.php';</script>";
    } else {
        echo "<script>alert('Lỗi khi xóa: " . mysqli_error($conn) . "'); window.location='giaovien.php';</script>";
    }
} else {
    header("Location: giaovien.php");
}
?>