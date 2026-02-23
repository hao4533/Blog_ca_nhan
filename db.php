<?php
// db.php
$host = 'localhost';
$dbname = 'blog_canhan';
$username = 'root'; // Mặc định của XAMPP
$password = '';     // Mặc định của XAMPP để trống

try {
    // Kết nối bằng PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    // Thiết lập chế độ báo lỗi (Exception)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Lỗi kết nối cơ sở dữ liệu: " . $e->getMessage());
}
?>