<!DOCTYPE html>
<html>
<head>
    <title>Game Feedback</title>
    <style>
        body {
            font-family: Arial;
            background: linear-gradient(135deg, #667eea, #764ba2);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 12px;
            width: 400px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #5a67d8;
        }

        /* ⭐ Stars */
        .stars {
            display: flex;
            justify-content: center;
            margin: 10px 0;
        }

        .stars span {
            font-size: 25px;
            cursor: pointer;
            color: #ccc;
        }

        .stars .active {
            color: gold;
        }

        .radio-group {
            display: flex;
            justify-content: space-around;
            margin: 10px 0;
        }
    </style>
</head>
<body>

<div class="container">
<h2>🎮 Game Feedback</h2>

<form method="POST" action="game_insert.php" onsubmit="encryptData()">

    <input type="text" id="name" placeholder="Your Name" required>
    <input type="email" id="email" placeholder="Email" required>
    <input type="text" id="game" placeholder="Game Name" required>

    <label>⭐ Rating:</label>
    <div class="stars" id="starContainer">
        <span onclick="setRating(1)">★</span>
        <span onclick="setRating(2)">★</span>
        <span onclick="setRating(3)">★</span>
        <span onclick="setRating(4)">★</span>
        <span onclick="setRating(5)">★</span>
    </div>

    <textarea id="experience" placeholder="Your Experience"></textarea>

    <label>Recommend?</label>
    <div class="radio-group">
        <label><input type="radio" name="rec_choice" value="Yes"> Yes</label>
        <label><input type="radio" name="rec_choice" value="No"> No</label>
    </div>

    <!-- hidden encrypted -->
    <input type="hidden" name="player_name" id="enc_name">
    <input type="hidden" name="email" id="enc_email">
    <input type="hidden" name="game_name" id="enc_game">
    <input type="hidden" name="rating" id="enc_rating">
    <input type="hidden" name="experience" id="enc_exp">
    <input type="hidden" name="recommend" id="enc_rec">

    <button type="submit">Submit Feedback</button>

</form>
</div>

<script>
let selectedRating = 0;

function setRating(rating) {
    selectedRating = rating;
    let stars = document.querySelectorAll("#starContainer span");

    stars.forEach((star, index) => {
        star.classList.toggle("active", index < rating);
    });
}

function customEncrypt(data) {
    let reversed = data.split("").reverse().join("");
    return btoa(reversed);
}

function encryptData() {
    document.getElementById("enc_name").value = customEncrypt(document.getElementById("name").value);
    document.getElementById("enc_email").value = customEncrypt(document.getElementById("email").value);
    document.getElementById("enc_game").value = customEncrypt(document.getElementById("game").value);

    // ⭐ rating (number)
    document.getElementById("enc_rating").value = customEncrypt(selectedRating.toString());

    document.getElementById("enc_exp").value = customEncrypt(document.getElementById("experience").value);

    // 👍 recommendation
    let rec = document.querySelector('input[name="rec_choice"]:checked');
    document.getElementById("enc_rec").value = customEncrypt(rec ? rec.value : "");
}
</script>

</body>
</html>
