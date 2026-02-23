<?php
// index.php
session_start();
// Lấy ID người dùng hiện tại truyền vào JavaScript (để check quyền hiện nút Sửa/Xóa)
$current_user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'null';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Blog Cá Nhân</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px;}
        .post { border: 1px solid #ccc; padding: 15px; margin-bottom: 10px; border-radius: 5px;}
        .category { color: gray; font-size: 0.9em; margin-bottom: 10px;}
        .actions { margin-top: 10px; }
        .actions a { text-decoration: none; padding: 5px 10px; background: #eee; border: 1px solid #ccc; color: black; font-size: 0.8em;}
        .actions a.delete { background: #ffcccc; }
    </style>
</head>
<body>
    <h1>Trang Chủ Blog</h1>
    
    <?php if (isset($_SESSION['user_id'])): ?>
        <p>Xin chào, <b><?php echo $_SESSION['username']; ?></b> | <a href="logout.php">Đăng xuất</a></p>
        <a href="create_post.php" style="display:inline-block; padding:8px 15px; background:green; color:white; text-decoration:none;">+ Tạo bài viết mới</a>
    <?php else: ?>
        <a href="login.php">Đăng nhập</a> | <a href="register.php">Đăng ký</a>
    <?php endif; ?>

    <hr>
    
    <label>Lọc theo thể loại:</label>
    <select id="categoryFilter" onchange="loadPosts()">
        <option value="0">Tất cả bài viết</option>
        <option value="1">Công nghệ</option>
        <option value="2">Đời sống</option>
        <option value="3">Học tập</option>
    </select>

    <h2>Danh sách bài viết</h2>
    <div id="postsContainer">Đang tải bài viết...</div>

    <script>
        const currentUserId = <?php echo $current_user_id; ?>;

        function loadPosts() {
            const theLoai = document.getElementById('categoryFilter').value;
            const container = document.getElementById('postsContainer');

            fetch('ajax_get_posts.php?theloai=' + theLoai)
                .then(response => response.json())
                .then(data => {
                    container.innerHTML = ''; 
                    if(data.length === 0) {
                        container.innerHTML = '<p>Không có bài viết nào.</p>';
                        return;
                    }
                    
                    data.forEach(post => {
                        // Khởi tạo các nút thao tác là rỗng
                        let actionButtons = '';
                        
                        // KHI ID tác giả trùng với ID người đang đăng nhập => Mở khóa nút Sửa/Xóa
                        if(currentUserId !== null && post.ID_NguoiDung == currentUserId) {
                            actionButtons = `
                                <div class="actions">
                                    <a href="edit_post.php?id=${post.ID}">Sửa</a>
                                    <a href="delete_post.php?id=${post.ID}" class="delete" onclick="return confirm('Bạn có chắc muốn xóa bài này?')">Xóa</a>
                                </div>
                            `;
                        }

                        // Hiển thị bài viết
                        container.innerHTML += `
                            <div class="post">
                                <h3 style="margin-top: 0;">${post.TieuDe}</h3>
                                <div class="category">Đăng bởi: <b>${post.TenDangNhap}</b> | Thể loại: ${post.TenTheLoai} | Ngày: ${post.NgayDang}</div>
                                <div>${post.NoiDung}</div>
                                ${actionButtons}
                            </div>
                        `;
                    });
                })
                .catch(error => console.error('Lỗi:', error));
        }

        // Gọi ngay hàm loadPosts khi trang vừa mở
        document.addEventListener("DOMContentLoaded", loadPosts);
    </script>
</body>
</html>