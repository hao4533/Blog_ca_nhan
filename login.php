<?php
// login.php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = trim($_POST['username']);
    $pass = $_POST['password'];

    // Dùng Prepared Statement tìm người dùng
    $stmt = $pdo->prepare("SELECT * FROM NguoiDung WHERE TenDangNhap = :username");
    $stmt->execute([':username' => $user]);
    $nguoiDung = $stmt->fetch(PDO::FETCH_ASSOC);

    // Kiểm tra mật khẩu bằng hàm an toàn
    if ($nguoiDung && password_verify($pass, $nguoiDung['MatKhau'])) {
        // Lưu Session khi đăng nhập thành công
        $_SESSION['user_id'] = $nguoiDung['ID'];
        $_SESSION['username'] = $nguoiDung['TenDangNhap'];
        header("Location: index.php"); // Chuyển hướng về trang chủ
        exit;
    } else {
        echo "Tên đăng nhập hoặc mật khẩu không đúng!";
    }
}
?>

<form method="POST" action="">
    <h2>Đăng Nhập</h2>
    <input type="text" name="username" placeholder="Tên đăng nhập" required><br><br>
    <input type="password" name="password" placeholder="Mật khẩu" required><br><br>
    <button type="submit">Đăng nhập</button>
</form>