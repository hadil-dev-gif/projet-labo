<?php
$conn = new mysqli("localhost", "root", "", "testtdata");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $check = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo "⚠️ الإيميل مسجل من قبل";
    } else {

        $stmt = $conn->prepare("
            INSERT INTO users (full_name, email, password, phone)
            VALUES (?, ?, ?, ?)
        ");

        $stmt->bind_param("ssss", $full_name, $email, $hashed_password, $phone);

        if ($stmt->execute()) {
            echo "✅ تم التسجيل بنجاح!";
        } else {
            echo "❌ خطأ في التسجيل";
        }
    }
}
?>