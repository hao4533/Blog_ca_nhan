<?php
// register.php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = trim($_POST['username']);
    $pass = $_POST['password'];

    if (!empty($user) && !empty($pass)) {
        // 1. Mã hóa mật khẩu
        $hashed_password = password_hash($pass, PASSWORD_DEFAULT);

        try {
            // 2. Sử dụng Prepared Statement để tránh SQL Injection
            $stmt = $pdo->prepare("INSERT INTO NguoiDung (TenDangNhap, MatKhau) VALUES (:username, :password)");
            
            // Gán giá trị vào tham số và thực thi
            $stmt->execute([
                ':username' => $user,
                ':password' => $hashed_password
            ]);
            echo "Đăng ký thành công! <a href='login.php'>Đăng nhập ngay</a>";
        } catch (PDOException $e) {
            // Lỗi 1062 là lỗi trùng lặp dữ liệu (Unique cho TenDangNhap)
            if ($e->getCode() == 23000) {
                echo "Tên đăng nhập đã tồn tại!";
            } else {
                echo "Lỗi: " . $e->getMessage();
            }
        }
    } else {
        echo "Vui lòng nhập đầy đủ thông tin.";
    }
}
?>

<form method="POST" action="">
    <h2>Đăng Ký</h2>
    <input type="text" name="username" placeholder="Tên đăng nhập" required><br><br>
    <input type="password" name="password" placeholder="Mật khẩu" required><br><br>
    <button type="submit">Đăng ký</button>
</form>