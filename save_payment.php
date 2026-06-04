<?php
session_start();

$conn = new mysqli("localhost","root","","testtdata");

if (!isset($_SESSION['user_name'])) {
    header("Location: index.html");
    exit();
}

$user = $_SESSION['user_name'];
$amount = $_POST['amount'];
$method = $_POST['method'];
$appointment_id = $_POST['appointment_id'];

$stmt = $conn->prepare("INSERT INTO payments(user_name,amount,method,appointment_id) VALUES (?,?,?,?)");
$stmt->bind_param("sisi",$user,$amount,$method,$appointment_id);
$stmt->execute();

header("Location: profile.php");
exit();
?>