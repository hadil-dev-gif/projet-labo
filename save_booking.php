<?php
session_start();
$conn = new mysqli("localhost","root","","testtdata");

$user = $_SESSION['user_name'];

$service = $_POST['service'];
$location = $_POST['location'];
$date = $_POST['date'];
$time = $_POST['time'];
$address = $_POST['address'] ?? '';

/* check time conflict */
$check = $conn->prepare("
    SELECT id FROM appointments 
    WHERE date=? AND time=?
");
$check->bind_param("ss", $date, $time);
$check->execute();
$res = $check->get_result();

if($res->num_rows > 0){
    echo "<script>alert('⛔ Horaire déjà réservé');window.location.href='Profile.php';</script>";
    exit();
}

/* insert appointment */
$stmt = $conn->prepare("
    INSERT INTO appointments(full_name,service,location,date,time,address)
    VALUES (?,?,?,?,?,?)
");

$stmt->bind_param("ssssss",$user,$service,$location,$date,$time,$address);
$stmt->execute();

/* 🔔 add notification */
$notif = $conn->prepare("
    INSERT INTO notifications(user_name,message,is_read)
    VALUES (?,?,0)
");

$msg = "✔ Rendez-vous confirmé à $time";
$notif->bind_param("ss",$user,$msg);
$notif->execute();

echo "<script>alert('✔ Rendez-vous confirmé');window.location.href='Profile.php';</script>";
?>