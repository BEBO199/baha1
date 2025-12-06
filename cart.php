<?php
session_start();
include 'db.php';

$msg = "";
$standard_install_fee = 50; // سعر التركيب

// 1. تحديث الكميات
if (isset($_POST['update_cart'])) {
    foreach ($_POST['qty'] as $pid => $new_qty) {
        $new_qty = intval($new_qty);
        if ($new_qty <= 0) {
            unset($_SESSION['cart'][$pid]);
        } else {
            $row = $conn->query("SELECT stock FROM products WHERE id=$pid")->fetch_assoc();
            if ($new_qty <= $row['stock']) {
                $_SESSION['cart'][$pid] = $new_qty;
            } else {
                $msg = "الكمية المطلوبة غير متوفرة لبعض المنتجات!";
            }
        }
    }
}

// 2. حذف عنصر
if (isset($_GET['remove'])) {
    unset($_SESSION['cart'][$_GET['remove']]);
    header("Location: cart.php"); exit();
}

// --- حساب المجموع وفحص البكجات) ---
$cart_total = 0;
$has_package = false; 

if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $pid => $qty) {
        $prod = $conn->query("SELECT price, category FROM products WHERE id=$pid")->fetch_assoc();
        $cart_total += ($prod['price'] * $qty);
        
        // التحقق إذا كان المنتج بكج"
        if ($prod['category'] == 'package') {
            $has_package = true;
        }
    }
}


// مجاني إذا المجموع >= 500 أو يكون بكج
$is_install_free = ($cart_total >= 500 || $has_package);
$final_install_fee = $is_install_free ? 0 : $standard_install_fee;


