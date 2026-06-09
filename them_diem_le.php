<?php 
session_start();
include 'db.php';
include 'header.php';
if (file_exists('menu.php')) { include 'menu.php'; } else { include '../menu.php'; }
?>

<div class="main-content" style="margin-left: 260px; padding: 20px;">
    <div class="container">
        <div class="card shadow border-0">
            <div class="card-header bg-primary text-white"><h5><i class="fas fa-edit me-2"></i>NHẬP ĐIỂM LẺ</h5></div>
            <div class="card-body">
                <form action="xuly_them_diem.php" method="POST">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="fw-bold">Chọn Lớp:</label>
                            <select name="ma_lop" class="form-select" required onchange="fetchStudents(this.value)">
                                <option value="">-- Chọn lớp --</option>
                                <?php 
                                $lops = mysqli_query($conn, "SELECT ma_lop, ten_lop FROM lop_hoc");
                                while($l = mysqli_fetch_assoc($lops)) echo "<option value='{$l['ma_lop']}'>{$l['ten_lop']}</option>";
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="fw-bold">Chọn Học sinh:</label>
                            <select name="ma_hs" id="ma_hs" class="form-select" required>
                                <option value="">-- Chọn lớp trước --</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="fw-bold">Chọn Môn học:</label>
                            <select name="ma_mon" class="form-select" required>
                                <option value="">-- Chọn môn --</option>
                                <?php 
                                $mons = mysqli_query($conn, "SELECT ma_mon, ten_mon FROM mon_hoc");
                                while($m = mysqli_fetch_assoc($mons)) echo "<option value='{$m['ma_mon']}'>{$m['ten_mon']}</option>";
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="fw-bold">Học kỳ:</label>
                            <select name="hoc_ky" class="form-select" required>
                                <option value="Học kỳ 1">Học kỳ 1</option>
                                <option value="Học kỳ 2">Học kỳ 2</option>
                            </select>
                        </div>
                    </div>

                    <hr>
                    <h6 class="text-primary fw-bold">NHẬP CỘT ĐIỂM</h6>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="small fw-bold">Điểm Miệng</label>
                            <input type="number" step="0.1" min="0" max="10" name="diem_mieng" class="form-control" placeholder="0.0">
                        </div>
                        <div class="col-md-3">
                            <label class="small fw-bold">Điểm 15 Phút</label>
                            <input type="number" step="0.1" min="0" max="10" name="diem_15p" class="form-control" placeholder="0.0">
                        </div>
                        <div class="col-md-3">
                            <label class="small fw-bold">Điểm 1 Tiết (Hệ số 2)</label>
                            <input type="number" step="0.1" min="0" max="10" name="diem_1tiet" class="form-control" placeholder="0.0">
                        </div>
                        <div class="col-md-3">
                            <label class="small fw-bold">Điểm Thi HK (Hệ số 3)</label>
                            <input type="number" step="0.1" min="0" max="10" name="diem_thi_hk" class="form-control" placeholder="0.0">
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary px-5"><i class="fas fa-save me-2"></i>Lưu điểm số</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function fetchStudents(ma_lop) {
    if(!ma_lop) return;
    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'get_students.php?ma_lop=' + ma_lop, true);
    xhr.onload = function() {
        if(this.status == 200) {
            document.getElementById('ma_hs').innerHTML = this.responseText;
        }
    };
    xhr.send();
}
</script>
<?php include 'footer.php'; ?>