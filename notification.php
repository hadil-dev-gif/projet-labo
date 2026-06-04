<?php
session_start();
$conn = new mysqli("localhost","root","","testtdata");

$user = $_SESSION['user_name'];

/* mark as read */
$conn->query("
    UPDATE notifications 
    SET is_read=1 
    WHERE user_name='$user'
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Notifications</title>

<style>
body{
    font-family:Arial;
    background:#0f2744;
    color:white;
    padding:20px;
}

.card{
    background:rgba(255,255,255,0.1);
    padding:15px;
    margin:10px 0;
    border-radius:10px;
}
</style>

</head>

<body>

<h2>🔔 Notifications</h2>

<?php
$res = $conn->query("
    SELECT * FROM notifications 
    WHERE user_name='$user'
    ORDER BY id DESC
");

while($row = $res->fetch_assoc()){
    echo "<div class='card'>".$row['message']."</div>";
}
?>

</body>
</html>