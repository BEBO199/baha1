<?php
include 'db.php';


$pass = '123';
$hashed_pass = password_hash($pass, PASSWORD_DEFAULT);


$sql = "INSERT INTO admins (username, password, role) VALUES 
        ('admin', '$hashed_pass', 'admin'),
        

if ($conn->query($sql) === TRUE) {
    echo "<h2 style='color:green; text-align:center;'>تم تشفير كلمات المرور بنجاح! ✅</h2>";
    echo "<p style='text-align:center;'>يمكنك الآن الذهاب لتسجيل الدخول.</p>";
} else {
    echo "حدث خطأ" . $conn->error;
}
?>