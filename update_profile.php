<?php
session_start();

$conn = new mysqli("localhost","root","","testtdata");

if (!isset($_SESSION['user_name'])) {
    header("Location: index.html");
    exit();
}

$user = $_SESSION['user_name'];

/* data from form */
$full_name = $_POST['full_name'];
$email     = $_POST['email'];
$password  = $_POST['password'];
$phone     = $_POST['phone'];
$address   = $_POST['address'];

/* update */
$stmt = $conn->prepare("
    UPDATE users 
    SET full_name=?, email=?, password=?, phone=?, address=?
    WHERE full_name=?
");

$stmt->bind_param(
    "ssssss",
    $full_name,
    $email,
    $password,
    $phone,
    $address,
    $user
);

$stmt->execute();

header("Location: profile.php");
exit();
?>