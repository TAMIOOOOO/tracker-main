<?php
session_start();         
require 'db.php';       

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studID = trim($_POST['studID'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($studID === '' || $password === '') {
        $error = "Please fill in all fields.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE studID = :studID OR email = :studID LIMIT 1");
        $stmt->execute(['studID' => $studID]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['studID'] = $user['studID'];

            header("Location: tracker.php");
            exit;
        } else {
            $error = "Invalid studID/email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login - GPS Tracker</title>
</head>
<body>
    <h2>Login</h2>
    <?php if (!empty($error)) : ?>
        <p style="color: red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form action="login.php" method="post">
        <label>studID or Email:</label><br>
        <input type="text" name="studID"><br><br>
        <label>Password:</label><br>
        <input type="password" name="password"><br><br>
        <button type="submit">Login</button>
    </form>
</body>
</html>
