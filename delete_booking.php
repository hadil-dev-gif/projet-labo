<?php
session_start();

$conn = new mysqli("localhost","root","","testtdata");

if (!isset($_SESSION['user_name'])) {
    header("Location: index.html");
    exit();
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {

    $id = intval($_GET['id']);
    $user = $_SESSION['user_name'];

    // 🔒 حذف فقط تاع المستخدم الحالي
    $stmt = $conn->prepare("DELETE FROM appointments WHERE id=? AND full_name=?");
    $stmt->bind_param("is",$id,$user);
    $stmt->execute();
}

header("Location: profile.php");
exit();
?>