<?php
// File: product_form.php

session_start();
include '../config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
// Lấy thông tin sản phẩm và TẤT CẢ THƯƠNG HIỆU
$product = $id ? $conn->query("SELECT * FROM products WHERE id = $id")->fetch_assoc() : [];
$brands_result = $conn->query("SELECT id, name FROM brands ORDER BY name ASC");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    // Sửa lỗi: Đổi 'brand' thành 'brand_id'
    $brand_id = intval($_POST['brand_id']); 
    $price = floatval($_POST['price']);
    // Sửa lỗi: Đổi 'discount_price' thành 'old_price'
    $old_price = floatval($_POST['old_price']); 
    
    // Thêm các cột thông số kỹ thuật (giả định bạn muốn nhập chúng ở đây)
    $cpu = mysqli_real_escape_string($conn, $_POST['cpu']);
    $ram = mysqli_real_escape_string($conn, $_POST['ram']);
    $disk = mysqli_real_escape_string($conn, $_POST['disk']);
    $vga = mysqli_real_escape_string($conn, $_POST['vga']);
    $screen = mysqli_real_escape_string($conn, $_POST['screen']);

    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    // Sửa lỗi: Đổi 'image' thành 'image_url'
    $image_url = $product['image_url'] ?? ''; 
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../images/";
        // Lưu tên file ảnh vào DB
        $image_url = $target_dir . basename($_FILES["image"]["name"]); 
        // Thay vì lưu vào images/, tôi sẽ lưu link placeholder như trong SQL
        // Nếu bạn muốn tự upload file, bạn cần tạo thư mục 'images/' và bỏ dòng dưới, thay bằng:
        // move_uploaded_file($_FILES["image"]["tmp_name"], $image_url);
        $image_url = mysqli_real_escape_string($conn, 'https://via.placeholder.com/300x200?text=' . urlencode($name));
    }

    if ($id) {
        // Cập nhật câu lệnh SQL
        $sql = "UPDATE products SET name='$name', brand_id=$brand_id, price=$price, old_price=$old_price, 
                image_url='$image_url', cpu='$cpu', ram='$ram', disk='$disk', vga='$vga', screen='$screen', 
                status='$status' WHERE id=$id";
    } else {
        // Thêm câu lệnh SQL
        $sql = "INSERT INTO products (name, brand_id, price, old_price, image_url, cpu, ram, disk, vga, screen, status) 
                VALUES ('$name', $brand_id, $price, $old_price, '$image_url', '$cpu', '$ram', '$disk', '$vga', '$screen', '$status')";
    }
    
    if ($conn->query($sql)) {
        header('Location: index.php');
        exit;
    } else {
        echo "Lỗi: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Form Sản Phẩm</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <h1><?php echo $id ? 'Sửa' : 'Thêm'; ?> Sản Phẩm</h1>
    <form method="POST" enctype="multipart/form-data">
        <label>Tên: <input type="text" name="name" value="<?php echo $product['name'] ?? ''; ?>" required></label><br>
        
        <label>Thương hiệu:</label>
        <select name="brand_id" required>
            <?php while ($brand = $brands_result->fetch_assoc()): ?>
                <option value="<?php echo $brand['id']; ?>" 
                    <?php echo (isset($product['brand_id']) && $product['brand_id'] == $brand['id']) ? 'selected' : ''; ?>>
                    <?php echo $brand['name']; ?>
                </option>
            <?php endwhile; ?>
        </select><br>

        <label>Giá: <input type="number" name="price" value="<?php echo $product['price'] ?? ''; ?>" required></label><br>
        <label>Giá cũ (Không bắt buộc): <input type="number" name="old_price" value="<?php echo $product['old_price'] ?? ''; ?>"></label><br>
        
        <label>Hình ảnh (Chỉ để xem): <input type="file" name="image" onchange="previewImage(this);"></label>
        <?php if (isset($product['image_url'])): ?>
            <img id="image-preview" src="<?php echo $product['image_url']; ?>" style="max-width: 100px; display: block; margin: 10px 0;">
        <?php else: ?>
            <img id="image-preview" style="max-width: 100px; display: none; margin: 10px 0;">
        <?php endif; ?><br>
        
        <h3>Thông số kỹ thuật</h3>
        <label>CPU: <input type="text" name="cpu" value="<?php echo $product['cpu'] ?? ''; ?>"></label><br>
        <label>RAM: <input type="text" name="ram" value="<?php echo $product['ram'] ?? ''; ?>"></label><br>
        <label>Ổ đĩa: <input type="text" name="disk" value="<?php echo $product['disk'] ?? ''; ?>"></label><br>
        <label>VGA: <input type="text" name="vga" value="<?php echo $product['vga'] ?? ''; ?>"></label><br>
        <label>Màn hình: <input type="text" name="screen" value="<?php echo $product['screen'] ?? ''; ?>"></label><br>
        
        <label>Trạng thái (active/inactive): <input type="text" name="status" value="<?php echo $product['status'] ?? 'active'; ?>"></label><br>
        <button type="submit">Lưu</button>
    </form>
</body>
</html>