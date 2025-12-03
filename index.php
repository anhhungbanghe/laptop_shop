<?php include 'header.php'; ?>

<div class="container" style="display: flex; gap: 20px; padding: 20px;">
    <div class="sidebar" style="width: 200px;">
        <h3>Trạng thái</h3>
        <label><input type="checkbox" name="status" value="new"> Hàng mới về</label><br>
        <label><input type="checkbox" name="status" value="sale"> Khuyến mãi sốc</label>

        <h3>Mức giá</h3>
        <label><input type="checkbox" name="price" value="under10"> Dưới 10 triệu</label><br>
        <label><input type="checkbox" name="price" value="10-20"> 10 - 20 triệu</label><br>
        <label><input type="checkbox" name="price" value="over20"> Trên 20 triệu</label>

        <div class="ads" style="margin-top: 20px;">Ads</div>
    </div>
    <div class="products" style="flex: 1; display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;">
        <?php
        $sql = "SELECT * FROM products";
        // Add filters based on GET params
        $where = [];
        if (isset($_GET['brand']) && $_GET['brand'] != 'all') {
            $where[] = "brand = '" . mysqli_real_escape_string($conn, $_GET['brand']) . "'";
        }
        // Similar for status and price (implement logic)
        if (!empty($where)) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {
            echo '<div class="product-card" style="border: 1px solid #ddd; padding: 10px;">';
            echo '<img src="images/' . $row['image_url'] . '" alt="' . $row['name'] . '" style="width: 100%;">';
            echo '<h4>' . $row['name'] . '</h4>';
            echo '<p>' . number_format($row['price']) . 'đ</p>';
            if ($row['old_price'] > 0) {
                echo '<p style="text-decoration: line-through;">' . number_format($row['old_price']) . 'đ</p>';
            }
            echo '<a href="product_detail.php?id=' . $row['id'] . '">Chi tiết</a>';
            echo '</div>';
        }
        ?>
    </div>
</div>

<?php include 'footer.php'; ?>