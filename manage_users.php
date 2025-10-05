<?php
// manage_users.php
include 'db_connect.php';
check_login();

// Admin access check
if ($_SESSION['role'] !== 'admin') {
    header("location: posts.php");
    exit;
}

// Fetch all users
$sql_users = "SELECT id, username, role, full_name, mobile, joined_date FROM users ORDER BY id ASC";
$users_result = $conn->query($sql_users);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Users</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Manage Users</h1>
    <a href="posts.php">Back to Dashboard</a>
    <hr>
    
    <h2>User List</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Full Name</th>
                <th>Mobile</th>
                <th>Role</th>
                <th>Joined</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($user = $users_result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $user['id']; ?></td>
                <td><?php echo htmlspecialchars($user['username']); ?></td>
                <td><?php echo htmlspecialchars($user['full_name'] ?? 'N/A'); ?></td>
                <td><?php echo htmlspecialchars($user['mobile'] ?? 'N/A'); ?></td>
                <td><?php echo htmlspecialchars($user['role']); ?></td>
                <td><?php echo date('Y-m-d', strtotime($user['joined_date'])); ?></td>
                <td>
                    <a href="#">Edit Role</a> | <a href="#">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>