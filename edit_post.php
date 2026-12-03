<?php 
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
include "db.php";
$id = $_GET["id"];
$result = mysqli_query($conn, "SELECT * FROM posts WHERE id=$id");
$post = mysqli_fetch_assoc($result);
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"];
    $content = $_POST["content"];
    mysqli_query($conn, "UPDATE posts SET title='$title', content='$content' WHERE id=$id");
    header("Location: dashboard.php");
} ?>
<!DOCTYPE html>
<html lang="en">
<body>
    <h1>Edit Post</h1>
    <a href="dashboard.php">Back to Dashboard</a>
    <form method="POST"> <br>
        Title: <input type="text" name="title" value="<?php echo $post['title']; ?>"> <br>
        Content: <textarea name="content"><?php echo $post['content']; ?></textarea> <br>
        <button type="submit">Update</button>
    </form>
</body>

</html>