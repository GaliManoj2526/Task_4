<?php
// add_post.php
include 'db_connect.php';
check_login();

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);
    $category = $conn->real_escape_string($_POST['category'] ?? 'General');
    $user_id = $_SESSION['user_id'];

    $sql_insert = "INSERT INTO posts (user_id, title, content, category) VALUES ($user_id, '$title', '$content', '$category')";

    if ($conn->query($sql_insert) === TRUE) {
        $message = "Post added successfully!";
        // Clear form fields
        $title = $content = $category = '';
    } else {
        $message = "Error adding post: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Post</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        input[type="text"], textarea { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background-color: blue; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; margin-right: 10px; }
    </style>
</head>
<body>
    <h1>Add Post</h1>
    <a href="posts.php">Back to Posts</a>
    <hr>
    <p style="color:green; font-weight: bold;"><?php echo $message; ?></p>
    <form action="add_post.php" method="post">
        <label for="title">Title</label>
        <input type="text" name="title" required><br>
        
        <label for="category">Category</label>
        <input type="text" name="category" placeholder="e.g., Editor Tips"><br>

        <label for="content">Content</label>
        <textarea name="content" rows="10" required></textarea><br>
        
        <button type="submit">Add Post</button>
        <button type="button" onclick="location.href='posts.php'" style="background-color: gray;">Cancel</button>
    </form>
</body>
</html>