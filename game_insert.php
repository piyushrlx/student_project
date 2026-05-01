<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {

    $conn = new mysqli("localhost", "root", "root123", "student_db");

    $name = $_POST['player_name'];
    $email = $_POST['email'];
    $game = $_POST['game_name'];
    $rating = $_POST['rating'];
    $exp = $_POST['experience'];
    $rec = $_POST['recommend'];

    $sql = "INSERT INTO game_feedback 
    (player_name, email, game_name, rating, experience, recommend)
    VALUES ('$name','$email','$game','$rating','$exp','$rec')";

    $conn->query($sql);

    // ✅ PROFESSIONAL SUCCESS UI
    echo "
    <html>
    <head>
        <title>Submission Success</title>
        <style>
            body {
                font-family: Arial;
                background: linear-gradient(135deg, #667eea, #764ba2);
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
            }
            .card {
                background: white;
                padding: 30px;
                border-radius: 12px;
                text-align: center;
                box-shadow: 0 10px 25px rgba(0,0,0,0.2);
                width: 350px;
            }
            h2 {
                color: green;
            }
            p {
                margin: 15px 0;
                color: #333;
            }
            a {
                display: inline-block;
                margin-top: 15px;
                padding: 10px 15px;
                background: #667eea;
                color: white;
                text-decoration: none;
                border-radius: 6px;
            }
            a:hover {
                background: #5a67d8;
            }
        </style>
    </head>
    <body>
        <div class='card'>
            <h2>✅ Thank You!</h2>
            <p>Your feedback has been submitted successfully.</p>
            <p>We appreciate your time and response 🎮</p>
            <a href='game_form.php'>Submit Another Response</a>
        </div>
    </body>
    </html>
    ";

} catch (mysqli_sql_exception $e) {

    if ($e->getCode() == 1062) {
        echo "<h2 style='color:red;'>❌ Email already exists. Try another email.</h2>";
    } else {
        echo "<pre>Error: " . $e->getMessage() . "</pre>";
    }

}

$conn->close();
?>
