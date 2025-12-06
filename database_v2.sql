CREATE DATABASE IF NOT EXISTS smartguard_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smartguard_db;

-- جدول المدراء مع الصلاحيات
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'sales') DEFAULT 'sales' 
);

INSERT INTO admins (username, password, role) VALUES 
('admin', '123', 'admin'),


-- جدول المنتجات (مع دعم الصور المرفقة)
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category ENUM('camera', 'dvr', 'package', 'cable') DEFAULT 'camera',
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- بيانات أولية
INSERT INTO products (name, category, price, image, description) VALUES
('كاميرا 4K خارجية', 'camera', 120.00, 'default.jpg', 'مقاومة للماء والحرارة'),
('جهاز تسجيل 8 قنوات', 'dvr', 150.00, 'default.jpg', 'يدعم التسجيل السحابي'),
('بكج الحماية الكامل', 'package', 450.00, 'default.jpg', '4 كاميرات + جهاز تسجيل + هارد 1 تيرا + تركيب');

-- جدول الطلبات الرئيسية
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100),
    phone VARCHAR(20),
    total_amount DECIMAL(10, 2),
    status ENUM('جديد', 'جاري التجهيز', 'مكتمل', 'ملغى') DEFAULT 'جديد',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول تفاصيل الطلب (لأن الطلب قد يحتوي عدة منتجات)
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    quantity INT,
    price_at_time DECIMAL(10,2),
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- جدول التقييمات
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT,
    user_name VARCHAR(50),
    rating INT,
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id)
);