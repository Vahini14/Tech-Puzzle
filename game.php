<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$set_id = $_GET['set'] ?? 1;

// Get puzzle title
$stmt = $pdo->prepare("SELECT title FROM puzzle_sets WHERE id=?");
$stmt->execute([$set_id]);
$set = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$set) die("<h2 style='color:red;'>❌ Puzzle not found.</h2>");

// Get puzzle cells
$cells_stmt = $pdo->prepare("SELECT r, c, letter FROM puzzle_cells WHERE set_id=? ORDER BY r, c");
$cells_stmt->execute([$set_id]);
$cells = $cells_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get puzzle questions
$qs_stmt = $pdo->prepare("SELECT qn, question, answer FROM puzzle_questions WHERE set_id=? ORDER BY qn");
$qs_stmt->execute([$set_id]);
$questions = $qs_stmt->fetchAll(PDO::FETCH_ASSOC);

// Build grid
$grid = [];
foreach ($cells as $cell) {
    $grid[$cell['r']][$cell['c']] = $cell['letter'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?php echo htmlspecialchars($set['title']); ?> - Puzzle</title>
<style>
body {
    background: linear-gradient(135deg, #e3f2fd, #f8f9fa);
    font-family: "Poppins", sans-serif;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    height: 100vh;
    margin: 0;
    padding: 20px;
}
.container {
    display: flex;
    gap: 40px;
}
.grid {
    display: grid;
    grid-template-columns: repeat(11, 45px);
    grid-gap: 5px;
    background: #bbdefb;
    padding: 10px;
    border-radius: 12px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}
.cell {
    width: 45px;
    height: 45px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0px 0px 4px rgba(0,0,0,0.15);
    display: flex;
    justify-content: center;
    align-items: center;
    font-weight: 600;
    font-size: 18px;
    color: #0d47a1;
    cursor: pointer;
    transition: all 0.2s;
}
.cell.selected {
    background: #64b5f6;
    color: #fff;
    transform: scale(1.05);
}
.cell.correct {
    background: #81c784 !important;
    color: white;
}
.side-panel {
    background: #ffffffcc;
    border-radius: 10px;
    padding: 20px;
    width: 400px;
    box-shadow: 0 0 10px rgba(0,0,0,0.2);
    overflow-y: auto;
    height: 620px;
}
.stats {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
}
.stat {
    font-weight: bold;
    color: #0d47a1;
    background: #e3f2fd;
    padding: 8px 14px;
    border-radius: 8px;
    box-shadow: 0 0 6px rgba(0,0,0,0.1);
}
button {
    padding: 10px 18px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    font-size: 15px;
    margin-top: 10px;
}
.submit-btn {
    background: #4caf50;
    color: white;
}
.back-btn {
    background: #1565c0;
    color: white;
}
.submit-btn:hover { background: #388e3c; }
.back-btn:hover { background: #0d47a1; }
h2 {
    color: #0d47a1;
    text-align: center;
}
.question { margin-bottom: 15px; }
input[type="text"] {
    width: 90%;
    padding: 8px;
    border-radius: 5px;
    border: 1px solid #ccc;
    font-size: 15px;
}
</style>
</head>
<body>

<div class="container">
    <!-- Puzzle Grid -->
    <div class="grid" id="puzzleGrid">
        <?php
        for ($r = 1; $r <= 11; $r++) {
            for ($c = 1; $c <= 11; $c++) {
                $letter = isset($grid[$r][$c]) ? $grid[$r][$c] : '';
                echo "<div class='cell' data-row='$r' data-col='$c'>$letter</div>";
            }
        }
        ?>
    </div>

    <!-- Right Side Panel -->
    <div class="side-panel">
        <h2><?php echo htmlspecialchars($set['title']); ?></h2>

        <div class="stats">
            <div class="stat">🏆 Score: <span id="score">0</span></div>
            <div class="stat">🔥 Streak: <span id="streak">0</span></div>
        </div>

        <form id="answersForm">
            <?php foreach ($questions as $q): ?>
                <div class="question" data-answer="<?= htmlspecialchars(strtoupper($q['answer'])) ?>">
                    <label><?= htmlspecialchars($q['qn']) . ". " . htmlspecialchars($q['question']); ?></label><br>
                    <input type="text" id="ans<?= $q['qn'] ?>" placeholder="Enter answer" readonly>
                </div>
            <?php endforeach; ?>
        </form>

        <div style="text-align:center;margin-top:20px;">
            <button type="button" class="back-btn" onclick="goBack()">⬅️ Back</button>
            <button type="button" class="submit-btn" onclick="finishGame()">✅ Submit</button>
        </div>
    </div>
</div>

<script>
const grid = document.querySelectorAll('.cell');
let selected = [];
let currentWord = '';
let score = 0;
let streak = 0;

function updateStats() {
    document.getElementById('score').textContent = score;
    document.getElementById('streak').textContent = streak;
}

grid.forEach(cell => {
    cell.addEventListener('click', () => {
        cell.classList.toggle('selected');
        const letter = cell.textContent.trim();
        if (cell.classList.contains('selected')) {
            selected.push(letter);
        } else {
            selected = selected.filter(l => l !== letter);
        }
        currentWord = selected.join('').toUpperCase();

        document.querySelectorAll('.question').forEach(q => {
            const correct = q.dataset.answer;
            if (currentWord === correct) {
                q.querySelector('input').value = correct;
                document.querySelectorAll('.cell.selected').forEach(c => {
                    c.classList.add('correct');
                    c.classList.remove('selected');
                });
                score += 10;
                streak += 1;
                updateStats();
                selected = [];
                currentWord = '';
            }
        });
    });
});

function finishGame(){
    const set_id = <?= $set_id ?>;
    window.location.href = `score.php?score=${score}&streak=${streak}&set=${set_id}`;
}

function goBack(){
    if(confirm("Are you sure you want to go back? Your current progress will be lost.")){
        window.location.href = "index.php";
    }
}

updateStats();
</script>

</body>
</html>