// 3. إتمام الطلب
if (isset($_POST['checkout']) && !empty($_SESSION['cart'])) {
    //التأكد من المخزون
    $can_buy = true;
    foreach ($_SESSION['cart'] as $pid => $qty) {
        $check = $conn->query("SELECT stock FROM products WHERE id=$pid")->fetch_assoc();
        if ($qty > $check['stock']) {
            $msg = "نفذت الكمية لبعض المنتجات!";
            $can_buy = false; break;
        }
    }

    if ($can_buy) {
        $name = $_POST['c_name'];
        $phone = $_POST['c_phone'];
        $address = $_POST['c_address'];
        
        
        $want_install = isset($_POST['want_installation']) ? 1 : 0;
        
        // حساب السعر النهائي
        $total_order_amount = $cart_total;
        if ($want_install) {
            $total_order_amount += $final_install_fee; 
        }

        // إنشاء الطلب
        $stmt = $conn->prepare("INSERT INTO orders (customer_name, phone, address, has_installation, total_amount) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssid", $name, $phone, $address, $want_install, $total_order_amount);
        $stmt->execute();
        $order_id = $conn->insert_id;

        // إدخال العناصر + خصم المخزون
        foreach ($_SESSION['cart'] as $pid => $qty) {
            $p_data = $conn->query("SELECT price FROM products WHERE id=$pid")->fetch_assoc();
            $conn->query("INSERT INTO order_items (order_id, product_id, quantity, price_at_time) VALUES ($order_id, $pid, $qty, {$p_data['price']})");
            $conn->query("UPDATE products SET stock = stock - $qty WHERE id = $pid");
        }

        unset($_SESSION['cart']);
        $success = "تم استلام طلبك رقم #$order_id بنجاح!";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head><title>السلة والدفع</title><link rel="stylesheet" href="style.css"></head>
<body>
    <header><div class="container"><h1>🛒 السلة</h1><nav><a href="index.php">الرئيسية</a></nav></div></header>

    <main class="container">
        <?php if($msg) echo "<div style='color:red; background:#ffe6e6; padding:10px; margin-bottom:10px;'>$msg</div>"; ?>
        
        <?php if(isset($success)): ?>
            <div style="text-align:center; padding:50px;">
                <h2 style='color:green;'><?php echo $success; ?></h2>
                <a href="index.php" class="btn" style="width:200px; margin:auto;">عودة</a>
            </div>
        <?php elseif (empty($_SESSION['cart'])): ?>
            <p style="text-align:center;">السلة فارغة</p>
        <?php else: ?>
            
            <form method="POST">
                <table class="cart-table">
                    <thead><tr><th>المنتج</th><th>النوع</th><th>الكمية</th><th>السعر</th><th>الإجمالي</th><th>حذف</th></tr></thead>
                    <tbody>
                    <?php
                    
                    foreach ($_SESSION['cart'] as $pid => $qty) {
                        $row = $conn->query("SELECT * FROM products WHERE id=$pid")->fetch_assoc();
                        $sub = $row['price'] * $qty;
                        echo "<tr>";
                        echo "<td>{$row['name']}</td>";
                        echo "<td><span class='badge'>{$row['category']}</span></td>";
                        echo "<td><input type='number' name='qty[$pid]' value='$qty' min='1' max='{$row['stock']}' style='width:50px; text-align:center;'></td>";
                        echo "<td>{$row['price']} $</td>";
                        echo "<td>$sub $</td>";
                        echo "<td><a href='cart.php?remove=$pid' style='color:red'>❌</a></td>";
                        echo "</tr>";
                    }
                    ?>
                    </tbody>
                </table>
                <button type="submit" name="update_cart" class="btn" style="width:auto; margin-top:10px; background:#f39c12;">🔄 تحديث الأسعار</button>
            </form>

            <div class="form-box" style="margin-top:30px;">
                <h3>📦 بيانات الشحن والدفع</h3>
                <form method="POST">
                    <label>الاسم:</label><input type="text" name="c_name" required>
                    <label>الهاتف:</label><input type="text" name="c_phone" required>
                    <label>العنوان:</label><textarea name="c_address" required></textarea>
                    
                    <!-- خيار التركيب-->
                    <div style="background:#e8f8f5; padding:15px; border:1px solid #2ecc71; border-radius:5px; margin:15px 0;">
                        <label style="font-weight:bold; font-size:1.1rem; cursor:pointer; display:flex; align-items:center; gap:10px;">
                            <input type="checkbox" name="want_installation" id="install_check" onchange="updateTotal()">
                            أرغب في خدمة التركيب والبرمجة
                            
                            <?php if($is_install_free): ?>
                                <span style="background:green; color:white; padding:2px 8px; border-radius:4px; font-size:0.9rem;">مجاني 🎉</span>
                            <?php else: ?>
                                <span style="color:#d35400;">(+<?php echo $standard_install_fee; ?> $)</span>
                            <?php endif; ?>
                        </label>

                        <!-- رسالة توضيحية-->
                        <p style="font-size:0.9rem; color:#555; margin-top:5px;">
                            <?php 
                            if($cart_total >= 500) echo "✨ التركيب مجاني لأن طلبك تجاوز 500$.";
                            elseif($has_package) echo "✨ التركيب مجاني لأنك اشتريت بكج متكامل.";
                            else echo "💡 نصيحة: اجعل طلبك 500$ أو اشترِ بكج لتحصل على تركيب مجاني!";
                            ?>
                        </p>
                    </div>

                    <div style="text-align:center; font-size:1.3rem; margin:20px 0;">
                        قيمة المنتجات: <?php echo $cart_total; ?> $<br>
                        <span id="install_price_text" style="display:none; color:green;">
                            + التركيب: <?php echo $is_install_free ? "(مجاني)" : $standard_install_fee; ?> $
                        </span>
                        <hr>
                        <strong>الإجمالي النهائي: <span id="final_total" style="color:#c0392b;"><?php echo $cart_total; ?></span> $</strong>
                    </div>

                    <button type="submit" name="checkout" class="btn">إتمام الطلب</button>
                </form>
            </div>

        <?php endif; ?>
    </main>

    <script>
        function updateTotal() {
            
            let subtotal = <?php echo $cart_total; ?>;
            let fee = <?php echo $final_install_fee; ?>; 
            
            let checkbox = document.getElementById('install_check');
            let totalSpan = document.getElementById('final_total');
            let installText = document.getElementById('install_price_text');

            if (checkbox.checked) {
                totalSpan.innerText = (subtotal + fee);
                installText.style.display = "inline";
            } else {
                totalSpan.innerText = subtotal;
                installText.style.display = "none";
            }
        }
    </script>
</body>
</html>