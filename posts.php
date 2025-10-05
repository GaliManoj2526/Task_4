<?php
// posts.php
include 'db_connect.php';
check_login();

$user_role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];

// Fetch all posts along with the author's username
$sql = "SELECT p.*, u.username FROM posts p JOIN users u ON p.user_id = u.id ORDER BY p.created_at DESC";
$posts_result = $conn->query($sql);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Posts Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .nav-link { margin-right: 15px; text-decoration: none; color: blue; }
    </style>
</head>
<body>
    <h1>RentFlat Blog - Posts</h1>
    <nav>
        <a class="nav-link" href="posts.php">Posts</a> | 
        <a class="nav-link" href="manage_account.php">Manage Account</a>
        <?php if ($user_role == 'admin'): ?>
            | <a class="nav-link" href="manage_users.php">Manage Users</a>
        <?php endif; ?>
        | <a class="nav-link" href="add_post.php">Add Post</a> 
        | <a class="nav-link" href="logout.php" style="float: right;">Logout</a>
    </nav>
    <hr>
    
    <h2>Posts List</h2>
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>Category</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($post = $posts_result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($post['title']); ?></td>
                <td><?php echo htmlspecialchars($post['username']); ?></td>
                <td><?php echo htmlspecialchars($post['category']); ?></td>
                <td><?php echo date('Y-m-d', strtotime($post['created_at'])); ?></td>
                <td>
                    <?php 
                    // Admin can edit/delete any post, Editor can edit/delete their own post.
                    if ($user_role == 'admin' || ($user_role == 'editor' && $post['user_id'] == $user_id)) {
                    ?>
                        <a href="edit_post.php?id=<?php echo $post['id']; ?>">Edit</a> | 
                        <a href="delete_post.php?id=<?php echo $post['id']; ?>" onclick="return confirm('Are you sure you want to delete this post?');">Delete</a>
                    <?php } else { ?>
                        View
                    <?php } ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>