<?php
session_start();
require_once "config.php";

// Check if logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$score = isset($_GET['score']) ? (int)$_GET['score'] : 0;
$set_id = isset($_GET['set']) ? (int)$_GET['set'] : 1;

// Get today's date
$today = date('Y-m-d');

// 🧩 Fetch last streak record (most recent play)
$check_last = $pdo->prepare("SELECT streak, played_at FROM scores WHERE user_id = ? ORDER BY played_at DESC LIMIT 1");
$check_last->execute([$user_id]);
$last_play = $check_last->fetch(PDO::FETCH_ASSOC);

// Calculate streak logic
if ($last_play) {
    $last_date = $last_play['played_at'];
    $last_streak = $last_play['streak'];

    if ($last_date === $today) {
        // Already played today — keep streak same
        $streak = $last_streak;
    } else {
        // Check if last play was exactly yesterday
        $yesterday = date('Y-m-d', strtotime('-1 day'));
        if ($last_date === $yesterday) {
            $streak = $last_streak + 1; // 🔥 consecutive day
        } else {
            $streak = 1; // Reset streak
        }
    }
} else {
    // First time playing ever
    $streak = 1;
}

// 🧩 Check if user already has an entry for today
$check_today = $pdo->prepare("SELECT id FROM scores WHERE user_id = ? AND played_at = ?");
$check_today->execute([$user_id, $today]);
$today_play = $check_today->fetch(PDO::FETCH_ASSOC);

if ($today_play) {
    // Update today's score only (no new streak)
    $update = $pdo->prepare("UPDATE scores SET score = ?, set_id = ? WHERE user_id = ? AND played_at = ?");
    $update->execute([$score, $set_id, $user_id, $today]);
} else {
    // Insert new daily record (new play)
    $insert = $pdo->prepare("INSERT INTO scores (user_id, set_id, score, streak, played_at) VALUES (?, ?, ?, ?, ?)");
    $insert->execute([$user_id, $set_id, $score, $streak, $today]);
}

// 🧩 Fetch user name for display
$user_q = $pdo->prepare("SELECT name FROM users WHERE id = ?");
$user_q->execute([$user_id]);
$user = $user_q->fetch(PDO::FETCH_ASSOC);
$username = $user ? $user['name'] : "Player";

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Puzzle Score</title>
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #f3e5f5, #e8eaf6);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.card {
    background: #fff;
    padding: 30px 50px;
    border-radius: 16px;
    box-shadow: 0px 6px 20px rgba(0,0,0,0.15);
    text-align: center;
    width: 400px;
}
h2 {
    color: #0d47a1;
    font-size: 26px;
    margin-bottom: 20px;
}
.score-box {
    background: #e3f2fd;
    border-radius: 12px;
    padding: 15px;
    margin-bottom: 25px;
}
.score-box span {
    font-size: 18px;
    display: block;
    margin: 8px 0;
    color: #1565c0;
}
button {
    border: none;
    border-radius: 10px;
    font-size: 16px;
    padding: 10px 20px;
    margin: 8px;
    cursor: pointer;
}
.play {
    background-color: #43a047;
    color: white;
}
.logout {
    background-color: #e53935;
    color: white;
}
.play:hover {
    background-color: #388e3c;
}
.logout:hover {
    background-color: #c62828;
}
</style>
</head>
<body>

<div class="card">
    <h2>🎉 Puzzle Completed!</h2>
    <div class="score-box">
        <span>🏆 <b>Score:</b> <?= htmlspecialchars($score) ?></span>
        <span>🔥 <b>Daily Streak:</b> <?= htmlspecialchars($streak) ?> Day(s)</span>
    </div>

    <button class="play" onclick="window.location.href='index.php'">🎯 Play Next Puzzle</button>
    <button class="logout" onclick="window.location.href='logout.php'">📕 Logout</button>
</div>

</body>
</html>



