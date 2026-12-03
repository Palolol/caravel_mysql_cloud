<!DOCTYPE html>
<html lang="en">
<body>
    <?php include "db.php";
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST["username"];
        $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
        mysqli_query($conn, $sql);
        echo "Registered successfully!";
    } ?>
    <h1>Register Form</h1>
    <form method="POST"> <br>
        Username: <input type="text" name="username"> <br>
        Password: <input type="password" name="password"> <br>
        <button type="submit">Register</button>
    </form>
    <a href="login.php">Login</a>
</body>

</html>