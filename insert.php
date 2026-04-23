<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $_POST['full_name'];
    $card = $_POST['card_number'];
    $birth = $_POST['birth_date'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $city = $_POST['city'];

    // إدخال المستخدم
    $stmt = $conn->prepare("INSERT INTO users 
    (full_name, card_number, birth_date, phone, email, address, city)
    VALUES (?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("sssssss", $name, $card, $birth, $phone, $email, $address, $city);
    $stmt->execute();

    $user_id = $stmt->insert_id;

    // إنشاء طلب مرتبط بالمستخدم
    $stmt2 = $conn->prepare("INSERT INTO requests (user_id) VALUES (?)");
    $stmt2->bind_param("i", $user_id);
    $stmt2->execute();

    echo "✅ تم حفظ البيانات بنجاح";
}

$conn->close();
?>