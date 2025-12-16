<?php
session_start();
require_once "config.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $q = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    if($q->execute([$username, $password])){
        header("Location: login.php");
        exit();
    } else {
        $error = "Registration failed. Try again!";
    }
}
?>
<html>
<head>
<link rel="stylesheet" href="style.css">
<title>Register</title>
</head>
<body>

<div class="card">
<h2>Register</h2>
<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

<form method="post">
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit">Register</button>
</form>

<p>Already have an account? <a href="login.php">Login</a></p>
</div>

</body>
</html>
