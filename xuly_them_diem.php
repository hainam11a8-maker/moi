<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Lấy dữ liệu từ form
    $ma_hs = mysqli_real_escape_string($conn, $_POST['ma_hs']);
    $ma_mon = mysqli_real_escape_string($conn, $_POST['ma_mon']);
    $ma_lop = mysqli_real_escape_string($conn, $_POST['ma_lop']);
    $hoc_ky = mysqli_real_escape_string($conn, $_POST['hoc_ky']);
    
    // Nhận điểm từ form
    $d_mieng = !empty($_POST['diem_mieng']) ? $_POST['diem_mieng'] : 0;
    $d_15p   = !empty($_POST['diem_15p'])   ? $_POST['diem_15p']   : 0;
    $d_1tiet = !empty($_POST['diem_1tiet']) ? $_POST['diem_1tiet'] : 0;
    $d_thi   = !empty($_POST['diem_thi_hk']) ? $_POST['diem_thi_hk'] : 0;

    // 2. Tính ĐTB (Hệ số: Miệng 1, 15p 1, 1tiet 2, Thi 3 => Tổng hệ số 7)
    $dtb = ($d_mieng + $d_15p + ($d_1tiet * 2) + ($d_thi * 3)) / 7;
    $dtb = round($dtb, 1);

    // 3. Xếp loại
    $xeploai = 'Yếu';
    if ($dtb >= 8.0) $xeploai = 'Giỏi';
    elseif ($dtb >= 6.5) $xeploai = 'Khá';
    elseif ($dtb >= 5.0) $xeploai = 'Trung bình';

    // 4. Kiểm tra xem học sinh đã có điểm môn này ở học kỳ này chưa
    // Lưu ý: Tôi đổi từ check id_pc sang check ma_hs + ma_mon + hoc_ky
    $check_sql = "SELECT id_diem FROM bang_diem 
                  WHERE ma_hs = '$ma_hs' AND ma_mon = '$ma_mon' AND hoc_ky = '$hoc_ky'";
    $check = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check) > 0) {
        // Nếu đã có điểm thì cập nhật (UPDATE)
        $sql_save = "UPDATE bang_diem SET 
                     diem_mieng='$d_mieng', 
                     diem_15p='$d_15p', 
                     diem_1tiet='$d_1tiet', 
                     diem_thi_hk='$d_thi', 
                     diem_trung_binh='$dtb', 
                     xep_loai='$xeploai' 
                     WHERE ma_hs='$ma_hs' AND ma_mon='$ma_mon' AND hoc_ky='$hoc_ky'";
    } else {
        // Nếu chưa có thì thêm mới (INSERT)
        // Lưu ý: Cấu trúc bảng bang_diem của bạn phải có cột ma_mon và hoc_ky
        $sql_save = "INSERT INTO bang_diem (ma_hs, ma_mon, hoc_ky, diem_mieng, diem_15p, diem_1tiet, diem_thi_hk, diem_trung_binh, xep_loai) 
                     VALUES ('$ma_hs', '$ma_mon', '$hoc_ky', '$d_mieng', '$d_15p', '$d_1tiet', '$d_thi', '$dtb', '$xeploai')";
    }

    // 5. Thực thi và phản hồi
    if (mysqli_query($conn, $sql_save)) {
        echo "<script>
                alert('Lưu điểm thành công!');
                window.location.href = 'diem_quanly.php';
              </script>";
    } else {
        echo "Lỗi: " . mysqli_error($conn);
    }
}
?>