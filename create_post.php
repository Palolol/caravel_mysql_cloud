<?php session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
include "db.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"];
    $content = $_POST["content"];
    $user_id = $_SESSION["user_id"];
    $sql = "INSERT INTO posts (title, content, user_id) VALUES ('$title', '$content', '$user_id')";
    mysqli_query($conn, $sql);
    header("Location: dashboard.php");
} ?>
<!DOCTYPE html>
<html lang="en">
<body>
    <h1>Create Post</h1>
    <a href="dashboard.php">Back to Dashboard</a>
    <form method="POST"> <br>
        Title: <input type="text" name="title"> <br>
        Content: <textarea rows="5" cols="20" name="content"></textarea> <br>
        <button type="submit">Create</button>
    </form>
</body>
</html>