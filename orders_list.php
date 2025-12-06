<?php
session_start();
include 'db.php';

// التحقق من الصلاحيات
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}
$is_admin = ($_SESSION['role'] == 'admin');

// --- 1. تحديث حالة الطلب ---
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];
    $conn->query("UPDATE orders SET status = '$new_status' WHERE id = $order_id");
    echo "<script>alert('تم تحديث الحالة بنجاح');</script>";
}

// --- 2.  حذف الطلب (للمدير فقط) ---
if ($is_admin && isset($_GET['delete_order'])) {
    $oid = $_GET['delete_order'];
    // حذف محتويات الطلب
    $conn->query("DELETE FROM order_items WHERE order_id = $oid");
    // حذف الطلب نفسه
    $conn->query("DELETE FROM orders WHERE id = $oid");
    header("Location: orders_list.php"); // تحديث الصفحة
    exit();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>قائمة الطلبات</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .action-btn { 
            padding: 5px 10px; 
            border-radius: 4px; 
            color: white; 
            font-size: 0.8rem; 
            text-decoration: none;
            display: inline-block;
            margin: 2px;
        }
        .btn-view { background-color: #3498db; }
        .btn-print { background-color: #f39c12; }
        .btn-delete { background-color: #c0392b; }
        
        /* تلوين الحالة */
        .status-select { padding: 5px; border-radius: 4px; border: 1px solid #ccc; font-weight: bold;}
        .status-new { color: #e67e22; }
        .status-done { color: #27ae60; }
    </style>
</head>
<body>
    <header style="background:#2c3e50;">
        <div class="container header-content">
            <h1>إدارة الطلبات 📋</h1>
            <nav>
                <a href="admin.php">🔙 لوحة التحكم</a>
                <a href="index.php" target="_blank">الموقع</a>
            </nav>
        </div>
    </header>

    <main class="container">
        
        <!-- ملخص سريع -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3>عدد الطلبات</h3>
                <p><?php echo $conn->query("SELECT COUNT(*) FROM orders")->fetch_row()[0]; ?></p>
            </div>
            <div class="stat-card" style="border-top-color: #27ae60;">
                <h3>المكتملة</h3>
                <p><?php echo $conn->query("SELECT COUNT(*) FROM orders WHERE status='مكتمل'")->fetch_row()[0]; ?></p>
            </div>
            <div class="stat-card" style="border-top-color: #e74c3c;">
                <h3>الجديدة</h3>
                <p><?php echo $conn->query("SELECT COUNT(*) FROM orders WHERE status='جديد'")->fetch_row()[0]; ?></p>
            </div>
        </div>

        <h3>سجل الطلبات الواردة</h3>
        
        <!-- جدول الطلبات -->
        <table class="cart-table">
            <thead>
                <tr style="background:#eee;">
                    <th>رقم الطلب</th>
                    <th>العميل</th>
                    <th>الهاتف</th>
                    <th>الإجمالي</th>
                    <th>التركيب؟</th>
                    <th>الحالة (تغيير فوري)</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // الطلبات مرتبة من الأحدث للأقدم
                $orders = $conn->query("SELECT * FROM orders ORDER BY id DESC");
                
                if ($orders->num_rows > 0):
                    while($o = $orders->fetch_assoc()):
                ?>
                <tr>
                    <td>#<?php echo $o['id']; ?></td>
                    <td><?php echo $o['customer_name']; ?></td>
                    <td><?php echo $o['phone']; ?></td>
                    <td style="font-weight:bold; color:#27ae60;"><?php echo $o['total_amount']; ?> $</td>
                    
                    <!-- التركيب -->
                    <td>
                        <?php if($o['has_installation'] == 1) echo "✅ نعم"; else echo "—"; ?>
                    </td>

                    <!-- تغيير الحالة -->
                    <td>
                        <form method="POST" style="margin:0;">
                            <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
                            <select name="status" class="status-select" onchange="this.form.submit()">
                                <option value="جديد" <?php if($o['status']=='جديد') echo 'selected'; ?>>🟡 جديد</option>
                                <option value="جاري التجهيز" <?php if($o['status']=='جاري التجهيز') echo 'selected'; ?>>🔵 جاري التجهيز</option>
                                <option value="مكتمل" <?php if($o['status']=='مكتمل') echo 'selected'; ?>>🟢 مكتمل</option>
                                <option value="ملغى" <?php if($o['status']=='ملغى') echo 'selected'; ?>>🔴 ملغى</option>
                            </select>
                            <input type="hidden" name="update_status" value="1">
                        </form>
                    </td>

                    
                    <td style="min-width: 250px;">
                        <a href="order_details.php?id=<?php echo $o['id']; ?>" class="action-btn btn-view">📄 تفاصيل</a>
                        <a href="invoice.php?id=<?php echo $o['id']; ?>" target="_blank" class="action-btn btn-print">🖨️ فاتورة</a>
                        
                        <?php if($is_admin): ?>
                        <a href="orders_list.php?delete_order=<?php echo $o['id']; ?>" 
                           class="action-btn btn-delete" 
                           onclick="return confirm('تحذير: سيتم حذف الطلب نهائياً!')">
                           🗑️ حذف
                        </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; 
                else: ?>
                    <tr><td colspan="7" style="text-align:center;">لا توجد طلبات حتى الآن</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

    </main>
</body>
</html>