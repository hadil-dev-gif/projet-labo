<?php
include "db.php";
session_start();

$user = $_SESSION['user'];

$result = $conn->query("SELECT * FROM notifications 
WHERE user_name='$user' AND is_read=0");
?>