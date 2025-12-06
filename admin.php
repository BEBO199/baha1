<?php
session_start();
include 'db.php';

// التحقق من الصلاحيات (للمدير فقط)
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// --- 1. حذف المنتج (التحذير) ---
if (isset($_GET['delete_product'])) {
    $pid = intval($_GET['delete_product']); 

    // خطوة 1: هل المنتج موجود في طلبات العملاء
    $check_orders = $conn->query("SELECT COUNT(*) FROM order_items WHERE product_id = $pid");
    $order_count = $check_orders->fetch_row()[0];

    if ($order_count > 0) {
        //  التحذير: المنتج موجود في طلبات
        echo "<script>
            alert('⚠️ تحذير: لا يمكن حذف هذا المنتج!\\n\\nالسبب: هذا العنصر موجود حالياً في ($order_count) فواتير لعملاء سابقين.\\n\\nالحل المقترح: قم بتعديل كمية المخزون إلى 0 ليختفي من الموقع، بدلاً من حذفه للحفاظ على أرشيف الطلبات.');
            window.location.href = 'admin.php';
        </script>";
    } else {
        // حالة الأمان: المنتج غير موجود في أي طلب -> احذفه
        $conn->query("DELETE FROM products WHERE id = $pid");
        echo "<script>
            alert('✅ تم حذف المنتج بنجاح.');
            window.location.href = 'admin.php';
        </script>";
    }
}

// --- 2. كود إضافة منتج ---
if (isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $cat = $_POST['category'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $desc = $_POST['desc'];
    $img = uploadImage($_FILES['img']);
    
    $stmt = $conn->prepare("INSERT INTO products (name, category, price, stock, image, description) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdiss", $name, $cat, $price, $stock, $img, $desc);
    $stmt->execute();
    echo "<script>alert('تم إضافة المنتج للمخزون');</script>";
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة المخزون والمنتجات</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .warning-text { color: #e67e22; font-size: 0.9rem; margin-top: 5px; }
    </style>
</head>
<body>
    <header style="background:#2c3e50;">
        <div class="container header-content">
            <h1>إدارة المخزون 📦</h1>
            <nav>
                <a href="index.php" target="_blank">الموقع</a> 
                <a href="orders_list.php">الطلبات</a>
                <a href="login.php?logout=1" style="color:#e74c3c;">خروج</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <!-- الإضافة -->
        <div class="form-box toggler" style="border: 2px dashed #27ae60; margin-bottom: 30px;">
            <h3>➕ توريد منتج جديد للمخزن</h3>
            <form method="POST" enctype="multipart/form-data">
                <input type="text" name="name" placeholder="اسم المنتج" required>
                <div style="display:flex; gap:10px;">
                    <select name="category" style="flex:1;">
                        <option value="camera">كاميرا</option>
                        <option value="dvr">DVR</option>
                        <option value="package">بكج</option>
                        <option value="cable">ملحقات</option>
                    </select>
                    <input type="number" name="stock" placeholder="الكمية المتوفرة" required style="flex:1;">
                </div>
                <input type="number" name="price" step="0.01" placeholder="السعر" required>
                <input type="file" name="img" required>
                <textarea name="desc" placeholder="الوصف"></textarea>
                <button type="submit" name="add_product" class="btn">إضافة للمخزون</button>
            </form>
        </div>

        <!-- جدول المخزون -->
        <h3>📦 حالة المخزون والمنتجات</h3>
        <table class="cart-table">
            <thead>
                <tr style="background:#eee;">
                    <th>صورة</th>
                    <th>الاسم</th>
                    <th>السعر</th>
                    <th>المخزون</th>
                    <th>تحكم</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $products = $conn->query("SELECT * FROM products ORDER BY id DESC");
                while($p = $products->fetch_assoc()):
                    $stock_style = ($p['stock'] < 5) ? "color:red; font-weight:bold;" : "color:green;";
                    
                    // فحص سريع إذا كان المنتج مرتبطا بطلبات )
                    $pid = $p['id'];
                    $is_used = $conn->query("SELECT COUNT(*) FROM order_items WHERE product_id = $pid")->fetch_row()[0];
                ?>
                <tr>
                    <td><img src="uploads/<?php echo $p['image']; ?>" style="width:50px; height:50px; object-fit:cover;"></td>
                    <td>
                        <?php echo $p['name']; ?>
                        <?php if($is_used > 0) echo "<br><span class='warning-text' style='font-size:0.7rem;'>⚠️ مرتبط بـ $is_used طلب</span>"; ?>
                    </td>
                    <td><?php echo $p['price']; ?> $</td>
                    <td style="<?php echo $stock_style; ?>"><?php echo $p['stock']; ?></td>
                    <td>
                        <a href="edit_product.php?id=<?php echo $p['id']; ?>" style="color:blue; text-decoration:none;">✏️ تعديل</a> 
                        | 
                        <a href="admin.php?delete_product=<?php echo $p['id']; ?>" 
                           style="color:red; text-decoration:none;" 
                           onclick="return confirm('هل أنت متأكد من محاولة الحذف؟')">
                           🗑️ حذف
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</body>
</html>