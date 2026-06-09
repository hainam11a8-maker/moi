<?php
include 'db.php';
$ma_lop = $_GET['ma_lop'] ?? '';
if($ma_lop) {
    $res = mysqli_query($conn, "SELECT ma_hs, ho_ten FROM hoc_sinh WHERE ma_lop = '$ma_lop' ORDER BY ho_ten");
    echo '<option value="">-- Chọn học sinh --</option>';
    while($row = mysqli_fetch_assoc($res)) {
        echo "<option value='{$row['ma_hs']}'>{$row['ho_ten']} ({$row['ma_hs']})</option>";
    }
}
?>