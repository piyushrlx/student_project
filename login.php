<?php
session_start();

$conn = mysqli_connect("localhost", "root", "root123", "student_db");

// ✅ CHECK FIRST IF FORM SUBMITTED
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $email;

        // ✅ REDIRECT TO ENCRYPTED PAGE
        header("Location: game_view.php");
        exit();
    } else {
        echo "Invalid email or password";
    }

} else {
    echo "Access Denied";
}
?>
