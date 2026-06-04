
     <?php
session_start();

$conn = new mysqli("localhost", "root", "", "testtdata");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            // 🔥 نخزنو كامل المعلومات المهمة
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];

            header("Location: Profile.php");
            exit();

        } else {
            echo "كلمة السر خاطئة ❌";
        }

    } else {
        echo "هذا الإيميل غير مسجل ❌";
    }
}
?>