<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role'])) { header("Location: login.php"); exit(); }
$oid = $_GET['id'];


if (isset($_POST['update_courier'])) {
    $courier = $_POST['courier_name'];
    $conn->query("UPDATE orders SET delivery_company = '$courier' WHERE id = $oid");
    echo "<script>alert('تم تعيين شركة التوصيل: $courier');</script>";
}

// جلب بيانات الطلب
$order = $conn->query("SELECT * FROM orders WHERE id = $oid")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة الطلب #<?php echo $oid; ?></title>
    <link rel="stylesheet" href="style.css">
    <style>
        .info-card { background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .info-row { display: flex; justify-content: space-between; border-bottom: 1px solid #eee; padding: 10px 0; }
        .info-row:last-child { border-bottom: none; }
        .label { font-weight: bold; color: #555; }
    </style>
</head>
<body>

    <header>
        <div class="container">
            <h1>إدارة الطلب #<?php echo $oid; ?></h1>
            <nav><a href="admin.php">عودة</a></nav>
        </div>
    </header>

    <main class="container">
        
        <div style="display: flex; gap: 20px; flex-wrap: wrap;">
            
            <!-- 1. تفاصيل العميل والعنوان -->
            <div style="flex: 1; min-width: 300px;">
                <div class="info-card">
                    <h3>👤 بيانات العميل والشحن</h3>
                    <div class="info-row"><span class="label">اسم العميل:</span> <span><?php echo $order['customer_name']; ?></span></div>
                    <div class="info-row"><span class="label">رقم الهاتف:</span> <span><?php echo $order['phone']; ?></span></div>
                    <div class="info-row"><span class="label">تاريخ الطلب:</span> <span><?php echo $order['order_date']; ?></span></div>
                    
                    <!-- عرض العنوان -->
                    <div class="info-row" style="background:#f9f9f9; padding:10px;">
                        <span class="label">📍 عنوان التسليم:</span> 
                        <span style="font-weight:bold; color:#2c3e50;"><?php echo nl2br($order['address']); ?></span>
                        <div class="info-row">
        <span class="label">خدمة التركيب:</span> 
        <?php 
        if($order['has_installation'] == 1) 
            echo "<span class='badge' style='background:green;'>✅ مطلوبة (+50$)</span>"; 
        else 
            echo "<span class='badge' style='background:#7f8c8d;'>❌ غير مطلوبة</span>"; 
        ?>
    </div>
    
</div>
                    </div>
                </div>
            </div>

            <!-- 2. تعيين شركة التوصيل -->
            <div style="flex: 1; min-width: 300px;">
                <div class="info-card" style="border-top: 4px solid #e67e22;">
                    <h3>🚚 شركة التوصيل</h3>
                    <p>الشركة الحالية: <strong><?php echo $order['delivery_company'] ?? 'لم تحدد'; ?></strong></p>
                    
                    <form method="POST" style="background: #eee; padding: 15px; border-radius: 5px;">
                        <label>اختر أو اكتب شركة التوصيل:</label>
                        <select name="courier_name" style="width: 100%; padding: 8px; margin: 10px 0;">
                            <option value="Bosta Express">Bosta Express</option>
                            <option value="أرامكس (Aramex)">أرامكس (Aramex)</option>
                            <option value="Hi Express،">Hi Express</option>
                            <option value="بريد جبل جرزيم">بريد جبل جرزيم</option>
                            <option value="مندوب خاص">مندوب خاص للمتجر</option>
                            
                        </select>
                        <button type="submit" name="update_courier" class="btn" style="background: #27ae60;">حفظ / تحديث الشركة</button>
                    </form>
                </div>
            </div>

        </div>

        <!-- 3.المنتجات نفس القبل-->
        <h3>🛒 محتويات الطلب</h3>
        <table class="cart-table">
            <thead>
                <tr style="background:#ddd;">
                    <th>المنتج</th>
                    <th>الكمية</th>
                    <th>السعر</th>
                    <th>الإجمالي</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $items = $conn->query("SELECT order_items.*, products.name FROM order_items JOIN products ON order_items.product_id = products.id WHERE order_id = $oid");
                while($item = $items->fetch_assoc()):
                ?>
                <tr>
                    <td><?php echo $item['name']; ?></td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td><?php echo $item['price_at_time']; ?> $</td>
                    <td><?php echo $item['quantity'] * $item['price_at_time']; ?> $</td>
                </tr>
                <?php endwhile; ?>
                <tr>
                    <td colspan="3"><strong>الإجمالي الكلي</strong></td>
                    <td style="color:green; font-size:1.2rem;"><strong><?php echo $order['total_amount']; ?> $</strong></td>
                </tr>
            </tbody>
        </table>
        
        <br>
        <center>
            <a href="invoice.php?id=<?php echo $oid; ?>" target="_blank" class="btn" style="width:200px;">طباعة فاتورة</a>
        </center>

    </main>
</body>
</html>