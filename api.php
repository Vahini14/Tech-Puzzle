<?php
ini_set('display_errors',1);
error_reporting(E_ALL);
session_start();
include "config.php";

$user = $_SESSION['user_id'];
$set = $_POST['set_id'];
$answers = $_POST['answers'];

$q = $pdo->prepare("SELECT qno, answer FROM puzzle_questions WHERE set_id=?");
$q->execute([$set]);
$correct = $q->fetchAll(PDO::FETCH_KEY_PAIR);

$score = 0;
$streak = 0;
$correct_count = 0;

foreach($correct as $qno => $ans){
    if(isset($answers[$qno]) && strtoupper(trim($answers[$qno])) == strtoupper($ans)){
        $score += 10;
        $streak++;
        $correct_count++;
    }
    else{
        $streak = 0;
    }
}

echo json_encode([
    "correct" => $correct_count,
    "score" => $score,
    "streak" => $streak
]);
