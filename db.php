<?php
$host = "localhost";      
$dbname = "tracker";  
$username = "root";       
$password = "";          

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    echo "connected1";

} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

?>

<html>
    <a href="register.php">register</a>
</html>