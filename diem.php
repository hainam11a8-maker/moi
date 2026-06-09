<?php 
session_start();
include 'db.php';
include 'header.php';
if (file_exists('menu.php')) { include 'menu.php'; } else { include '../menu.php'; }

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];

// Lấy danh sách Lớp - Môn từ phân công
$sql_pc = "SELECT pc.id_pc, l.ten_lop, m.ten_mon, pc.hoc_ky 
           FROM phan_cong pc
           JOIN lop_hoc l ON pc.ma_lop = l.ma_lop
           JOIN mon_hoc m ON pc.ma_mon = m.ma_mon";

if ($role == 'giaovien') {
    $sql_pc .= " WHERE pc.ma_gv = '$user_id'";
}
$res_pc = mysqli_query($conn, $sql_pc);
?>

<div class="main-content" style="margin-left: 260px; padding: 20px;">
    <div class="container">
        <h4 class="fw-bold mb-4">NHẬP ĐIỂM NHANH THEO LỚP</h4>
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <form method="GET">
                    <label class="fw-bold mb-2 small">CHỌN LỚP VÀ MÔN GIẢNG DẠY</label>
                    <div class="d-flex gap-2">
                        <select name="id_pc" class="form-select" required>
                            <option value="">-- Chọn lớp - môn học --</option>
                            <?php 
                            if(mysqli_num_rows($res_pc) > 0) {
                                while($p = mysqli_fetch_assoc($res_pc)) {
                                    echo "<option value='{$p['id_pc']}'>Lớp {$p['ten_lop']} - {$p['ten_mon']} ({$p['hoc_ky']})</option>";
                                }
                            }
                            ?>
                        </select>
                        <button type="submit" class="btn btn-dark text-nowrap">LẤY DANH SÁCH</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>