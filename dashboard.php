<?php 
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
} ?>
<!DOCTYPE html>
<html lang="en">
<body>
    <h1>Dashboard</h1>
    <a href="create_post.php">Create Post</a> | <a href="logout.php">Logout</a> <?php include "db.php";
    $result = mysqli_query($conn, "SELECT * FROM posts");
    echo "<table border='1'><tr><th>Title</th><th>Content</th><th>Actions</th></tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row["title"] . "</td>";
        echo "<td>" . $row["content"] . "</td>";
        echo "<td> <a href='edit_post.php?id=" . $row["id"] . "'>Edit</a> | <a href='delete_post.php?id=" . $row["id"] . "' onclick='return confirmDelete();'>Delete</a></td>";
        echo "</tr>";
    }
    echo "</table>"; ?>
    <script> 
        function confirmDelete() {
            return confirm("Are you sure you want to delete this post?"); 
        }
    </script>
</body>

</html>