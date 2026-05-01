<?php
$conn = new mysqli("localhost", "root", "root123", "student_db");

function customDecrypt($data) {
    return strrev(base64_decode($data));
}

function showStars($rating) {
    $stars = "";
    for ($i = 1; $i <= 5; $i++) {
        $stars .= ($i <= $rating) ? "⭐" : "☆";
    }
    return $stars;
}

$result = $conn->query("SELECT * FROM game_feedback");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Feedback Data</title>
    <style>
        body {
            font-family: Arial;
            background: #eef1f5;
            padding: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .container {
            width: 95%;
            margin: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        th {
            background: #5b6fd6;
            color: white;
            padding: 12px;
        }

        td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background: #f5f7ff;
        }

        .yes {
            background: green;
            color: white;
            padding: 5px 10px;
            border-radius: 6px;
        }

        .no {
            background: red;
            color: white;
            padding: 5px 10px;
            border-radius: 6px;
        }

        .header-box {
            text-align: center;
            margin-bottom: 25px;
        }

        .header-box h1 {
            margin: 0;
            color: #333;
        }

        .header-box p {
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="container">

<div class="header-box">
    <h1>📊 Feedback Data</h1>
    <p>All submitted game feedback (Decrypted View)</p>
</div>

<table>
<tr>
    <th>#</th>
    <th>Name</th>
    <th>Email</th>
    <th>Game</th>
    <th>Rating</th>
    <th>Experience</th>
    <th>Recommend</th>
    <th>Date</th>
</tr>

<?php 
$serial = 1;
while ($row = $result->fetch_assoc()) { 
    $rating = customDecrypt($row['rating']);
    $recommend = customDecrypt($row['recommend']);
?>

<tr>
    <td><?= $serial++ ?></td>
    <td><?= customDecrypt($row['player_name']) ?></td>
    <td><?= customDecrypt($row['email']) ?></td>
    <td><?= customDecrypt($row['game_name']) ?></td>
    <td><?= showStars((int)$rating) ?></td>
    <td><?= customDecrypt($row['experience']) ?></td>
    <td>
        <?php if ($recommend == "Yes") { ?>
            <span class="yes">Yes</span>
        <?php } else { ?>
            <span class="no">No</span>
        <?php } ?>
    </td>
    <td><?= $row['created_at'] ?></td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>
