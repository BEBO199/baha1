<?php 
include 'db.php'; 

$msg = "";
$camera_name = "";

//جلب اسم الكاميرة على حسب ال(ID)
if (isset($_GET['id'])) {
    $cam_id = $_GET['id'];
    $sql_cam = "SELECT name FROM cameras WHERE id = $cam_id";
    $res_cam = $conn->query($sql_cam);
    if($res_cam->num_rows > 0) {
        $camera_name = $res_cam->fetch_assoc()['name'];
    }
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $cam_id = $_POST['camera_id'];

    $sql = "INSERT INTO orders (customer_name, phone, camera_id) VALUES ('$name', '$phone', '$cam_id')";
    
    if ($conn->query($sql) === TRUE) {
        $msg = "تم استلام طلبك بنجاح! سنتواصل معك قريباً.";
    } else {
        $msg = "حدث خطأ: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إتمام الطلب - SmartGuard</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <div class="container">
            <h1>إتمام الطلب</h1>
            <nav><a href="index.php">العودة للرئيسية</a></nav>
        </div>
    </header>

    <main class="container">
        <div class="form-box">
            <?php if($msg != "") echo "<div class='alert'>$msg</div>"; ?>
            
            <h3>أنت تطلب: <?php echo htmlspecialchars($camera_name); ?></h3>
            <p>املأ بياناتك لنتواصل معك لتأكيد التركيب أو الشحن.</p>

            <form method="POST" action="">
                <input type="hidden" name="camera_id" value="<?php echo $_GET['id'] ?? ''; ?>">
                
                <label>الاسم الكامل:</label>
                <input type="text" name="name" required placeholder="مثال:بهاء حنيني">

                <label>رقم الهاتف:</label>
                <input type="text" name="phone" required placeholder="05xxxxxxxx">

                <button type="submit" class="btn">تأكيد الطلب</button>
            </form>
        </div>
    </main>
</body>
</html>