<?php include 'header.php'; ?>


<div class="main-container">
    <div class="sidebar">
        <form method="GET">
            <div class="filter-group">
                <h3>Trạng thái</h3>
                <div class="filter-item">
                    <label>
                        <input type="checkbox" name="badge" value="NEW" <?php echo (isset($_GET['badge']) && $_GET['badge'] == 'NEW') ? 'checked' : ''; ?>>
                        Hàng mới về
                    </label>
                </div>
                <div class="filter-item">
                    <label>
                        <input type="checkbox" name="badge" value="-10%" <?php echo (isset($_GET['badge']) && $_GET['badge'] == '-10%') ? 'checked' : ''; ?>>
                        Khuyến mãi sốc
                    </label>
                </div>
            </div>

            <div class="filter-group">
                <h3>Mức giá</h3>
                <div class="filter-item">
                    <label>
                        <input type="radio" name="price_range" value="<10000000" <?php echo (isset($_GET['price_range']) && $_GET['price_range'] == '<10000000') ? 'checked' : ''; ?>>
                        Dưới 10 triệu
                    </label>
                </div>
                <div class="filter-item">
                    <label>
                        <input type="radio" name="price_range" value="10000000-20000000" <?php echo (isset($_GET['price_range']) && $_GET['price_range'] == '10000000-20000000') ? 'checked' : ''; ?>>
                        10 - 20 triệu
                    </label>
                </div>
                <div class="filter-item">
                    <label>
                        <input type="radio" name="price_range" value=">20000000" <?php echo (isset($_GET['price_range']) && $_GET['price_range'] == '>20000000') ? 'checked' : ''; ?>>
                        Trên 20 triệu
                    </label>
                </div>
                <button type="submit" style="margin-top: 10px; padding: 5px 10px;">Lọc</button>
            </div>
            
        </form>
        <div class="ads" style="margin-top: 20px; padding: 10px; background: #eee; text-align: center;">Quảng cáo</div>
    </div>

    <div class="content">
        <div class="product-grid">
            <?php
            // Lặp qua các sản phẩm từ database (Giả định bạn đã sửa lỗi database và dùng cột đúng)
            
            // Ví dụ câu lệnh SQL đã sửa các lỗi tên cột
            $sql = "SELECT p.*, b.name AS brand_name FROM products p JOIN brands b ON p.brand_id = b.id";
            // ... (Thêm logic lọc theo brand, price_range, badge vào $sql)
            $result = $conn->query($sql);

            while ($product = $result->fetch_assoc()): ?>
                <div class="product-item">
                    <?php if (!empty($product['badge'])): ?>
                        <span class="product-badge <?php echo (strpos($product['badge'], '%') !== false || $product['badge'] == 'VIP') ? 'sale' : ''; ?>">
                            <?php echo $product['badge']; ?>
                        </span>
                    <?php endif; ?>
                    
                    <a href="product_detail.php?id=<?php echo $product['id']; ?>">
                        <img src="<?php echo $product['image_url']; ?>" alt="<?php echo $product['name']; ?>">
                    </a>

                    <div class="product-info-wrapper">
                        <div class="product-name">
                            <?php echo $product['name']; ?>
                        </div>
                        
                        <div class="price-box">
                            <?php if ($product['old_price'] && $product['old_price'] > $product['price']): ?>
                                <span class="old-price"><?php echo number_format($product['old_price']); ?>đ</span>
                            <?php endif; ?>
                            <span class="product-price"><?php echo number_format($product['price']); ?>đ</span>
                        </div>
                        
                        <div class="product-specs">
                            <span class="spec-item">i<?php echo substr($product['cpu'], 1, 1); ?></span>
                            <span class="spec-item"><?php echo $product['ram']; ?></span>
                            <span class="spec-item"><?php echo $product['vga']; ?></span>
                        </div>
                        
                    </div>
                    <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="detail-link">Chi tiết</a>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>