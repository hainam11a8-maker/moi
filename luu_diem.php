<?php
session_start();
include 'db.php';

if (isset($_POST['save_all'])) {
    $id_pc = mysqli_real_escape_string($conn, $_POST['id_pc']);
    $scores = $_POST['scores']; // Mảng [ma_hs][m, p, t, thi]

    foreach ($scores as $ma_hs => $diem) {
        $ma_hs = mysqli_real_escape_string($conn, $ma_hs);
        
        // Ép kiểu dữ liệu số
        $m = (float)$diem['m'];
        $p = (float)$diem['p'];
        $t = (float)$diem['t'];
        $thi = (float)$diem['thi'];

        // 1. Công thức tính ĐTB: (Miệng + 15p + 1Tiet*2 + Thi*3) / 7
        $dtb = ($m + $p + ($t * 2) + ($thi * 3)) / 7;
        $dtb = round($dtb, 1);

        // 2. Tự động xếp loại
        if ($dtb >= 8.0) $loai = "Giỏi";
        elseif ($dtb >= 6.5) $loai = "Khá";
        elseif ($dtb >= 5.0) $loai = "Trung bình";
        else $loai = "Yếu";

        // 3. Kiểm tra xem học sinh đã có dòng điểm này trong id_pc này chưa
        $check = mysqli_query($conn, "SELECT id_diem FROM bang_diem WHERE ma_hs = '$ma_hs' AND id_pc = '$id_pc'");
        
        if (mysqli_num_rows($check) > 0) {
            // Đã có thì UPDATE
            $sql = "UPDATE bang_diem SET 
                        diem_mieng = '$m', 
                        diem_15p = '$p', 
                        diem_1tiet = '$t', 
                        diem_thi_hk = '$thi', 
                        diem_trung_binh = '$dtb', 
                        xep_loai = '$loai' 
                    WHERE ma_hs = '$ma_hs' AND id_pc = '$id_pc'";
        } else {
            // Chưa có thì INSERT mới
            $sql = "INSERT INTO bang_diem (ma_hs, id_pc, diem_mieng, diem_15p, diem_1tiet, diem_thi_hk, diem_trung_binh, xep_loai) 
                    VALUES ('$ma_hs', '$id_pc', '$m', '$p', '$t', '$thi', '$dtb', '$loai')";
        }
        
        if (!mysqli_query($conn, $sql)) {
            echo "Lỗi khi lưu điểm cho HS $ma_hs: " . mysqli_error($conn);
            exit();
        }
    }

    // Sau khi lưu xong, quay lại trang nhập điểm và giữ nguyên lớp đang chọn
    echo "<script>alert('Đã lưu toàn bộ bảng điểm thành công!'); window.location='diem.php?id_pc=$id_pc';</script>";
    exit();
} else {
    // Nếu truy cập trực tiếp file này mà không qua form
    header("Location: diem.php");
    exit();
}
?>