<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
require_once "config.php";

// Fetch all puzzle sets
$stmt = $pdo->query("SELECT id, title FROM puzzle_sets");
$puzzles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
<title>Select Puzzle</title>
<link rel="stylesheet" href="style.css">
<style>
body {
    font-family: "Poppins", sans-serif;
    background: linear-gradient(135deg, #e3f2fd, #f3e5f5);
    text-align: center;
    padding-top: 80px;
}
.card {
    background: #fff;
    border-radius: 12px;
    display: inline-block;
    padding: 25px 40px;
    box-shadow: 0px 4px 10px rgba(0,0,0,0.2);
}
select, button {
    margin-top: 15px;
    padding: 8px 15px;
    border-radius: 8px;
    border: 1px solid #2196f3;
    font-size: 16px;
}
button {
    background: #2196f3;
    color: white;
    cursor: pointer;
}
button:hover {
    background: #1976d2;
}
</style>
</head>
<body>

<div class="card">
<h2>🎮 Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h2>
<h3>Select a Technical Puzzle</h3>

<form action="game.php" method="get">
    <label for="set">Choose Puzzle Set:</label><br>
    <select name="set" required>
        <?php foreach($puzzles as $p): ?>
            <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['title']) ?></option>
        <?php endforeach; ?>
    </select><br>
    <button type="submit">Start Puzzle</button>
</form>

<form action="logout.php" method="post">
    <button style="background:#d32f2f;margin-top:20px;">Logout</button>
</form>
</div>

</body>
</html>

