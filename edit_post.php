<?php
// edit_post.php
include 'db_connect.php';
check_login();

$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'];

// Fetch post details
$sql_fetch = "SELECT * FROM posts WHERE id = $post_id";
$result_fetch = $conn->query($sql_fetch);
$post = $result_fetch->fetch_assoc();

// Check existence and permissions
if (!$post || ($user_role != 'admin' && $post['user_id'] != $user_id)) {
    header("location: posts.php");
    exit;
}

$title = $post['title'];
$content = $post['content'];
$category = $post['category'];
$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title_new = $conn->real_escape_string($_POST['title']);
    $content_new = $conn->real_escape_string($_POST['content']);
    $category_new = $conn->real_escape_string($_POST['category'] ?? 'General');

    $sql_update = "UPDATE posts SET title = '$title_new', content = '$content_new', category = '$category_new' WHERE id = $post_id";

    if ($conn->query($sql_update) === TRUE) {
        $message = "Post updated successfully!";
        // Update variables for form display
        $title = $title_new;
        $content = $content_new;
        $category = $category_new;
    } else {
        $message = "Error updating record: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Post</title>
    <style>
        /* Styles from add_post.php */
        body { font-family: Arial, sans-serif; padding: 20px; }
        input[type="text"], textarea { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background-color: blue; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; margin-right: 10px; }
    </style>
</head>
<body>
    <h1>Edit Post</h1>
    <a href="posts.php">Back to Posts</a>
    <hr>
    <p style="color:green; font-weight: bold;"><?php echo $message; ?></p>
    <form action="edit_post.php?id=<?php echo $post_id; ?>" method="post">
        <label for="title">Title</label>
        <input type="text" name="title" value="<?php echo htmlspecialchars($title); ?>" required><br>
        
        <label for="category">Category</label>
        <input type="text" name="category" value="<?php echo htmlspecialchars($category); ?>"><br>

        <label for="content">Content</label>
        <textarea name="content" rows="10" required><?php echo htmlspecialchars($content); ?></textarea><br>
        
        <button type="submit">Save</button>
        <button type="button" onclick="location.href='posts.php'" style="background-color: gray;">Cancel</button>
    </form>
</body>
</html>