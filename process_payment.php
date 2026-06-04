<?php
session_start();

$conn = new mysqli("localhost","root","","testtdata");

if (!isset($_SESSION['user'])) {
    header("Location: index.html");
    exit();
}

$id = $_POST['id'];
$otp = isset($_POST['otp']) ? trim($_POST['otp']) : '';

if ($otp === "1234") {

    $stmt = $conn->prepare("UPDATE appointments SET payment_status='paid' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    echo "✅ Payment OK";

} else {
    echo "❌ OTP invalid (دخلتي: ".$otp.")";
}
?>