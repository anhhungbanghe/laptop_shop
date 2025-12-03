<?php
session_start();
include '../config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <h1>Dashboard</h1>
    <?php
    $product_count = $conn->query("SELECT COUNT(*) FROM products")->fetch_row()[0];
    echo '<p>Tổng sản phẩm: ' . $product_count . '</p>';
    ?>

    <h2>Quản lý sản phẩm</h2>
    <a href="product_form.php">Thêm sản phẩm mới</a>
    <table>
        <tr><th>ID</th><th>Tên</th><th>Giá</th><th>Hành động</th></tr>
        <?php
        $result = $conn->query("SELECT * FROM products");
        while ($row = $result->fetch_assoc()) {
            echo '<tr>';
            echo '<td>' . $row['id'] . '</td>';
            echo '<td>' . $row['name'] . '</td>';
            echo '<td>' . number_format($row['price']) . '</td>';
            echo '<td><a href="product_form.php?id=' . $row['id'] . '">Sửa</a> | <a href="?delete=' . $row['id'] . '" onclick="return confirm(\'Xác nhận xóa?\')">Xóa</a></td>';
            echo '</tr>';
        }
        ?>
    </table>

    <?php
    if (isset($_GET['delete'])) {
        $id = intval($_GET['delete']);
        $conn->query("DELETE FROM products WHERE id = $id");
        header('Location: index.php');
    }
    ?>
</body>
</html>