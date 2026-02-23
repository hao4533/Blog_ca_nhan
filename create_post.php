<?php
// create_post.php
session_start();
require 'db.php';

// Kiểm tra nếu chưa đăng nhập thì đẩy về trang login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Lấy danh sách thể loại để hiển thị ra dropdown
$stmt = $pdo->query("SELECT * FROM TheLoai");
$theLoais = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tieuDe = trim($_POST['tieude']);
    $noiDung = trim($_POST['noidung']);
    $idTheLoai = $_POST['theloai'];
    $idNguoiDung = $_SESSION['user_id'];

    if (!empty($tieuDe) && !empty($noiDung) && !empty($idTheLoai)) {
        try {
            // Dùng Prepared Statement an toàn
            $sql = "INSERT INTO BaiViet (TieuDe, NoiDung, ID_NguoiDung, ID_TheLoai) 
                    VALUES (:tieude, :noidung, :id_nguoidung, :id_theloai)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':tieude' => $tieuDe,
                ':noidung' => $noiDung,
                ':id_nguoidung' => $idNguoiDung,
                ':id_theloai' => $idTheLoai
            ]);
            header("Location: index.php"); // Xong thì về trang chủ
            exit;
        } catch (PDOException $e) {
            $error = "Lỗi khi đăng bài: " . $e->getMessage();
        }
    } else {
        $error = "Vui lòng nhập đầy đủ thông tin!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Viết Bài Mới</title>
</head>
<body>
    <h2>Viết Bài Mới</h2>
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    
    <form method="POST" action="">
        <input type="text" name="tieude" placeholder="Tiêu đề bài viết" required style="width: 100%; margin-bottom: 10px;"><br>
        
        <select name="theloai" required style="margin-bottom: 10px;">
            <option value="">-- Chọn thể loại --</option>
            <?php foreach ($theLoais as $tl): ?>
                <option value="<?php echo $tl['ID']; ?>"><?php echo $tl['TenTheLoai']; ?></option>
            <?php endforeach; ?>
        </select><br>

        <textarea name="noidung" placeholder="Nội dung bài viết..." rows="10" required style="width: 100%; margin-bottom: 10px;"></textarea><br>
        
        <button type="submit">Đăng bài</button>
        <a href="index.php">Hủy</a>
    </form>
</body>
</html>