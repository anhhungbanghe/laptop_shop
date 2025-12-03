-- Tạo database
CREATE DATABASE IF NOT EXISTS laptop_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE laptop_shop;

-- Bảng thương hiệu
CREATE TABLE brands (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bảng người dùng
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    full_name VARCHAR(100),
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bảng sản phẩm
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    brand_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(15,2) NOT NULL,
    old_price DECIMAL(15,2),
    image_url VARCHAR(255),
    badge VARCHAR(50),
    cpu VARCHAR(100),
    ram VARCHAR(50),
    disk VARCHAR(100),
    vga VARCHAR(100),
    screen VARCHAR(100),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (brand_id) REFERENCES brands(id) ON DELETE CASCADE
);

-- Bảng đánh giá sản phẩm
CREATE TABLE reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Thêm dữ liệu mẫu thương hiệu
INSERT INTO brands (name, slug) VALUES
('MacBook', 'macbook'),
('ASUS', 'asus'),
('MSI', 'msi'),
('Dell', 'dell'),
('HP', 'hp'),
('Acer', 'acer'),
('Lenovo', 'lenovo'),
('LG', 'lg'),
('Samsung', 'samsung'),
('Gigabyte', 'gigabyte'),
('Surface', 'surface'),
('Razer', 'razer');

-- Thêm tài khoản admin mặc định (password: admin123)
INSERT INTO users (username, password, email, full_name, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@laptopshop.com', 'Administrator', 'admin'),
('user1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user1@example.com', 'Nguyễn Văn A', 'user');

-- Thêm sản phẩm mẫu
INSERT INTO products (brand_id, name, price, old_price, image_url, badge, cpu, ram, disk, vga, screen, status) VALUES
(7, 'Laptop Lenovo LOQ 15IAX9 (i5-12450HX)', 18490000, 21000000, 'https://via.placeholder.com/300x200?text=Lenovo+LOQ', 'NEW', 'i5-12450HX', '12GB', 'SSD 512GB', 'RTX 3050', '15.6" FHD', 'active'),
(10, 'Laptop Gigabyte Aorus 15 9KF-E3VN583SH', 28990000, 31990000, 'https://via.placeholder.com/300x200?text=Gigabyte+Aorus', '-10%', 'i5-12500H', '16GB', 'SSD 512GB', 'RTX 4060', '15.6" FHD 144Hz', 'active'),
(1, 'MacBook Air 13.6 inch M2 2022', 26500000, 28990000, 'https://via.placeholder.com/300x200?text=MacBook+Air+M2', 'NEW', 'Apple M2', '8GB', 'SSD 256GB', 'Apple GPU 8-core', '13.6" Liquid Retina', 'active'),
(3, 'Laptop MSI Raider GE78 HX 13VH', 89990000, NULL, 'https://via.placeholder.com/300x200?text=MSI+Raider', 'VIP', 'i9-13950HX', '32GB', 'SSD 2TB', 'RTX 4080', '17" QHD 240Hz', 'active'),
(4, 'Laptop Dell Latitude 3540 (71021487)', 15990000, NULL, 'https://via.placeholder.com/300x200?text=Dell+Latitude', 'NEW', 'i5-1335U', '8GB', 'SSD 256GB', 'Intel Iris Xe', '15.6" FHD', 'active'),
(7, 'Laptop Lenovo Yoga Slim 7 Pro 14IHU5', 24990000, NULL, 'https://via.placeholder.com/300x200?text=Lenovo+Yoga', 'NEW', 'i7-11370H', '16GB', 'SSD 512GB', 'Intel Iris Xe', '14" 2.8K OLED', 'active');

-- Thêm đánh giá mẫu
INSERT INTO reviews (product_id, user_id, rating, comment) VALUES
(1, 2, 5, 'Laptop rất tốt, giá hợp lý, hiệu năng mạnh mẽ cho gaming!'),
(1, 2, 4, 'Máy đẹp, chạy game mượt, nhưng hơi nóng khi chơi lâu.'),
(2, 2, 5, 'Gigabyte Aorus đỉnh của đỉnh! Màn hình 144Hz cực mượt.'),
(3, 2, 5, 'MacBook Air M2 nhẹ, đẹp, pin trâu. Hoàn hảo cho công việc!');