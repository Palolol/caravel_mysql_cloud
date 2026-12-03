<?php session_start();
include "db.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    $user = mysqli_fetch_assoc($result);
    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["id"];
        header("Location: dashboard.php");
    } else {
        echo "Invalid login!";
    }
} ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Document</title>
</head>

<body>
    <h1>Login Form</h1>
    <form method="POST"> <br>
        Username: <input type="text" name="username"> <br>
        Password: <input type="password" name="password"> <br>
        <button type="submit">Login</button>
    </form>
    <a href="register.php">Register</a>
</body>

</html>