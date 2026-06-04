<?php
session_start();
$conn = new mysqli("localhost","root","","testtdata");

if(!isset($_SESSION['user'])){
    header("Location:index.html");
    exit();
}

$user = $_SESSION['user'];

$conn->query("UPDATE notifications 
SET is_read=1 
WHERE user_name='$user'");

header("Location: profile.php");
exit();
?>