<?php
/* ============================================================
   FILE: db.php - Cấu hình hệ thống vnEdu PRO
   ============================================================ */

// 1. Thiết lập múi giờ Việt Nam (Chuẩn cho lịch học và ngày nhập điểm)
date_default_timezone_set('Asia/Ho_Chi_Minh');

// 2. Cấu hình thông số kết nối
$host = "localhost";
$user = "root";
$pass = "";
$db   = "ql_hs";

$conn = mysqli_connect($host, $user, $pass, $db);

// 3. Kiểm tra kết nối
if (!$conn) {
    die("<div style='color:red; font-family:sans-serif;'>
            <h3>Lỗi kết nối CSDL!</h3> 
            Vui lòng kiểm tra lại thông số trong file db.php hoặc máy chủ MySQL.
         </div>");
}

// 4. Thiết lập bảng mã hiển thị tiếng Việt (utf8mb4 hỗ trợ tốt cả biểu tượng)
mysqli_set_charset($conn, "utf8mb4");

// 5. Khởi động Session (Để tránh việc phải gọi session_start() ở mọi file)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ============================================================
   CÁC HÀM TIỆN ÍCH DÙNG CHUNG (GLOBAL FUNCTIONS)
   ============================================================ */

/**
 * Chống SQL Injection và làm sạch dữ liệu đầu vào
 */
function clean($data) {
    global $conn;
    return mysqli_real_escape_string($conn, trim($data));
}

/**
 * Hàm kiểm tra quyền truy cập (Chặn truy cập trái phép)
 * @param string $role_required 'giaovien' hoặc 'hocsinh'
 */
function check_access($role_required) {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== $role_required) {
        header("Location: login.php?error=access_denied");
        exit();
    }
}

/**
 * Hàm định dạng ngày tháng theo kiểu Việt Nam (d/m/Y)
 */
function format_date($date) {
    return date("d/m/Y", strtotime($date));
}
?>