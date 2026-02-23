<?php
// delete_post.php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $post_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    // Chỉ xóa bài viết nếu ID bài viết đúng và ID tác giả là người đang đăng nhập
    $sql = "DELETE FROM BaiViet WHERE ID = :post_id AND ID_NguoiDung = :user_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':post_id' => $post_id,
        ':user_id' => $user_id
    ]);
}

header("Location: index.php");
exit;
?>