<?php
// ajax_get_posts.php
require 'db.php';

$theLoai_id = isset($_GET['theloai']) ? (int)$_GET['theloai'] : 0;

$sql = "SELECT BaiViet.*, NguoiDung.TenDangNhap, TheLoai.TenTheLoai 
        FROM BaiViet 
        JOIN NguoiDung ON BaiViet.ID_NguoiDung = NguoiDung.ID
        JOIN TheLoai ON BaiViet.ID_TheLoai = TheLoai.ID";

// Nếu có lọc theo thể loại
if ($theLoai_id > 0) {
    $sql .= " WHERE BaiViet.ID_TheLoai = :theloai";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':theloai' => $theLoai_id]);
} else {
    $stmt = $pdo->query($sql);
}

$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Trả về dữ liệu định dạng JSON cho AJAX xử lý
header('Content-Type: application/json');
echo json_encode($posts);
?>