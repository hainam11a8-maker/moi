<?php
// Không cần include db.php ở đây để tránh xung đột session
session_start();
session_unset();
session_destroy();

// Dùng JavaScript để chuyển hướng chắc chắn thành công
echo '<script type="text/javascript">
    window.location.href = "login.php";
</script>';
exit();
?>