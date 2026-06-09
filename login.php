<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include_once("db.php"); 

$error = "";

if (isset($_POST['login'])) {
    $u = mysqli_real_escape_string($conn, $_POST['username']);
    $p = mysqli_real_escape_string($conn, $_POST['password']);

    // 1. Kiểm tra trong bảng ADMIN
    $sql_admin = "SELECT * FROM admin WHERE username='$u' AND password='$p' LIMIT 1";
    $res_admin = mysqli_query($conn, $sql_admin);

    // 2. Kiểm tra trong bảng GIAO VIEN
    $sql_gv = "SELECT * FROM giao_vien WHERE username='$u' AND password='$p' LIMIT 1";
    $res_gv = mysqli_query($conn, $sql_gv);

    // 3. Kiểm tra trong bảng HOC SINH (Dùng ma_hs làm username)
    $sql_hs = "SELECT * FROM hoc_sinh WHERE ma_hs='$u' AND password='$p' LIMIT 1";
    $res_hs = mysqli_query($conn, $sql_hs);

    if ($res_admin && mysqli_num_rows($res_admin) > 0) {
        $row = mysqli_fetch_assoc($res_admin);
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['user_name'] = $row['ho_ten'];
        $_SESSION['role'] = 'admin';
        header("Location: index.php"); exit();
    } 
    elseif ($res_gv && mysqli_num_rows($res_gv) > 0) {
        $row = mysqli_fetch_assoc($res_gv);
        $_SESSION['user_id'] = $row['ma_gv'];
        $_SESSION['user_name'] = $row['ho_ten'];
        $_SESSION['role'] = 'giaovien';
        header("Location: index.php"); exit();
    }
    elseif ($res_hs && mysqli_num_rows($res_hs) > 0) {
        $row = mysqli_fetch_assoc($res_hs);
        $_SESSION['user_id'] = $row['ma_hs'];
        $_SESSION['user_name'] = $row['ho_ten'];
        $_SESSION['role'] = 'hocsinh';
        header("Location: index.php"); exit();
    }
    else {
        $error = "Sai tài khoản hoặc mật khẩu!";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập NEWM.VN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500&family=Roboto&display=swap" rel="stylesheet">
    <style>
        body { background: #000; height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Roboto', sans-serif; }
        .login-card { background: #111; padding: 40px; border-radius: 20px; border: 1px solid #222; width: 100%; max-width: 400px; text-align: center; }
        .logo-circle { width: 90px; height: 90px; background: #fff; border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; border: 3px solid #f39c12; overflow: hidden; }
        .logo-circle img { width: 80%; height: auto; }
        .brand-name { font-family: 'Oswald', sans-serif; font-size: 28px; color: #fff; letter-spacing: 2px; }
        .form-control { background: #1a1a1a; border: 1px solid #333; color: #fff; padding: 12px; margin: 15px 0; }
        .form-control:focus { background: #222; border-color: #f39c12; color: #fff; box-shadow: none; }
        .btn-login { background: #f39c12; color: #000; font-weight: bold; width: 100%; padding: 12px; border: none; transition: 0.3s; margin-top: 10px; }
        .btn-login:hover { background: #e67e22; transform: translateY(-2px); }
    </style>
</head>
<body>
<div class="login-card">
    <div class="logo-circle"><img src="img/logo_newm.png"></div>
    <div class="brand-name">NEWM<span style="color:#f39c12">.</span>VN</div>
    <p style="color: #666; font-size: 14px;">Hệ Thống Quản Lý Giáo Dục</p>
    
    <?php if($error) echo "<div class='alert alert-danger py-2' style='font-size:13px'>$error</div>"; ?>

    <form method="POST">
        <input type="text" name="username" class="form-control" placeholder="Tên đăng nhập / Mã HS" required>
        <input type="password" name="password" class="form-control" placeholder="Mật khẩu" required>
        <button type="submit" name="login" class="btn-login">ĐĂNG NHẬP</button>
    </form>
</div>
</body>
</html>