<?php
// edit_post.php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$post_id = isset($_GET['id']) ? $_GET['id'] : 0;
$user_id = $_SESSION['user_id'];

// Lấy thông tin bài viết (phải đảm bảo người dùng là chủ bài viết)
$stmt = $pdo->prepare("SELECT * FROM BaiViet WHERE ID = :post_id AND ID_NguoiDung = :user_id");
$stmt->execute([':post_id' => $post_id, ':user_id' => $user_id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    die("Bài viết không tồn tại hoặc bạn không có quyền sửa!");
}

// Lấy danh sách thể loại
$stmt_tl = $pdo->query("SELECT * FROM TheLoai");
$theLoais = $stmt_tl->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tieuDe = trim($_POST['tieude']);
    $noiDung = trim($_POST['noidung']);
    $idTheLoai = $_POST['theloai'];

    if (!empty($tieuDe) && !empty($noiDung) && !empty($idTheLoai)) {
        $sql = "UPDATE BaiViet SET TieuDe = :tieude, NoiDung = :noidung, ID_TheLoai = :id_theloai WHERE ID = :post_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':tieude' => $tieuDe,
            ':noidung' => $noiDung,
            ':id_theloai' => $idTheLoai,
            ':post_id' => $post_id
        ]);
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa Bài Viết</title>
</head>
<body>
    <h2>Sửa Bài Viết</h2>
    <form method="POST" action="">
        <input type="text" name="tieude" value="<?php echo htmlspecialchars($post['TieuDe']); ?>" required style="width: 100%; margin-bottom: 10px;"><br>
        
        <select name="theloai" required style="margin-bottom: 10px;">
            <?php foreach ($theLoais as $tl): ?>
                <option value="<?php echo $tl['ID']; ?>" <?php if($tl['ID'] == $post['ID_TheLoai']) echo 'selected'; ?>>
                    <?php echo $tl['TenTheLoai']; ?>
                </option>
            <?php endforeach; ?>
        </select><br>

        <textarea name="noidung" rows="10" required style="width: 100%; margin-bottom: 10px;"><?php echo htmlspecialchars($post['NoiDung']); ?></textarea><br>
        
        <button type="submit">Lưu thay đổi</button>
        <a href="index.php">Hủy</a>
    </form>
</body>
</html>