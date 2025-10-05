<?php
// delete_post.php
include 'db_connect.php';
check_login();

$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'];

// Fetch post details to check ownership
$sql_fetch = "SELECT user_id FROM posts WHERE id = $post_id";
$result_fetch = $conn->query($sql_fetch);
$post = $result_fetch->fetch_assoc();

// Check existence and permissions (Admin or owner)
if ($post && ($user_role == 'admin' || $post['user_id'] == $user_id)) {
    $sql_delete = "DELETE FROM posts WHERE id = $post_id";
    $conn->query($sql_delete);
}

// Redirect back to the posts list
header("location: posts.php");
exit;
?>