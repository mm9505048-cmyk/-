<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "smart_card_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}
?>