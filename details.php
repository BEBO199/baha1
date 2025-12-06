<?php 
session_start();
include 'db.php';
$id = $_GET['id'];
$prod = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

// إضافة تعليق
if (isset($_POST['submit_review'])) {
    $user = $_POST['user'];
    $rate = $_POST['rating'];
    $comm = $_POST['comment'];
    $conn->query("INSERT INTO reviews (product_id, user_name, rating, comment) VALUES ($id, '$user', $rate, '$comm')");
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head><title>تفاصيل المنتج</title><link rel="stylesheet" href="style.css"></head>
<body>
    <header><div class="container"><h1><?php echo $prod['name']; ?></h1><nav><a href="index.php">عودة</a></nav></div></header>
    <main class="container">
        <div class="details-flex">
            <img src="uploads/<?php echo $prod['image']; ?>" onerror="this.src='https://via.placeholder.com/400'">
            <div>
                <h2><?php echo $prod['name']; ?> <span class="badge"><?php echo $prod['category']; ?></span></h2>
                <h3 class="price"><?php echo $prod['price']; ?> $</h3>
                <p><?php echo nl2br($prod['description']); ?></p>
                <form method="POST" action="index.php">
                    <input type="hidden" name="product_id" value="<?php echo $prod['id']; ?>">
                    <button type="submit" name="add_to_cart" class="btn">إضافة للسلة</button>
                </form>
            </div>
        </div>

        <!--التقييم و تعليق-->
        <div class="reviews-section">
            <h3>⭐ تقييمات العملاء</h3>
            <div class="existing-reviews">
                <?php
                $revs = $conn->query("SELECT * FROM reviews WHERE product_id=$id ORDER BY id DESC");
                while($r = $revs->fetch_assoc()) {
                    echo "<div class='review-box'><strong>{$r['user_name']}</strong> ({$r['rating']}/5)<br>{$r['comment']}</div>";
                }
                ?>
            </div>
            
            <h4>أضف تقييمك</h4>
            <form method="POST">
                <input type="text" name="user" placeholder="اسمك" required style="width:100%; margin-bottom:5px;">
                <select name="rating" style="width:100%; margin-bottom:5px;">
                    <option value="5">⭐⭐⭐⭐⭐ ممتاز</option>
                    <option value="4">⭐⭐⭐⭐ جيد جداً</option>
                    <option value="3">⭐⭐⭐ جيد</option>
                </select>
                <textarea name="comment" placeholder="رأيك..." required></textarea>
                <button type="submit" name="submit_review" class="btn">نشر التقييم</button>
            </form>
        </div>
    </main>
</body>
</html>