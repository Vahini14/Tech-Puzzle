<?php
$host = "localhost";
$dbname = "puzzle_project";
$user = "root";   // default XAMPP
$pass = "";       // empty password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e){
    die("Database Connection Failed: " . $e->getMessage());
}
