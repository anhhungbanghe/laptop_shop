<?php
session_start();
include 'config.php';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laptop Shop</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header style="background-color: red; color: white; padding: 10px; display: flex; justify-content: space-between; align-items: center;">
        <div class="logo" style="font-size: 24px; font-weight: bold;">LAPTOP SHOP</div>
        <div class="search">
            <input type="text" placeholder="Nhập tên máy tính, phụ kiện cần tìm..." style="width: 300px; padding: 5px;">
        </div>
        <div class="support">Hỗ trợ: antam15026@gmail.com</div>
        <div class="cart">Giỏ hàng</div>
        <div class="account">
            <?php if (isset($_SESSION['user_id'])): ?>
                Xin chào, <?php echo isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest'; ?> | <a href="logout.php">Đăng xuất</a>
            <?php else: ?>
                <a href="login.php">Đăng nhập</a>
            <?php endif; ?>
        </div>
    </header>
    <nav style="background-color: #f8f8f8; padding: 10px; text-align: center;">
        <div style="font-weight: bold; margin-bottom: 5px;">Thương hiệu nổi bật</div>
        <ul style="list-style: none; display: flex; gap: 10px; justify-content: center; padding: 0;">
            <li><a href="?brand=all">Tất cả</a></li>
            <li><a href="?brand=MacBook">MacBook</a></li>
            <li><a href="?brand=ASUS">ASUS</a></li>
            <li><a href="?brand=MSI">MSI</a></li>
            <li><a href="?brand=Dell">Dell</a></li>
            <li><a href="?brand=HP">HP</a></li>
            <li><a href="?brand=Acer">Acer</a></li>
            <li><a href="?brand=Lenovo">Lenovo</a></li>
            <li><a href="?brand=LG">LG</a></li>
            <li><a href="?brand=Samsung">Samsung</a></li>
            <li><a href="?brand=Gigabyte">Gigabyte</a></li>
            <li><a href="?brand=Surface">Surface</a></li>
            <li><a href="?brand=Razer">Razer</a></li>
        </ul>
    </nav>