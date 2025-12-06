<?php 
session_start();
include 'db.php'; 

// إضافة للسلة
if (isset($_POST['add_to_cart'])) {
    $pid = $_POST['product_id'];
    $_SESSION['cart'][$pid] = ($_SESSION['cart'][$pid] ?? 0) + 1;
    echo "<script>alert('تمت الإضافة للسلة');</script>";
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>SmartGuard Systems</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- أيقونة واتساب-->
<a href="https://wa.me/972500000000" class="whatsapp-float" target="_blank">💬</a>

<header>
    <div class="container header-content">
        <h1>SmartGuard 🛡️</h1>
        <nav>
            <a href="index.php">الرئيسية</a>
            <a href="cart.php">🛒 السلة (<?php echo array_sum($_SESSION['cart'] ?? []); ?>)</a>
            <a href="login.php">الإدارة</a>
        </nav>
    </div>
</header>

<div class="hero">
    <h2>أنظمة حماية ذكية ومتكاملة</h2>
    <p>تصفح أحدث منتجاتنا واطلبها الآن بكل سهولة</p>
    
</div>

<main class="container">
    <!-- فلتر البحث -->
    <div class="search-box">
        <form method="GET">
            <input type="text" name="q" placeholder="ابحث عن منتج..." value="<?php echo $_GET['q'] ?? ''; ?>">
            <select name="cat">
                <option value="">كل الأقسام</option>
                <option value="camera">كاميرات</option>
                <option value="dvr">أجهزة تسجيل</option>
                <option value="package">بكجات</option>
            </select>
            <button type="submit" class="btn" style="width:100px;">بحث</button>
        </form>
    </div>

    <!-- شبكة المنتجات -->
    <h3 class="section-title">المنتجات المتاحة</h3>
    <div class="grid">
        <?php
        $where = "1=1";
        if (!empty($_GET['q'])) $where .= " AND name LIKE '%{$_GET['q']}%'";
        if (!empty($_GET['cat'])) $where .= " AND category = '{$_GET['cat']}'";

        $res = $conn->query("SELECT * FROM products WHERE $where ORDER BY id DESC");
        
        if ($res->num_rows > 0) {
            while ($row = $res->fetch_assoc()) {
                $img = "uploads/" . $row['image'];
                if (!file_exists($img) || empty($row['image'])) $img = "https://via.placeholder.com/300?text=No+Image"; 

                echo '<div class="card">';
                echo '<img src="'.$img.'" alt="'.$row['name'].'">';
                echo '<div class="card-body">';
                echo '<h4>'.$row['name'].'</h4>';
                echo '<p class="price">'.$row['price'].' $</p>';
                echo '<div style="display:flex; gap:5px;">';
                echo '<a href="details.php?id='.$row['id'].'" class="btn" style="background:#555;">تفاصيل</a>';
                echo '<form method="POST" style="flex:1;"><input type="hidden" name="product_id" value="'.$row['id'].'"><button type="submit" name="add_to_cart" class="btn">أضف للسلة 🛒</button></form>';
                echo '</div>';
                echo '</div></div>';
            }
        } else {
            echo "<p style='grid-column: 1/-1; text-align: center;'>لا توجد منتجات حالياً. يمكنك إضافتها من لوحة التحكم.</p>";
        }
        ?>
    </div>

</main>
</body>
</html>