<?php
session_start();
include 'db.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header("Location: login.php"); exit(); }

$id = $_GET['id'];
$product = $conn->query("SELECT * FROM products WHERE id = $id")->fetch_assoc();

if (isset($_POST['update_product'])) {
    $name = $_POST['name'];
    $cat = $_POST['category'];
    $price = $_POST['price'];
    $stock = $_POST['stock']; // الكمية الجديدة
    $desc = $_POST['desc'];
    
    $img = !empty($_FILES['img']['name']) ? uploadImage($_FILES['img']) : $product['image'];

    // تحديث المخزون وباقي البيانات
    $sql = "UPDATE products SET name='$name', category='$cat', price='$price', stock='$stock', description='$desc', image='$img' WHERE id=$id";
    if ($conn->query($sql)) echo "<script>alert('تم تحديث بيانات المنتج والمخزون'); window.location.href='admin.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head><title>تعديل المنتج</title><link rel="stylesheet" href="style.css"></head>
<body>
    <header><div class="container"><h1>تعديل المخزون</h1><nav><a href="admin.php">عودة</a></nav></div></header>
    <main class="container">
        <div class="form-box">
            <form method="POST" enctype="multipart/form-data">
                <label>اسم المنتج:</label>
                <input type="text" name="name" value="<?php echo $product['name']; ?>" required>
                
                <div style="display:flex; gap:10px;">
                    <div style="flex:1;">
                        <label>القسم:</label>
                        <select name="category" style="width:100%;">
                            <option value="camera" <?php if($product['category']=='camera') echo 'selected'; ?>>كاميرا</option>
                            <option value="dvr" <?php if($product['category']=='dvr') echo 'selected'; ?>>DVR</option>
                            <option value="package" <?php if($product['category']=='package') echo 'selected'; ?>>بكج</option>
                        </select>
                    </div>
                    <div style="flex:1;">
                        <label>الكمية في المخزن:</label>
                        <input type="number" name="stock" value="<?php echo $product['stock']; ?>" required>
                    </div>
                </div>

                <label>السعر:</label>
                <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required>
                <label>الوصف:</label>
                <textarea name="desc"><?php echo $product['description']; ?></textarea>
                <label>تغيير الصورة:</label>
                <input type="file" name="img">
                <button type="submit" name="update_product" class="btn">حفظ التعديلات</button>
            </form>
        </div>
    </main>
</body>
</html>