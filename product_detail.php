<?php 
// File: product_detail.php

include 'header.php'; 

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    // Chú ý: Cần join với bảng brands nếu muốn hiển thị tên thương hiệu
    $sql = "SELECT p.*, b.name AS brand_name FROM products p JOIN brands b ON p.brand_id = b.id WHERE p.id = $id";
    $result = $conn->query($sql);
    $product = $result->fetch_assoc();

    if ($product) {
        // Tạo chuỗi thông số kỹ thuật từ các cột trong DB
        $specs_list = "CPU: " . $product['cpu'] . "\n"
                    . "RAM: " . $product['ram'] . "\n"
                    . "Ổ cứng: " . $product['disk'] . "\n"
                    . "VGA: " . $product['vga'] . "\n"
                    . "Màn hình: " . $product['screen'];
        
        echo '<div style="padding: 20px;">';
        echo '<h2>' . $product['name'] . '</h2>';
        // Sửa lỗi: Đổi 'image' thành 'image_url' (Dòng 13)
        echo '<img src="' . $product['image_url'] . '" alt="' . $product['name'] . '" style="width: 300px; display: block; margin-bottom: 10px;">';
        
        echo '<p>Thương hiệu: <strong>' . $product['brand_name'] . '</strong></p>';
        echo '<p style="font-size: 20px; color: red;">Giá: ' . number_format($product['price']) . 'đ</p>';
        
        // Sửa lỗi: Thay 'specs' bằng chuỗi thông số đã tạo
        echo '<h3>Thông số kỹ thuật:</h3>'; 
        echo '<pre style="background: #f0f0f0; padding: 10px;">' . $specs_list . '</pre>'; // Hiển thị dưới dạng pre để giữ định dạng dòng

        // Đánh giá
        echo '<h3>Đánh giá</h3>';
        // Sửa lỗi: Đổi tên bảng 'ratings' thành 'reviews' (Dòng 20)
        // Cần join với bảng users để lấy tên người đánh giá
        $rating_sql = "SELECT r.*, u.username FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.product_id = $id ORDER BY r.created_at DESC";
        $ratings = $conn->query($rating_sql);
        
        if ($ratings->num_rows > 0) {
            while ($rating = $ratings->fetch_assoc()) {
                echo '<div style="border: 1px solid #ddd; padding: 10px; margin-bottom: 10px;">';
                echo '<p><strong>' . $rating['username'] . '</strong>: <span style="color: gold;">★★★★★</span> (' . $rating['rating'] . '/5)</p>';
                echo '<p>' . htmlspecialchars($rating['comment']) . '</p>';
                echo '<small>' . $rating['created_at'] . '</small>';
                echo '</div>';
            }
        } else {
            echo '<p>Chưa có đánh giá nào.</p>';
        }

        // Thêm đánh giá nếu đã đăng nhập
        if (isset($_SESSION['user_id'])) {
            if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_review'])) {
                $rating = intval($_POST['rating']);
                $comment = mysqli_real_escape_string($conn, $_POST['comment']);
                $user_id = $_SESSION['user_id'];
                
                // Sử dụng tên bảng 'reviews'
                $insert = "INSERT INTO reviews (product_id, user_id, rating, comment) VALUES ($id, $user_id, $rating, '$comment')";
                if ($conn->query($insert)) {
                    echo '<p style="color: green;">Cảm ơn bạn đã gửi đánh giá!</p>';
                } else {
                     echo '<p style="color: red;">Lỗi khi thêm đánh giá: ' . $conn->error . '</p>';
                }
            }
            
            echo '<h4>Gửi đánh giá của bạn</h4>';
            echo '<form method="POST">';
            echo '<label>Xếp hạng (1-5):</label><br>';
            echo '<input type="number" name="rating" min="1" max="5" required style="width: 100px; padding: 5px; margin-bottom: 10px;"><br>';
            echo '<label>Bình luận:</label><br>';
            echo '<textarea name="comment" required style="width: 100%; height: 80px; padding: 5px; margin-bottom: 10px;"></textarea><br>';
            echo '<button type="submit" name="submit_review" style="padding: 10px 20px; background-color: #333; color: white; border: none; cursor: pointer;">Gửi đánh giá</button>';
            echo '</form>';
        } else {
             echo '<p><a href="login.php">Đăng nhập</a> để gửi đánh giá!</p>';
        }

        echo '</div>';
    } else {
        echo '<div style="padding: 20px;"><h2>Sản phẩm không tồn tại.</h2></div>';
    }
} else {
    echo '<div style="padding: 20px;"><h2>Không có ID sản phẩm được cung cấp.</h2></div>';
}
?>

<?php include 'footer.php'; ?>