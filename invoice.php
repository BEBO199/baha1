<?php
include 'db.php';

// التحقق من وجود رقم الطلب
if (!isset($_GET['id'])) {
    die("رقم الفاتورة غير موجود");
}

$id = intval($_GET['id']);

// جلب بيانات الطلب
$order_query = $conn->query("SELECT * FROM orders WHERE id=$id");
if ($order_query->num_rows == 0) {
    die("الفاتورة غير موجودة");
}
$order = $order_query->fetch_assoc();

// جلب المنتجات
$items_query = $conn->query("SELECT order_items.*, products.name, products.category 
                             FROM order_items 
                             JOIN products ON order_items.product_id = products.id 
                             WHERE order_id=$id");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>فاتورة #<?php echo $id; ?> - SmartGuard</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Tajawal', sans-serif;
            background-color: #f5f5f5;
            padding: 20px;
            color: #333;
        }
        
        .invoice-container {
            background-color: white;
            max-width: 850px;
            margin: 0 auto;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
            border-top: 5px solid #2c3e50;
        }

        /* ترويسة الفاتورة */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            border-bottom: 2px solid #eee;
            padding-bottom: 20px;
        }

        .logo h1 {
            color: #2c3e50;
            margin: 0;
            font-size: 2rem;
        }

        .invoice-details {
            text-align: left;
        }

        .invoice-details h2 {
            margin: 0;
            color: #7f8c8d;
            font-size: 1.5rem;
        }

        /* معلومات العميل والشركة */
        .info-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .info-box {
            width: 45%;
        }

        .info-box h3 {
            background: #f9f9f9;
            padding: 5px 10px;
            border-right: 3px solid #3498db;
            margin-bottom: 10px;
            font-size: 1.1rem;
        }

        .info-box p {
            margin: 5px 0;
            line-height: 1.6;
        }

        /* جدول المنتجات */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table th {
            background-color: #2c3e50;
            color: white;
            padding: 12px;
            text-align: right;
        }

        table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }

        .total-section {
            display: flex;
            justify-content: flex-end;
        }

        .total-box {
            width: 300px;
            background: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 1rem;
        }

        .grand-total {
            border-top: 2px solid #ddd;
            padding-top: 10px;
            font-weight: bold;
            font-size: 1.3rem;
            color: #c0392b;
        }

        /* التذييل والطباعة */
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 0.9rem;
            color: #777;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }

        .print-btn {
            background: #3498db;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-family: 'Tajawal', sans-serif;
            font-size: 1rem;
            display: block;
            margin: 20px auto 0;
        }

        .print-btn:hover { background: #2980b9; }

        .badge {
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 0.8rem;
            background: #eee;
        }

        /* إخفاء الزر عند الطباعة */
        @media print {
            body { background: white; padding: 0; }
            .invoice-container { box-shadow: none; border: none; padding: 0; }
            .print-btn { display: none; }
        }
    </style>
</head>
<body>

    <div class="invoice-container">
        
        <!-- الترويسة -->
        <div class="header">
            <div class="logo">
                <h1>SmartGuard 🛡️</h1>
                <p>أنظمة الحماية والمراقبة الذكية</p>
            </div>
            <div class="invoice-details">
                <h2>فاتورة ضريبية</h2>
                <p><strong>رقم الفاتورة:</strong> #<?php echo str_pad($id, 5, '0', STR_PAD_LEFT); ?></p>
                <p><strong>التاريخ:</strong> <?php echo date('Y-m-d', strtotime($order['order_date'])); ?></p>
                <p><strong>حالة الطلب:</strong> <?php echo $order['status']; ?></p>
            </div>
        </div>

        <!-- معلومات الطرفين -->
        <div class="info-section">
            <div class="info-box">
                <h3>بيانات العميل</h3>
                <p><strong>الاسم:</strong> <?php echo $order['customer_name']; ?></p>
                <p><strong>الهاتف:</strong> <?php echo $order['phone']; ?></p>
                <p><strong>العنوان:</strong> <?php echo nl2br($order['address']); ?></p>
            </div>
            <div class="info-box">
                <h3>معلومات الشحن</h3>
                <p><strong>شركة التوصيل:</strong> <?php echo $order['delivery_company'] ? $order['delivery_company'] : 'لم تحدد بعد'; ?></p>
                <p><strong>طريقة الدفع:</strong> الدفع عند الاستلام</p>
            </div>
        </div>

        <!-- جدول الأصناف -->
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>وصف المنتج</th>
                    <th>النوع</th>
                    <th>الكمية</th>
                    <th>سعر الوحدة</th>
                    <th>الإجمالي</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $item_count = 1;
                $items_subtotal = 0;
                
                while($item = $items_query->fetch_assoc()):
                    $line_total = $item['quantity'] * $item['price_at_time'];
                    $items_subtotal += $line_total;
                ?>
                <tr>
                    <td><?php echo $item_count++; ?></td>
                    <td><?php echo $item['name']; ?></td>
                    <td><span class="badge"><?php echo $item['category']; ?></span></td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td><?php echo number_format($item['price_at_time'], 2); ?> $</td>
                    <td><?php echo number_format($line_total, 2); ?> $</td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- الحسابات المالية -->
        <div class="total-section">
            <div class="total-box">
                <div class="total-row">
                    <span>المجموع الفرعي:</span>
                    <span><?php echo number_format($items_subtotal, 2); ?> $</span>
                </div>
                
                <!-- حساب رسوم التركيب -->
                <?php 
                $install_fee = $order['total_amount'] - $items_subtotal;
                if ($install_fee > 0 || $order['has_installation'] == 1): 
                ?>
                <div class="total-row">
                    <span>خدمة التركيب والبرمجة:</span>
                    <span><?php echo number_format($install_fee, 2); ?> $</span>
                </div>
                <?php endif; ?>

                <div class="total-row grand-total">
                    <span>الإجمالي النهائي:</span>
                    <span><?php echo number_format($order['total_amount'], 2); ?> $</span>
                </div>
            </div>
        </div>

                <!--اخر الصفحة -->
        <div class="footer">
            <p>شكراً لثقتكم واختياركم SmartGuard!</p>
            <p>للدعم الفني: 966500000000 | البريد: support@smartguard.com</p>
            <p style="font-size:0.8rem; margin-top:10px;">هذه الفاتورة تم إصدارها إلكترونياً ولا تحتاج إلى توقيع.</p>
        </div>

        <button onclick="window.print()" class="print-btn">🖨️ طباعة الفاتورة</button>

    </div>

</body>
</html>