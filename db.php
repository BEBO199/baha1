<?php
$conn = new mysqli('localhost', 'root', '', 'smartguard_db');
$conn->set_charset("utf8mb4");

if ($conn->connect_error) die("فشل الاتصال: " . $conn->connect_error);

//لرفع الصور
function uploadImage($file) {
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) mkdir($target_dir); //إنشاء المجلد اذا لم يكون موجود
    
    $filename = time() . "_" . basename($file["name"]);
    $target_file = $target_dir . $filename;
    
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return $filename;
    }
    return "default.jpg";
}
?>